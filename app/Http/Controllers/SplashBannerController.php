<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SplashBanner;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class SplashBannerController extends Controller
{
     public function index()
    {
        $banners = SplashBanner::latest()->paginate(20);
        return view('splash_banners.index', compact('banners'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('splash_banners.create');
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

        $banner = new SplashBanner();
        $banner->link_url = $request->link_url;
        $banner->status = $request->status;
        $banner->added_id = Auth::id();

        // Image upload
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('splash_banners'), $filename);
            $banner->image = 'splash_banners/' . $filename;
        }

        $banner->save();

        return redirect()
            ->route('splash-banners.index')
            ->with('success', 'Splash banner created successfully');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SplashBanner $splashBanner)
    {
        return view('splash_banners.edit', compact('splashBanner'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SplashBanner $splashBanner)
    {
        $request->validate([
            'link_url' => 'nullable|url|max:100',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:active,deactivated',
        ]);

        $splashBanner->link_url = $request->link_url;
        $splashBanner->status = $request->status;

        // Replace image if uploaded
        if ($request->hasFile('image')) {

            if ($splashBanner->image && File::exists(public_path($splashBanner->image))) {
                File::delete(public_path($splashBanner->image));
            }

            $file = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('splash_banners'), $filename);
            $splashBanner->image = 'splash_banners/' . $filename;
        }

        $splashBanner->save();

        return redirect()
            ->route('splash-banners.index')
            ->with('success', 'Splash banner updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SplashBanner $splashBanner)
    {
        if ($splashBanner->image && File::exists(public_path($splashBanner->image))) {
            File::delete(public_path($splashBanner->image));
        }

        $splashBanner->delete();

        return redirect()
            ->route('splash-banners.index')
            ->with('success', 'Splash banner deleted successfully');
    }
}
