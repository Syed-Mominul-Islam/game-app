<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GameBanner;
use Illuminate\Support\Facades\Auth;

class GameBannerController extends Controller
{
     public function index()
    {
        $banners = GameBanner::latest()->paginate(20);
        return view('game_banners.index', compact('banners'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('game_banners.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'link_url' => 'nullable|url|max:100',
            'image'    => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status'   => 'required|in:active,deactivated',
        ]);

        $banner = new GameBanner();
        $banner->link_url = $request->link_url;
        $banner->status   = $request->status;
        $banner->added_id = Auth::id();

        // Image upload
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('game_banners'), $filename);
            $banner->image = 'game_banners/' . $filename;
        }

        $banner->save();

        return redirect()
            ->route('game-banners.index')
            ->with('success', 'Game banner created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(GameBanner $gameBanner)
    {
        return view('game_banners.show', compact('gameBanner'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(GameBanner $gameBanner)
    {
        return view('game_banners.edit', compact('gameBanner'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, GameBanner $gameBanner)
    {
        $request->validate([
            'link_url' => 'nullable|url|max:100',
            'image'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status'   => 'required|in:active,deactivated',
        ]);

        $gameBanner->link_url = $request->link_url;
        $gameBanner->status   = $request->status;

        // Image update
        if ($request->hasFile('image')) {
            if ($gameBanner->image && file_exists(public_path($gameBanner->image))) {
                unlink(public_path($gameBanner->image));
            }

            $file = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('game_banners'), $filename);
            $gameBanner->image = 'game_banners/' . $filename;
        }

        $gameBanner->save();

        return redirect()
            ->route('game-banners.index')
            ->with('success', 'Game banner updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(GameBanner $gameBanner)
    {
        if ($gameBanner->image && file_exists(public_path($gameBanner->image))) {
            unlink(public_path($gameBanner->image));
        }

        $gameBanner->delete();

        return redirect()
            ->route('game-banners.index')
            ->with('success', 'Game banner deleted successfully');
    }


}
