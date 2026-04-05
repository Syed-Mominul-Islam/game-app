<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Theme;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ThemeController extends Controller
{
      public function index()
    {
        $themes = Theme::latest()->get();
        return view('store.themes.index', compact('themes'));
    }

    public function create()
    {
        return view('themes.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'theme_name'    => 'required|max:30',
            'coins'         => 'required',
            'validity_type' => 'required|max:40',
            'validity'      => 'required',
            'image'         => 'required',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $theme = new Theme();
        $theme->theme_name    = $request->theme_name;
        $theme->coins         = $request->coins;
        $theme->validity_type = $request->validity_type;
        $theme->validity      = $request->validity;
        $theme->status        = 'active';

        // Image upload (your system)
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $timestamp = time();
            $filename = $timestamp . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('theme'), $filename);
            $theme->image = 'theme/' . $filename;
        }

        $theme->save();

        return redirect()->route('themes.index')->with('success', 'Theme created successfully.');
    }

    public function show($id)
    {
        $theme = Theme::findOrFail($id);
        return view('store.themes.show', compact('theme'));
    }

    public function edit($id)
    {
        $theme = Theme::findOrFail($id);
        return view('store.themes.edit', compact('theme'));
    }

    public function update(Request $request, $id)
    {
        $theme = Theme::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'theme_name'    => 'required',
            'coins'         => 'required',
            'validity_type' => 'required',
            'validity'      => 'required',
            'image'         => 'nullable',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $theme->theme_name    = $request->theme_name;
        $theme->coins         = $request->coins;
        $theme->validity_type = $request->validity_type;
        $theme->validity      = $request->validity;
        $theme->status        = $request->status;

        // Image update (your system)
        if ($request->hasFile('image')) {

            // delete old image
            if ($theme->image && file_exists(public_path($theme->image))) {
                unlink(public_path($theme->image));
            }

            $file = $request->file('image');
            $timestamp = time();
            $filename = $timestamp . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('theme'), $filename);
            $theme->image = 'theme/' . $filename;
        }

        $theme->save();

        return redirect()->route('themes.index')->with('success', 'Theme updated successfully.');
    }

    public function destroy($id)
    {
        $theme = Theme::findOrFail($id);

        if ($theme->image && file_exists(public_path($theme->image))) {
            unlink(public_path($theme->image));
        }

        $theme->delete();

        return redirect()->route('themes.index')->with('success', 'Theme deleted successfully.');
    }
}
