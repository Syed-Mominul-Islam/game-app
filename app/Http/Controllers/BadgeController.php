<?php

namespace App\Http\Controllers;

use App\Models\Badge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BadgeController extends Controller
{
    public function index()
    {
        $badges = Badge::latest()->get();
        return view('badge.index', compact('badges'));
    }

    public function create()
    {
        return view('badge.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $badge = new Badge();
        $badge->title = $request->title;

        // IMAGE UPLOAD (your system)
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $timestamp = time();
            $filename = $timestamp . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('badge'), $filename);
            $badge->image = 'badge/' . $filename;
        }

        $badge->save();

        return redirect()->route('badges.index')
                         ->with('success', 'Badge created successfully.');
    }

    public function show($id)
    {
        $badge = Badge::findOrFail($id);
        return view('badge.show', compact('badge'));
    }

    public function edit($id)
    {
        $badge = Badge::findOrFail($id);
        return view('badge.edit', compact('badge'));
    }

    public function update(Request $request, $id)
    {
        $badge = Badge::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $badge->title = $request->title;

        // IMAGE UPDATE
        if ($request->hasFile('image')) {

            if ($badge->image && file_exists(public_path($badge->image))) {
                unlink(public_path($badge->image));
            }

            $file = $request->file('image');
            $timestamp = time();
            $filename = $timestamp . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('badge'), $filename);
            $badge->image = 'badge/' . $filename;
        }

        $badge->save();

        return redirect()->route('badges.index')
                         ->with('success', 'Badge updated successfully.');
    }

    public function destroy($id)
    {
        $badge = Badge::findOrFail($id);

        if ($badge->image && file_exists(public_path($badge->image))) {
            unlink(public_path($badge->image));
        }

        $badge->delete();

        return redirect()->route('badges.index')
                         ->with('success', 'Badge deleted successfully.');
    }
}
