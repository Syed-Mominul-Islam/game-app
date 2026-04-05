<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GiftCategory;
use App\Models\Gift;

class GiftController extends Controller
{
    public function categories()
    {
        $categories = GiftCategory::latest()->get();

        return response()->json([
            'status'  => true,
            'message' => 'Gift categories fetched successfully',
            'data'    => $categories,
        ], 200);
    }

    /**
     * Gift categories with category-wise gifts
     */
/**
 * Get all categories with their active gifts
 */
public function categoryWiseGifts()
{
    $categories = GiftCategory::with(['gifts' => function ($query) {
            $query->where('status', 'active')
                  ->latest();
        }])
        ->latest()
        ->get();
    
    // Remove categories with no active gifts (optional)
    $categories = $categories->filter(function ($category) {
        return $category->gifts->count() > 0;
    })->values();
    
    return response()->json([
        'status'  => true,
        'message' => 'Gift categories with gifts fetched successfully',
        'data'    => $categories,
    ], 200);
}

/**
 * Get gifts by category ID (active only)
 */
public function giftsByCategory($categoryId)
{
    $category = GiftCategory::with(['gifts' => function ($query) {
            $query->where('status', 'active')
                  ->latest();
        }])
        ->where('id', $categoryId)
        ->first();
    
    if (!$category) {
        return response()->json([
            'status'  => false,
            'message' => 'Gift category not found or inactive',
        ], 404);
    }
    
    return response()->json([
        'status'  => true,
        'message' => 'Gifts fetched successfully',
        'data'    => $category,
    ], 200);
}

    /**
     * Gifts by category ID
   
    public function giftsByCategory($categoryId)
    {
        $category = GiftCategory::with('gifts')->find($categoryId);

        if (!$category) {
            return response()->json([
                'status'  => false,
                'message' => 'Gift category not found',
            ], 404);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Gifts fetched successfully',
            'data'    => $category,
        ], 200);
    }
      */

    /**
     * All gifts
     */
    public function allGifts()
    {
        $gifts = Gift::where('status', 'active')->latest()->get();

        return response()->json([
            'status'  => true,
            'message' => 'All gifts fetched successfully',
            'data'    => $gifts,
        ], 200);
    }
}
