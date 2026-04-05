<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gift;
use App\Models\GiftCategory;

class GiftController extends Controller
{
    public function index(Request $request)
    {
        $gift_categories = GiftCategory::withCount('gifts')->get();
        
        $query = Gift::with('category')->latest();
        
        // Filter by category if selected
        if ($request->has('category_id') && $request->category_id) {
            $query->where('gift_category_id', $request->category_id);
        }
        
        $gifts = $query->paginate(20);
        
        return view('gift.gifts.index', compact('gifts', 'gift_categories'));
    }

    /**
     * Show the form for creating a new gift.
     */
    public function create()
    {
        $categories = GiftCategory::all();
        return view('gift.gifts.create', compact('categories'));
    }

    /**
     * Store a newly created gift in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'gift_name'        => 'required|string|max:100',
            'coin'             => 'required|max:20',
            'type'             => 'required|in:Image,GIF,SVGA',
            'image'            => 'required',
            'gift_category_id' => 'required|exists:gift_categories,id',
        ]);

        $gift = new Gift();
        $gift->gift_name        = $request->gift_name;
        $gift->coin             = $request->coin;
        $gift->type             = $request->type;
        $gift->gift_category_id = $request->gift_category_id;
        $gift->status           = 'active';

        // Image upload
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('gift_files'), $filename);
            $gift->image = 'gift_files/' . $filename;
        }

        $gift->save();

        return redirect()->route('gifts.index')->with('success', 'Gift created successfully.');
    }

    /**
     * Display the specified gift.
     */
    public function show(Gift $gift)
    {
        return view('gift.gifts.show', compact('gift'));
    }

    /**
     * Show the form for editing the specified gift.
     */
    public function edit(Gift $gift)
    {
        $categories = GiftCategory::all();
        return view('gift.gifts.edit', compact('gift', 'categories'));
    }

    /**
     * Update the specified gift in storage.
     */
    public function update(Request $request, Gift $gift)
    {
        $request->validate([
            'gift_name'        => 'required|string|max:100',
            'coin'             => 'required|string|max:20',
            'type'             => 'required|in:Image,GIF,SVGA',
            'image'            => 'nullable',
            'gift_category_id' => 'required|exists:gift_categories,id',
        ]);

        $gift->gift_name        = $request->gift_name;
        $gift->coin             = $request->coin;
        $gift->type             = $request->type;
        $gift->gift_category_id = $request->gift_category_id;
        $gift->status           = $request->status;

        // Image update
        if ($request->hasFile('image')) {
            if ($gift->image && file_exists(public_path($gift->image))) {
                unlink(public_path($gift->image));
            }
            $file = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('gift_files'), $filename);
            $gift->image = 'gift_files/' . $filename;
        }

        $gift->save();

        return redirect()->route('gifts.index')->with('success', 'Gift updated successfully.');
    }

    /**
     * Remove the specified gift from storage.
     */
    public function destroy(Gift $gift)
    {
        if ($gift->image && file_exists(public_path($gift->image))) {
            unlink(public_path($gift->image));
        }

        $gift->delete();

        return redirect()->route('gifts.index')->with('success', 'Gift deleted successfully.');
    }
}
