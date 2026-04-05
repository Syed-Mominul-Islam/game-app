<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TagController extends Controller
{
    public function index()
    {
        $tags = Tag::latest()->get();
        return view('tag.index', compact('tags'));
    }

    public function create()
    {
        return view('tag.create');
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

        $tag = new Tag();
        $tag->title = $request->title;

        // IMAGE UPLOAD (your system)
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $timestamp = time();
            $filename = $timestamp . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('tag'), $filename);
            $tag->image = 'tag/' . $filename;
        }

        $tag->save();

        return redirect()->route('tags.index')
                         ->with('success', 'Tag created successfully.');
    }

    public function show($id)
    {
        $tag = Tag::findOrFail($id);
        return view('tag.show', compact('tag'));
    }

    public function edit($id)
    {
        $tag = Tag::findOrFail($id);
        return view('tag.edit', compact('tag'));
    }

    public function update(Request $request, $id)
    {
        $tag = Tag::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'image' => 'nullable',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $tag->title = $request->title;

        // IMAGE UPDATE
        if ($request->hasFile('image')) {

            if ($tag->image && file_exists(public_path($tag->image))) {
                unlink(public_path($tag->image));
            }

            $file = $request->file('image');
            $timestamp = time();
            $filename = $timestamp . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('tag'), $filename);
            $tag->image = 'tag/' . $filename;
        }

        $tag->save();

        return redirect()->route('tags.index')
                         ->with('success', 'Tag updated successfully.');
    }

    public function destroy($id)
    {
        $tag = Tag::findOrFail($id);

        if ($tag->image && file_exists(public_path($tag->image))) {
            unlink(public_path($tag->image));
        }

        $tag->delete();

        return redirect()->route('tags.index')
                         ->with('success', 'Tag deleted successfully.');
    }
}
