<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Frame;
use App\Models\Ride;
use App\Models\Theme;



class StoreController extends Controller
{
   
   public function frameList()
    {
        $frames = Frame::where('status', 'active')->latest()->get();

        return response()->json([
            'status'  => true,
            'message' => 'Frames fetched successfully',
            'data'    => $frames,
        ], 200);
    }

    /**
     * Rides list
     */
    public function rideList()
    {
        $rides = Ride::where('status', 'active')->latest()->get();

        return response()->json([
            'status'  => true,
            'message' => 'Rides fetched successfully',
            'data'    => $rides,
        ], 200);
    }

    /**
     * Themes list
     */
    public function themeList()
    {
        $themes = Theme::where('status', 'active')->latest()->get();

        return response()->json([
            'status'  => true,
            'message' => 'Themes fetched successfully',
            'data'    => $themes,
        ], 200);
    }



}
