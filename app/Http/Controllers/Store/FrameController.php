<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Frame;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FrameController extends Controller
{
     public function index()
    {
        $frames = Frame::latest()->get();
        return view('store.frames.index', compact('frames'));
    }

    public function create()
    {
        return view('store.frames.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'frame_name'    => 'required|max:30',
            'coins'         => 'required',
            'validity_type' => 'required|max:40',
            'validity'      => 'required',
            'image'         => 'required',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $frame = new Frame();
        $frame->frame_name    = $request->frame_name;
        $frame->coins         = $request->coins;
        $frame->validity_type = $request->validity_type;
        $frame->validity      = $request->validity;
        $frame->status        = 'active';

        // IMAGE UPLOAD (same system)
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $timestamp = time();
            $filename = $timestamp . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('frame'), $filename);
            $frame->image = 'frame/' . $filename;
        }

        $frame->save();

        return redirect()->route('frames.index')
                         ->with('success', 'Frame created successfully.');
    }

    public function show($id)
    {
        $frame = Frame::findOrFail($id);
        return view('store.frames.show', compact('frame'));
    }

    public function edit($id)
    {
        $frame = Frame::findOrFail($id);
        return view('store.frames.edit', compact('frame'));
    }

    public function update(Request $request, $id)
    {
        $frame = Frame::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'frame_name'    => 'required|max:30',
            'coins'         => 'required',
            'validity_type' => 'required|max:40',
            'validity'      => 'required',
            'image'         => 'nullable',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $frame->frame_name    = $request->frame_name;
        $frame->coins         = $request->coins;
        $frame->validity_type = $request->validity_type;
        $frame->validity      = $request->validity;
        $frame->status        = $request->status;

        // IMAGE UPDATE
        if ($request->hasFile('image')) {

            if ($frame->image && file_exists(public_path($frame->image))) {
                unlink(public_path($frame->image));
            }

            $file = $request->file('image');
            $timestamp = time();
            $filename = $timestamp . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('frame'), $filename);
            $frame->image = 'frame/' . $filename;
        }

        $frame->save();

        return redirect()->route('frames.index')
                         ->with('success', 'Frame updated successfully.');
    }

    public function destroy($id)
    {
        $frame = Frame::findOrFail($id);

        if ($frame->image && file_exists(public_path($frame->image))) {
            unlink(public_path($frame->image));
        }

        $frame->delete();

        return redirect()->route('frames.index')
                         ->with('success', 'Frame deleted successfully.');
    }
}
