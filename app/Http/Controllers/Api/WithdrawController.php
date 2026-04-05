<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PaymentMethod;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class WithdrawController extends Controller
{
    

    public function index(Request $request)
    {
        $withdrawals = Withdrawal::where('user_id', $request->user()->id)
            ->with('paymentMethod:id,name')
            ->latest()
            ->get();

        return response()->json([
            'message' => 'Withdraw request list',
            'data' => $withdrawals
        ]);
    }

    
    public function store(Request $request)
    {
        $data = $request->validate([
            'payment_method_id' => 'required|exists:payment_methods,id',
            'amount'            => 'required|numeric|min:1',
            'fields'            => 'required|array',
        ]);

        $pm = PaymentMethod::findOrFail($data['payment_method_id']);

        // details = { "bank_name": "Bank Name", ... }
        $requiredKeys = is_array($pm->details) ? array_keys($pm->details) : [];

        // Validate dynamic required keys
        $missing = [];
        foreach ($requiredKeys as $key) {
            if (!array_key_exists($key, $data['fields']) || trim((string)$data['fields'][$key]) === '') {
                $missing[] = $key;
            }
        }

        if ($missing) {
            throw ValidationException::withMessages([
                'fields' => ['Missing required fields: ' . implode(', ', $missing)],
            ]);
        }

        // Optional: prevent extra fields not defined in payment method
        $allowed = array_flip($requiredKeys);
        $extra = array_diff(array_keys($data['fields']), $requiredKeys);
        if (!empty($extra)) {
            throw ValidationException::withMessages([
                'fields' => ['Unknown fields: ' . implode(', ', $extra)],
            ]);
        }

        $withdrawal = Withdrawal::create([
            'user_id'           => $request->user()->id,
            'payment_method_id' => $pm->id,
            'amount'            => $data['amount'],
            'fields'            => $data['fields'],
            'status'            => 'pending',
        ]);

        return response()->json([
            'message' => 'Withdraw request created successfully.',
            'data'    => $withdrawal,
        ], 201);
    }
}
