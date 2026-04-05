<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GiftBanner;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class GiftBannerController extends Controller
{
    public function index()
    {
        $banners = GiftBanner::latest()->paginate(20);
        return view('gift_banners.index', compact('banners'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('gift_banners.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'link_url' => 'nullable|url|max:100',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:active,deactivated',
        ]);

        $banner = new GiftBanner();
        $banner->link_url = $request->link_url;
        $banner->status = $request->status;
        $banner->added_id = Auth::id();

        // Image upload
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('gift_banners'), $filename);
            $banner->image = 'gift_banners/' . $filename;
        }

        $banner->save();

        return redirect()
            ->route('gift-banners.index')
            ->with('success', 'Gift banner created successfully');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(GiftBanner $giftBanner)
    {
        return view('gift_banners.edit', compact('giftBanner'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, GiftBanner $giftBanner)
    {
        $request->validate([
            'link_url' => 'nullable|url|max:100',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:active,deactivated',
        ]);

        $giftBanner->link_url = $request->link_url;
        $giftBanner->status = $request->status;

        // Replace image if uploaded
        if ($request->hasFile('image')) {

            if ($giftBanner->image && File::exists(public_path($giftBanner->image))) {
                File::delete(public_path($giftBanner->image));
            }

            $file = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('gift_banners'), $filename);
            $giftBanner->image = 'gift_banners/' . $filename;
        }

        $giftBanner->save();

        return redirect()
            ->route('gift-banners.index')
            ->with('success', 'Gift banner updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(GiftBanner $giftBanner)
    {
        if ($giftBanner->image && File::exists(public_path($giftBanner->image))) {
            File::delete(public_path($giftBanner->image));
        }

        $giftBanner->delete();

        return redirect()
            ->route('gift-banners.index')
            ->with('success', 'Gift banner deleted successfully');
    }
}
