<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Badge;

class BadgeController extends Controller
{
    public function index()
    {
        $badges = Badge::latest()->get();

        return response()->json([
            'status' => true,
            'message' => 'Badges fetched successfully',
            'data' => $badges,
        ], 200);
    }

}
