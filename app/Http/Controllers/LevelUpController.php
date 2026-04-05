<?php

namespace App\Http\Controllers;

use App\Models\LevelUp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LevelUpController extends Controller
{
    public function index()
    {
        $levelUps = LevelUp::orderBy('level_number', 'asc')->get();
        return view('level_up.index', compact('levelUps'));
    }

    public function create()
    {
        return view('level_up.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'level_name'     => 'required|string|max:40',
            'level_number'   => 'required|string|max:20',
            'coin_threshold' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $levelUp = new LevelUp();
        $levelUp->level_name = $request->level_name;
        $levelUp->level_number = $request->level_number;
        $levelUp->coin_threshold = $request->coin_threshold;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $timestamp = time();
            $filename = $timestamp . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('level_up'), $filename);
            $levelUp->image = 'level_up/' . $filename;
        }
        $levelUp->save();

        return redirect()->route('level-ups.index')
                         ->with('success', 'Level up created successfully.');
    }

    public function show($id)
    {
        $levelUp = LevelUp::findOrFail($id);
        return view('level_up.show', compact('levelUp'));
    }

    public function edit($id)
    {
        $levelUp = LevelUp::findOrFail($id);
        return view('level_up.edit', compact('levelUp'));
    }

    public function update(Request $request, $id)
    {
        $levelUp = LevelUp::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'level_name'     => 'required|string|max:40',
            'level_number'   => 'required|string|max:20',
            'coin_threshold' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $levelUp->level_name = $request->level_name;
        $levelUp->level_number = $request->level_number;
        $levelUp->coin_threshold = $request->coin_threshold;
        if ($request->hasFile('image')) {

            if ($levelUp->image && file_exists(public_path($levelUp->image))) {
                unlink(public_path($levelUp->image));
            }

            $file = $request->file('image');
            $timestamp = time();
            $filename = $timestamp . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('level_up'), $filename);
            $levelUp->image = 'level_up/' . $filename;
        }
        $levelUp->save();

        return redirect()->route('level-ups.index')
                         ->with('success', 'Level up updated successfully.');
    }

    public function destroy($id)
    {
        $levelUp = LevelUp::findOrFail($id);
        if ($levelUp->image && file_exists(public_path($levelUp->image))) {
            unlink(public_path($levelUp->image));
        }
        $levelUp->delete();

        return redirect()->route('level-ups.index')
                         ->with('success', 'Level up deleted successfully.');
    }
}
