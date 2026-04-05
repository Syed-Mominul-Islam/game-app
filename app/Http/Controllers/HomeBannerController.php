<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HomeBanner;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class HomeBannerController extends Controller
{

    public function index()
    {
        $banners = HomeBanner::latest()->paginate(10);
        
        // Add these variables
        $activeBannersCount = HomeBanner::where('status', 'active')->count();
        $inactiveBannersCount = HomeBanner::where('status', 'deactivated')->count();
        
        return view('home_banners.index', compact(
            'banners',
            'activeBannersCount',
            'inactiveBannersCount'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('home_banners.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'link_url' => 'nullable|url|max:100',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        
        

        $banner = new HomeBanner();
        $banner->link_url = $request->link_url;
        $banner->added_id = Auth::id();
        
        
        $banner->status = 'active';

        // Image upload
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('home_banners'), $filename);
            $banner->image = 'home_banners/' . $filename;
        }

        $banner->save();

        return redirect()
            ->route('home-banners.index')
            ->with('success', 'Home banner created successfully');
    }

  
    public function edit(HomeBanner $homeBanner)
    {
        return view('admin.home_banners.edit', compact('homeBanner'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, HomeBanner $homeBanner)
    {
        $request->validate([
            'link_url' => 'nullable|url|max:100',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        
        


        $homeBanner->link_url = $request->link_url;
        
        $homeBanner->status = $request->status;


        // Update image
        if ($request->hasFile('image')) {

            // Delete old image
            if ($homeBanner->image && File::exists(public_path($homeBanner->image))) {
                File::delete(public_path($homeBanner->image));
            }

            $file = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('home_banners'), $filename);
            $homeBanner->image = 'home_banners/' . $filename;
        }

        $homeBanner->save();

        return redirect()
            ->route('home-banners.index')
            ->with('success', 'Home banner updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(HomeBanner $homeBanner)
    {
        // Delete image
        if ($homeBanner->image && File::exists(public_path($homeBanner->image))) {
            File::delete(public_path($homeBanner->image));
        }

        $homeBanner->delete();

        return redirect()
            ->route('home-banners.index')
            ->with('success', 'Home banner deleted successfully');
    }
}
