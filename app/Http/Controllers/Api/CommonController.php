<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CoinPlan;
use App\Models\CoinWithdraw;
use App\Models\UniqueNumber;
use App\Models\User;
use App\Models\CoinTransaction;
use App\Models\LevelUp;
use App\Models\Element;
use App\Models\Support;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CommonController extends Controller
{
    public function coinPlans(Request $request)
    {

        $data = CoinPlan::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    public function coinWithdraws(Request $request)
    {

        $data = CoinWithdraw::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    public function uniqueNumbers(Request $request)
    {

        $data = UniqueNumber::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    public function levelUps(Request $request)
    {

        $data = LevelUp::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }
    
    public function transfer(Request $request)
    {
        $data = $request->validate([
            'to_user_id' => ['required','integer','exists:users,id'],
            'coins'      => ['required','numeric','min:1'],
            //'note'       => ['nullable','string','max:255'],
        ]);

        $fromUserId = $request->user()->id;
        $toUserId   = $data['to_user_id'];
        $coins      = (int) $data['coins'];

        // prevent self transfer
        if ($fromUserId === $toUserId) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot transfer coins to yourself'
            ], 422);
        }

        return DB::transaction(function () use ($fromUserId, $toUserId, $coins, $data) {

            // lock both users to prevent race conditions
            $fromUser = User::lockForUpdate()->findOrFail($fromUserId);
            $toUser   = User::lockForUpdate()->findOrFail($toUserId);

            if ($fromUser->coin < $coins) {
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient coins'
                ], 422);
            }

            // deduct from sender
            $fromUser->coin -= $coins;
            $fromUser->coin_spent = ($fromUser->coin_spent ?? 0) + $coins;
            $fromUser->save();

            // add to receiver
            $toUser->coin += $coins;
            $toUser->save();

            // OPTIONAL: if you later add coin_transactions table, log here

            return response()->json([
                'success' => true,
                'message' => 'Coins transferred successfully',
                'data' => [
                    'from_user_id' => $fromUser->id,
                    'to_user_id'   => $toUser->id,
                    'coins'        => $coins,
                    'sender_balance'   => $fromUser->coin,
                    'receiver_balance' => $toUser->coin,
                    'note' => $data['note'] ?? null,
                ]
            ], 200);
        });
    }
    
    public function sound(Request $request)
    {

        $data = Element::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }
    
    
    
    public function resellers()
    {
        $users = User::select('id', 'name', 'email', 'phone_number', 'coin', 'country', 'gender', 'logo')
            ->whereHas('roles', function ($query) {
                $query->where('name', 'Coin Trader');
            })
            ->latest()
            ->get();
    
        return response()->json([
            'status' => true,
            'message' => 'Coin Reseller list fetched successfully',
            'data' => $users
        ]);
    }
    
    
    public function coinHistory(Request $request)
    {
        $user = $request->user(); // auth user (sanctum / api)
    
        $transactions = CoinTransaction::with([
                'sendUser:id,name,unique_id',
                'receptUser:id,name,unique_id',
            ])
            ->where(function ($q) use ($user) {
                $q->where('recept_id', $user->id)
                  ->orWhere('send_id', $user->id);
            })
            ->latest()
            ->limit(100) // safety limit for app (optional)
            ->get()
            ->map(function ($t) use ($user) {
    
                // ===== UI Logic =====
                if ($t->account_type === 'Added') {
                    $title = 'Added by Admin';
                    $subTitle = null;
                    $uiType = 'income';
    
                } elseif ($t->account_type === 'Deducted') {
                    $title = 'Deducted by Admin';
                    $subTitle = null;
                    $uiType = 'deduct';
    
                } else {
                    $sender = $t->sendUser?->name;
                    $receiver = $t->receptUser?->name;
    
                    if ((int) $t->send_id === (int) $user->id) {
                        $title = 'Sent to ' . ($receiver ?? 'User');
                        $subTitle = $t->receptUser?->unique_id
                            ? '@' . $t->receptUser->unique_id
                            : null;
                        $uiType = 'deduct';
                    } else {
                        $title = 'Received from ' . ($sender ?? 'User');
                        $subTitle = $t->sendUser?->unique_id
                            ? '@' . $t->sendUser->unique_id
                            : null;
                        $uiType = 'income';
                    }
                }
    
                return [
                    'id' => $t->id,
                    'type' => $uiType,              // income | deduct
                    'title' => $title,
                    'sub_title' => $subTitle,
                    'amount' => (float) $t->coin,
                    'created_at' => optional($t->created_at)->toDateTimeString(),
                    'created_at_human' => optional($t->created_at)->format('m/d/Y, h:i:s A'),
                ];
            });
    
        return response()->json([
            'status' => true,
            'message' => 'Coin history fetched successfully',
            'data' => [
                'user_id' => $user->id,
                'unique_id' => $user->unique_id ?? '',
                'balance' => (float) ($user->coin ?? 0),
                'count' => $transactions->count(),
                'transactions' => $transactions,
            ]
        ]);
    }
    
    
    
    public function deleteAccount(Request $request)
    {
        $user = $request->user();
    
        // 🚫 Prevent Super Admin deletion
        if ($user->hasRole('Super Admin')) {
            return response()->json([
                'success' => false,
                'message' => 'Super Admin account cannot be deleted.'
            ], 403);
        }
    
        DB::transaction(function () use ($user) {
    
            // Revoke all tokens (logout from all devices)
            if (method_exists($user, 'tokens')) {
                $user->tokens()->delete();
            }
    
            // Delete user (cascade will handle related data)
            $user->delete();
        });
    
        return response()->json([
            'success' => true,
            'message' => 'Account deleted successfully'
        ]);
    }
    
    public function hostGiftLeaderboard(Request $request)
    {
        $auth = $request->user();
    
        // ost selection: query param থাকলে সেটি, না হলে auth user
        $hostId = $request->integer('host_id') ?: $auth->id;
    
        // sure receiver is HOST role
        $host = User::where('id', $hostId)
            ->whereHas('roles', fn ($q) => $q->where('name', 'Host'))
            ->first();
    
        if (!$host) {
            return response()->json([
                'status' => false,
                'message' => 'Host not found'
            ], 404);
        }
    
        $buildLeaderboard = function (Carbon $from, Carbon $to) use ($host) {
    
            // Sum coin by sender for this host, filter sender=User role
            $rows = CoinTransaction::query()
                ->select([
                    'send_id',
                    DB::raw('SUM(coin) as total_coin'),
                ])
                ->where('recept_id', $host->id)
                ->whereNotIn('account_type', ['Added', 'Deducted']) // admin add/deduct বাদ
                ->whereBetween('created_at', [$from, $to])
                ->whereHas('sendUser.roles', fn ($q) => $q->where('name', 'User')) // sender must be User role
                ->groupBy('send_id')
                ->orderByDesc('total_coin')
                ->limit(100)
                ->get();
    
            // sender info
            $senders = User::whereIn('id', $rows->pluck('send_id'))
                ->select('id', 'name', 'unique_id', 'photo')
                ->get()
                ->keyBy('id');
    
            $leaderboard = $rows->values()->map(function ($r, $idx) use ($senders) {
                $u = $senders->get($r->send_id);
    
                return [
                    'rank' => $idx + 1,
                    'user_id' => (int) $r->send_id,
                    'name' => $u?->name ?? 'User',
                    'unique_id' => $u?->unique_id ? '@' . $u->unique_id : null,
                    'photo' => $u?->photo,
                    'total_coin' => (float) $r->total_coin,
                ];
            });
    
            return [
                'from' => $from->toDateTimeString(),
                'to' => $to->toDateTimeString(),
                'total_gifted' => (float) $rows->sum('total_coin'),
                'count' => $leaderboard->count(),
                'leaderboard' => $leaderboard,
            ];
        };
    
        $now = Carbon::now();
    
        // Daily
        $dailyFrom = $now->copy()->startOfDay();
        $dailyTo   = $now->copy()->endOfDay();
    
        // Weekly
        $weeklyFrom = $now->copy()->startOfWeek();
        $weeklyTo   = $now->copy()->endOfWeek();
    
        // Monthly
        $monthlyFrom = $now->copy()->startOfMonth();
        $monthlyTo   = $now->copy()->endOfMonth();
    
        return response()->json([
            'status' => true,
            'message' => 'Host gift leaderboard fetched successfully',
            'data' => [
                'host' => [
                    'id' => $host->id,
                    'name' => $host->name,
                    'unique_id' => $host->unique_id ? '@'.$host->unique_id : null,
                ],
                'daily' => $buildLeaderboard($dailyFrom, $dailyTo),
                'weekly' => $buildLeaderboard($weeklyFrom, $weeklyTo),
                'monthly' => $buildLeaderboard($monthlyFrom, $monthlyTo),
            ]
        ]);
    }
    
    
    public function support(Request $request)
    {

        $data = Support::first();

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }
    
    
    

    
    
    
}
