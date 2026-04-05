<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SpecialUser;

class VipController extends Controller
{
    // GET: /api/vips  (ALL)
    public function index()
    {
        $vips = SpecialUser::with([
            'frame',
            'entranceEffect',
            'car',
            'flyingMessage',
            'gifts'
        ])->latest()->get();

        return response()->json([
            'status' => true,
            'message' => 'VIP list with all related data',
            'data' => $vips
        ]);
    }

    // GET: /api/vips/{id} (Single)
    public function show($id)
    {
        $vip = SpecialUser::with([
            'frame',
            'entranceEffect',
            'car',
            'flyingMessage',
            'gifts'
        ])->findOrFail($id);

        return response()->json([
            'status' => true,
            'message' => 'VIP details with all related data',
            'data' => $vip
        ]);
    }
}
