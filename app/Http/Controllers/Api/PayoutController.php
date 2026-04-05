<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;

class PayoutController extends Controller
{
    /**
     * GET /api/payment-methods
     * List active payment methods
     */
    public function paymentMethods(Request $request)
    {
        $methods = PaymentMethod::where('is_active', true)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $methods
        ]);
    }
}
