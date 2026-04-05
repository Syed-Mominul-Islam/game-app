<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CoinPlan;
use App\Models\CoinTopup;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class StripeCheckoutController extends Controller
{
    private const BASE_CURRENCY = 'MYR';

    // fallback economics (used only for custom amount mode)
    private const PACK_MYR = 40.00;        // 40 MYR
    private const COINS_PER_PACK = 100000; // 100,000 coins

    /**
     * Request:
     * - Plan mode:
     *   { "country": "BD", "coin_plan_id": 1 }
     * - Custom mode:
     *   { "country": "BD", "amount": 500 }
     */
    public function createCheckout(Request $request)
    {
        $user = $request->user();
        
       

        $data = $request->validate([
            'country'      => ['required','string','size:2'],
            'coin_plan_id' => ['nullable','exists:coin_plans,id'],
            'amount'       => ['nullable','min:0.5'], // local major for custom mode
        ]);

        if (empty($data['coin_plan_id']) && empty($data['amount'])) {
            return response()->json([
                'ok' => false,
                'message' => 'coin_plan_id or amount is required.'
            ], 422);
        }

        $country  = strtoupper($data['country']);
        $currency = $this->currencyForCountry($country);

        // FX: 1 MYR = X local
        try {
            $rate = $this->fxRateFromMYR($currency);
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'message' => 'FX rate unavailable. Try again later.',
                'error' => $e->getMessage(),
            ], 422);
        }

        // coins per MYR fallback for custom mode
        $coinsPerMYR = (int) floor(self::COINS_PER_PACK / self::PACK_MYR); // 2500

        $coins = 0;
        $chargeLocalMajor = 0.0;
        $productName = 'Coin Recharge';
        $description = '';

        $planId = null;
        $planKey = null;

        // ---------------------------
        // MODE A: Buy from CoinPlan
        // ---------------------------
        if (!empty($data['coin_plan_id'])) {
            $plan = CoinPlan::findOrFail($data['coin_plan_id']);
            
            

            // plan amount is MYR major
            $planAmountMYR = (float) $plan->amount;
            if ($planAmountMYR <= 0) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Invalid coin plan amount.'
                ], 422);
            }

            // IMPORTANT: coins must be numeric (your sample had "Game plan")
            if (!is_numeric($plan->coins)) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Coin plan coins must be numeric (update coin_plans.coins).'
                ], 422);
            }

            $coins = (int) $plan->coins;

            // Convert MYR price -> local price (major)
            $chargeLocalMajor = $planAmountMYR * $rate;

            $planId = $plan->id;
            $planKey = $plan->product_key ?? null;

            $productName = 'Coin Plan';
            $description = "{$coins} coins";

        } else {

            // -----------------------------------
            // MODE B: Custom amount (local major)
            // -----------------------------------
            $requestedLocalMajor = (float) $data['amount'];

            // Convert local -> MYR
            $myrMajor = $requestedLocalMajor / $rate;

            $coins = (int) floor($myrMajor * $coinsPerMYR);

            if ($coins < 1) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Amount too low.'
                ], 422);
            }

            // Charge exactly what user entered
            $chargeLocalMajor = $requestedLocalMajor;

            $productName = 'Custom Coin Recharge';
            $description = "{$coins} coins (custom)";
        }

        if ($chargeLocalMajor <= 0) {
            return response()->json([
                'ok' => false,
                'message' => 'Invalid charge amount.'
            ], 422);
        }

        $amountMinor = $this->toMinorUnits($chargeLocalMajor, $currency);
        if ($amountMinor < 1) {
            return response()->json([
                'ok' => false,
                'message' => 'Amount too low for Stripe.'
            ], 422);
        }

        // Create pending topup
        $topup = CoinTopup::create([
            'user_id'      => $user->id,
            'coins'        => $coins,
            'amount_minor' => $amountMinor,
            'currency'     => $currency,
            'status'       => 'pending',
            // optional if you have these columns:
            // 'coin_plan_id' => $planId,
        ]);

        $secret = config('services.stripe.secret');
        if (!$secret) {
            return response()->json([
                'ok' => false,
                'message' => 'Stripe secret missing in config.'
            ], 500);
        }

        $successUrl = config('app.url') . '/payment/success?session_id={CHECKOUT_SESSION_ID}';
        $cancelUrl  = config('app.url') . '/payment/cancel';

        $resp = Http::withToken($secret)
            ->asForm()
            ->post('https://api.stripe.com/v1/checkout/sessions', [
                'mode' => 'payment',
                'success_url' => $successUrl,
                'cancel_url'  => $cancelUrl,

                'client_reference_id' => (string) $topup->id,
                'metadata[topup_id]'  => (string) $topup->id,
                'metadata[user_id]'   => (string) $user->id,
                'metadata[country]'   => $country,
                'metadata[currency]'  => $currency,
                'metadata[coins]'     => (string) $coins,

                'metadata[coin_plan_id]' => (string) ($planId ?? ''),
                'metadata[product_key]'  => (string) ($planKey ?? ''),

                'line_items[0][quantity]' => 1,
                'line_items[0][price_data][currency]' => strtolower($currency),
                'line_items[0][price_data][unit_amount]' => $amountMinor,
                'line_items[0][price_data][product_data][name]' => $productName,
                'line_items[0][price_data][product_data][description]' => $description,
            ]);

        if (!$resp->successful()) {
            $topup->update(['status' => 'failed']);

            return response()->json([
                'ok' => false,
                'message' => 'Stripe session create failed.',
                'error' => $resp->json(),
            ], 400);
        }

        $session = $resp->json();

        $topup->update([
            'stripe_session_id' => $session['id'] ?? null,
        ]);

        return response()->json([
            'ok' => true,
            'topup_id' => $topup->id,
            'currency' => $currency,
            'coins' => $coins,
            'amount_minor' => $amountMinor,
            'amount_major' => $chargeLocalMajor,
            'checkout_url' => $session['url'] ?? null,
            'session_id' => $session['id'] ?? null,
            'fx_rate_1MYR_to_local' => $rate,
            'coin_plan_id' => $planId,
        ]);
    }

    public function webhook(Request $request)
    {
        $payload   = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $secret    = config('services.stripe.webhook_secret');

        if (!$this->verifyStripeSignature($payload, $sigHeader, (string)$secret)) {
            return response('Invalid signature', 400);
        }

        $event = json_decode($payload, true);
        if (!is_array($event)) {
            return response('Invalid payload', 400);
        }

        $type = $event['type'] ?? '';
        $obj  = $event['data']['object'] ?? [];

        if ($type === 'checkout.session.completed') {
            if (($obj['payment_status'] ?? null) !== 'paid') {
                return response('Not paid', 200);
            }

            $topupId = $obj['client_reference_id'] ?? ($obj['metadata']['topup_id'] ?? null);
            $paymentIntentId = $obj['payment_intent'] ?? null;

            if (!$topupId) return response('Missing topup id', 200);

            DB::transaction(function () use ($topupId, $paymentIntentId) {
                $topup = CoinTopup::lockForUpdate()->find($topupId);
                if (!$topup) return;

                if ($topup->status === 'paid') return; // idempotent

                $topup->status = 'paid';
                $topup->stripe_payment_intent_id = $paymentIntentId;
                $topup->save();

                User::where('id', $topup->user_id)
                    ->increment('coin', (int)$topup->coins);
            });
        }

        return response('ok', 200);
    }

    public function topupStatus(Request $request, $id)
    {
        $topup = CoinTopup::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        return response()->json([
            'ok' => true,
            'data' => [
                'id' => $topup->id,
                'status' => $topup->status, // pending|paid|failed
                'coins' => $topup->coins,
                'currency' => $topup->currency,
                'amount_minor' => $topup->amount_minor,
                'stripe_session_id' => $topup->stripe_session_id,
                'stripe_payment_intent_id' => $topup->stripe_payment_intent_id,
                'created_at' => $topup->created_at,
            ]
        ]);
    }

    // ---------- Country → Currency ----------
    private function currencyForCountry(string $country): string
    {
        return match ($country) {
            'MY' => 'MYR',
            'BD' => 'BDT',
            'IN' => 'INR',
            'US' => 'USD',
            'GB' => 'GBP',
            'AE' => 'AED',
            default => 'USD',
        };
    }

    // ---------- FX: 1 MYR = X local ----------
    private function fxRateFromMYR(string $toCurrency): float
    {
        $toCurrency = strtoupper($toCurrency);

        if ($toCurrency === 'MYR') {
            return 1.0;
        }

        return Cache::remember("fx:MYR:$toCurrency", 21600, function () use ($toCurrency) {

            $baseUrl = rtrim(env('FX_API_BASE', 'https://open.er-api.com/v6/latest'), '/');
            $url = $baseUrl . '/MYR';

            $res = Http::timeout(10)->get($url);

            if (!$res->successful()) {
                throw new \RuntimeException("FX API error: " . $res->status());
            }

            $json = $res->json();
            $rate = $json['rates'][$toCurrency] ?? null;

            if (!$rate || !is_numeric($rate)) {
                throw new \RuntimeException("FX rate MYR->$toCurrency not available.");
            }

            return (float) $rate;
        });
    }

    // ---------- Money helpers ----------
    private function toMinorUnits(float $amountMajor, string $currency): int
    {
        $currency = strtoupper($currency);
        $zeroDecimal = ['JPY', 'KRW', 'VND'];

        if (in_array($currency, $zeroDecimal, true)) {
            return (int) round($amountMajor);
        }

        return (int) round($amountMajor * 100);
    }

    // ---------- Webhook signature verify ----------
    private function verifyStripeSignature(string $payload, ?string $sigHeader, string $secret): bool
    {
        if (!$sigHeader || !$secret) return false;

        $timestamp = null;
        $v1 = null;

        foreach (explode(',', $sigHeader) as $part) {
            [$k, $v] = array_pad(explode('=', trim($part), 2), 2, null);
            if ($k === 't')  $timestamp = $v;
            if ($k === 'v1') $v1 = $v;
        }

        if (!$timestamp || !$v1) return false;

        $signedPayload = $timestamp . '.' . $payload;
        $expected = hash_hmac('sha256', $signedPayload, $secret);

        if (!hash_equals($expected, $v1)) return false;

        // replay protection (5 min)
        if (abs(time() - (int)$timestamp) > 300) return false;

        return true;
    }
}
