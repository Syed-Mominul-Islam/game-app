<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GiftCategory;

class GiftCategoryController extends Controller
{
     public function index()
    {
        $categories = GiftCategory::latest()->paginate(20);
        return view('gift.gift_categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new category.
     */
    public function create()
    {
        return view('gift.gift_categories.create');
    }

    /**
     * Store a newly created category in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_name' => 'required|string|max:255',
        ]);

        GiftCategory::create([
            'category_name' => $request->category_name,
        ]);

        return redirect()
            ->route('gift-categories.index')
            ->with('success', 'Gift category created successfully.');
    }



    /**
     * Show the form for editing the category.
     */
    public function edit(GiftCategory $giftCategory)
    {
        return view('gift.gift_categories.edit', compact('giftCategory'));
    }

    /**
     * Update the specified category in storage.
     */
    public function update(Request $request, GiftCategory $giftCategory)
    {
        $request->validate([
            'category_name' => 'required|string|max:255',
        ]);

        $giftCategory->update([
            'category_name' => $request->category_name,
        ]);

        return redirect()
            ->route('gift-categories.index')
            ->with('success', 'Gift category updated successfully.');
    }

    /**
     * Remove the specified category from storage.
     */
    public function destroy(GiftCategory $giftCategory)
    {
        $giftCategory->delete();

        return redirect()
            ->route('gift-categories.index')
            ->with('success', 'Gift category deleted successfully.');
    }
}
