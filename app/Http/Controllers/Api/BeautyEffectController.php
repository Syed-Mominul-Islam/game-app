<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BeautyEffect;

class BeautyEffectController extends Controller
{
    public function index()
    {
        $beautyEffects = BeautyEffect::latest()->get();

        return response()->json([
            'status'  => true,
            'message' => 'Beauty effects fetched successfully',
            'data'    => $beautyEffects,
        ], 200);
    }
}
