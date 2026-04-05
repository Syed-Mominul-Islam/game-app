<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Reaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ReactionController extends Controller
{
    public function index()
    {
        $reactions = Reaction::latest()->get();
        return view('store.reactions.index', compact('reactions'));
    }

    public function create()
    {
        return view('store.reactions.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'image' => 'required',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $reaction = new Reaction();
        $reaction->title = $request->title;

        // IMAGE UPLOAD (your system)
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $timestamp = time();
            $filename = $timestamp . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('reaction'), $filename);
            $reaction->image = 'reaction/' . $filename;
        }

        $reaction->save();

        return redirect()->route('reactions.index')
                         ->with('success', 'Reaction created successfully.');
    }

    public function show($id)
    {
        $reaction = Reaction::findOrFail($id);
        return view('store.reactions.show', compact('reaction'));
    }

    public function edit($id)
    {
        $reaction = Reaction::findOrFail($id);
        return view('store.reactions.edit', compact('reaction'));
    }

    public function update(Request $request, $id)
    {
        $reaction = Reaction::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'image' => 'nullable',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $reaction->title = $request->title;

        // IMAGE UPDATE
        if ($request->hasFile('image')) {

            if ($reaction->image && file_exists(public_path($reaction->image))) {
                unlink(public_path($reaction->image));
            }

            $file = $request->file('image');
            $timestamp = time();
            $filename = $timestamp . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('reaction'), $filename);
            $reaction->image = 'reaction/' . $filename;
        }

        $reaction->save();

        return redirect()->route('reactions.index')
                         ->with('success', 'Reaction updated successfully.');
    }

    public function destroy($id)
    {
        $reaction = Reaction::findOrFail($id);

        if ($reaction->image && file_exists(public_path($reaction->image))) {
            unlink(public_path($reaction->image));
        }

        $reaction->delete();

        return redirect()->route('reactions.index')
                         ->with('success', 'Reaction deleted successfully.');
    }


}
