<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use App\Models\CoinTransaction;
use Auth;
use DB;

class CoinTraderController extends Controller
{
    public function index(Request $request)
    {
        // Get users WITHOUT Coin Trader role (for dropdown)
        $regularUsers = User::get();

        // Coin Trader users
        $query = User::role('Coin Trader');

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                   ->orWhere('id', 'like', "%{$search}%")
                  ->orWhere('phone_number', 'like', "%{$search}%")
                  ->orWhere('unique_id', 'like', "%{$search}%");
            });
        }

        // Date filter
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $coinTraders = $query->latest()->paginate($request->per_page ?? 10);
        $coinTraders->appends($request->all());

        return view('coin_trader.index', compact('coinTraders', 'regularUsers'));
    }

    /**
     * Assign Coin Trader role
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id'      => 'required|exists:users,id',
            'coin'         => 'required|numeric|min:0',
            'phone_number' => 'nullable',
        ]);

        $user = User::findOrFail($request->user_id);

        $user->coin = $request->coin;
        $user->phone_number = $request->phone_number;
        $user->save();

        if (! $user->hasRole('Coin Trader')) {
            $user->assignRole('Coin Trader');
        }

        return redirect()
            ->route('coin-traders.index')
            ->with('success', 'Coin Trader assigned successfully');
    }

    /**
     * Edit Coin Trader
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('coin_trader.edit', compact('user'));
    }

    /**
     * Update Coin Trader
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'coin'         => 'required|numeric|min:0',
            'phone_number' => 'nullable|string|unique:users,phone_number,' . $id,
        ]);

        $user = User::findOrFail($id);

        $user->coin = $request->coin;
        $user->phone_number = $request->phone_number;
        $user->save();

        return redirect()
            ->route('coin-traders.index')
            ->with('success', 'Coin Trader updated successfully');
    }
    
    
    public function adjustCoins(Request $request)
    {
        $request->validate([
            // here coin_trader_id is actually USER ID (because CoinTrader is User model)
            'coin_trader_id' => 'required|exists:users,id',
            'type' => 'required|in:add,remove',
            'amount' => 'required|numeric|min:1',
            'note' => 'nullable|string|max:255',
        ]);

        $adminId = Auth::id(); // if you have admin guard: Auth::guard('admin')->id()
        $userId  = (int) $request->coin_trader_id;
        $amount  = (float) $request->amount;
        $type    = $request->type;

        DB::transaction(function () use ($adminId, $userId, $amount, $type) {
            /** @var User $user */
            $user = User::lockForUpdate()->findOrFail($userId);

            // IMPORTANT: change "coin" field name if your user table uses different column
            $before = (float) ($user->coin ?? 0);

            if ($type === 'remove' && $before < $amount) {
                abort(422, 'Insufficient coin balance to remove.');
            }

            $after = $type === 'add' ? ($before + $amount) : ($before - $amount);

            // Update user coin
            $user->coin = $after;
            $user->save();

            // Log to coin_transactions using YOUR schema
            CoinTransaction::create([
                // Admin who did it (added_id)
                'added_id' => $adminId,

                // Receiver is the user whose wallet changed
                'recept_id' => $user->id,

                // Send_id is only for transfers, keep null for admin adjust
                'send_id' => null,

                // store coin as string (your schema)
                'coin' => (string) $amount,

                // type enum: Income / Deducted
                'type' => $type === 'add' ? 'Income' : 'Deducted',

                // account_type enum: Added / Deducted / Sent
                'account_type' => $type === 'add' ? 'Added' : 'Deducted',
            ]);
        });

        return back()->with('success', 'Coins updated successfully!');
    }

    /**
     * Transaction history for user (CoinTrader = User)
     * GET: /coin-traders/{id}/transactions
     */
    public function transactions($id)
    {
        $user = User::findOrFail($id);

        $transactions = CoinTransaction::where(function ($q) use ($user) {
                // show transactions related to this user
                $q->where('recept_id', $user->id)
                  ->orWhere('send_id', $user->id);
            })
            ->latest()
            ->limit(50)
            ->get()
            ->map(function ($t) use ($user) {

                // Build title like your screenshot
                // 1) Admin Adjust
                if ($t->account_type === 'Added') {
                    $title = 'Added by Admin';
                    $subTitle = null;
                    $uiType = 'income';
                } elseif ($t->account_type === 'Deducted') {
                    $title = 'Deducted by Admin';
                    $subTitle = null;
                    $uiType = 'deduct';
                } else {
                    // Sent transaction
                    // If this user is sender -> "Sent to X"
                    // If this user is receiver -> "Received from X"
                    $sender = $t->sendUser?->name;
                    $receiver = $t->receptUser?->name;

                    if ((int)$t->send_id === (int)$user->id) {
                        $title = 'Sent to ' . ($receiver ?? 'User');
                        $subTitle = $t->receptUser?->unique_id ? '@' . $t->receptUser->unique_id : null;
                        $uiType = 'deduct';
                    } else {
                        $title = 'Received from ' . ($sender ?? 'User');
                        $subTitle = $t->sendUser?->unique_id ? '@' . $t->sendUser->unique_id : null;
                        $uiType = 'income';
                    }
                }

                return [
                    // your blade JS expects: income|deduct
                    'type' => $uiType,

                    'title' => $title,
                    'sub_title' => $subTitle,
                    'amount' => (float) $t->coin,
                    'created_at' => optional($t->created_at)->format('m/d/Y, h:i:s A'),
                ];
            });

        return response()->json([
            'total_coin' => (float) ($user->coin ?? 0),
            'unique_id' => $user->unique_id ?? '',
            'count' => $transactions->count(),
            'transactions' => $transactions,
        ]);
    }
    
    
}
