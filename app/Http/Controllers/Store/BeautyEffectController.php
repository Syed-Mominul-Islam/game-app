<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\BeautyEffect;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BeautyEffectController extends Controller
{
     public function index()
    {
        $beautyEffects = BeautyEffect::latest()->get();
        return view('store.beauty_effects.index', compact('beautyEffects'));
    }

    public function create()
    {
        return view('store.beauty_effects.create');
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

        $beautyEffect = new BeautyEffect();
        $beautyEffect->title = $request->title;

        // IMAGE UPLOAD (your system)
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $timestamp = time();
            $filename = $timestamp . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('beauty_effect'), $filename);
            $beautyEffect->image = 'beauty_effect/' . $filename;
        }

        $beautyEffect->save();

        return redirect()->route('beauty_effects.index')
                         ->with('success', 'Beauty effect created successfully.');
    }

    public function show($id)
    {
        $beautyEffect = BeautyEffect::findOrFail($id);
        return view('store.beauty_effects.show', compact('beautyEffect'));
    }

    public function edit($id)
    {
        $beautyEffect = BeautyEffect::findOrFail($id);
        return view('store.beauty_effects.edit', compact('beautyEffect'));
    }

    public function update(Request $request, $id)
    {
        $beautyEffect = BeautyEffect::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'image' => 'nullable',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $beautyEffect->title = $request->title;

        // IMAGE UPDATE
        if ($request->hasFile('image')) {

            if ($beautyEffect->image && file_exists(public_path($beautyEffect->image))) {
                unlink(public_path($beautyEffect->image));
            }

            $file = $request->file('image');
            $timestamp = time();
            $filename = $timestamp . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('beauty_effect'), $filename);
            $beautyEffect->image = 'beauty_effect/' . $filename;
        }

        $beautyEffect->save();

        return redirect()->route('beauty_effects.index')
                         ->with('success', 'Beauty effect updated successfully.');
    }

    public function destroy($id)
    {
        $beautyEffect = BeautyEffect::findOrFail($id);

        if ($beautyEffect->image && file_exists(public_path($beautyEffect->image))) {
            unlink(public_path($beautyEffect->image));
        }

        $beautyEffect->delete();

        return redirect()->route('beauty_effects.index')
                         ->with('success', 'Beauty effect deleted successfully.');
    }
}
