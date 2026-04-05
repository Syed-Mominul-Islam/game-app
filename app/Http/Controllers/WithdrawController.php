<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Withdrawal;
use Illuminate\Support\Facades\DB;

class WithdrawController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status'); // pending|approved|cancel
        $search = trim((string) $request->get('search'));

        $q = Withdrawal::query()
            ->with(['user', 'paymentMethod'])
            ->latest();

        if (in_array($status, ['pending', 'approved', 'cancel'], true)) {
            $q->where('status', $status);
        }

        if ($search !== '') {
            $q->where(function ($qq) use ($search) {
                $qq->where('id', $search)
                    ->orWhere('amount', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($u) use ($search) {
                        $u->where('name', 'like', "%{$search}%")
                          ->orWhere('email', 'like', "%{$search}%");
                    })
                    ->orWhereHas('paymentMethod', function ($pm) use ($search) {
                        $pm->where('name', 'like', "%{$search}%");
                    })
                    // fields is json; search inside JSON (MySQL)
                    ->orWhereRaw("JSON_SEARCH(fields, 'one', ?) IS NOT NULL", [$search]);
            });
        }

        $payouts = $q->paginate(20)->appends($request->query());

        return view('admin.payouts.index', compact('payouts', 'status', 'search'));
    }

    public function approve(Request $request, Withdrawal $withdrawal)
    {
        $data = $request->validate([
            //'admin_note' => 'required|string|max:1000',
        ]);

        DB::transaction(function () use ($withdrawal, $data) {
            $w = Withdrawal::where('id', $withdrawal->id)->lockForUpdate()->firstOrFail();

            if ($w->status !== 'pending') {
                abort(422, 'Only pending payouts can be approved.');
            }

            // If you have wallet/balance freeze logic, finalize here

            $w->update([
                'status'       => 'approved',
                //'admin_note'   => $data['admin_note'],
                'processed_at' => now(),
            ]);
        });

        return back()->with('success', 'Payout approved.');
    }

    public function cancel(Request $request, Withdrawal $withdrawal)
    {
        $data = $request->validate([
            //'admin_note' => 'required|string|max:1000',
        ]);

        DB::transaction(function () use ($withdrawal, $data) {
            $w = Withdrawal::where('id', $withdrawal->id)->lockForUpdate()->firstOrFail();

            if ($w->status !== 'pending') {
                abort(422, 'Only pending payouts can be cancelled.');
            }

            // If you deducted/froze balance earlier, refund/unfreeze here

            $w->update([
                'status'       => 'cancel',
                //'admin_note'   => $data['admin_note'],
                'processed_at' => now(),
            ]);
        });

        return back()->with('success', 'Payout cancelled.');
    }
}
