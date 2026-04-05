<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HomeBanner;
use App\Models\GameBanner;
use App\Models\SplashBanner;
use App\Models\GiftBanner;

class BannerController extends Controller
{
    public function homeBanners()
    {
        $banners = HomeBanner::latest()->get();

        return response()->json([
            'status'  => true,
            'message' => 'Home banners fetched successfully',
            'data'    => $banners,
        ], 200);
    }

    /**
     * Game banners
     */
    public function gameBanners()
    {
        $banners = GameBanner::latest()->get();

        return response()->json([
            'status'  => true,
            'message' => 'Game banners fetched successfully',
            'data'    => $banners,
        ], 200);
    }

    /**
     * Splash banners
     */
    public function splashBanners()
    {
        $banners = SplashBanner::latest()->get();

        return response()->json([
            'status'  => true,
            'message' => 'Splash banners fetched successfully',
            'data'    => $banners,
        ], 200);
    }

    /**
     * Gift banners
     */
    public function giftBanners()
    {
        $banners = GiftBanner::latest()->get();

        return response()->json([
            'status'  => true,
            'message' => 'Gift banners fetched successfully',
            'data'    => $banners,
        ], 200);
    }
    
}
