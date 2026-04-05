<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class GameController extends Controller
{
    public function index()
    {
        $games = Game::latest()->get();
        return view('game.index', compact('games'));
    }

    public function create()
    {
        return view('game.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'game_name'   => 'required|string|max:30',
            'game_link'   => 'required|url',
            'minimum_win' => 'required|string|max:40',
            'max_win'     => 'required|string',
            'image'       => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $game = new Game();
        $game->game_name   = $request->game_name;
        $game->game_link   = $request->game_link;
        $game->minimum_win = $request->minimum_win;
        $game->max_win     = $request->max_win;

        // IMAGE UPLOAD (your system)
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $timestamp = time();
            $filename = $timestamp . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('game'), $filename);
            $game->image = 'game/' . $filename;
        }

        $game->save();

        return redirect()->route('games.index')
                         ->with('success', 'Game created successfully.');
    }

    public function show($id)
    {
        $game = Game::findOrFail($id);
        return view('game.show', compact('game'));
    }

    public function edit($id)
    {
        $game = Game::findOrFail($id);
        return view('game.edit', compact('game'));
    }

    public function update(Request $request, $id)
    {
        $game = Game::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'game_name'   => 'required|string|max:30',
            'game_link'   => 'required|url',
            'minimum_win' => 'required|string|max:40',
            'max_win'     => 'required|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $game->game_name   = $request->game_name;
        $game->game_link   = $request->game_link;
        $game->minimum_win = $request->minimum_win;
        $game->max_win     = $request->max_win;

        // IMAGE UPDATE
        if ($request->hasFile('image')) {

            if ($game->image && file_exists(public_path($game->image))) {
                unlink(public_path($game->image));
            }

            $file = $request->file('image');
            $timestamp = time();
            $filename = $timestamp . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('game'), $filename);
            $game->image = 'game/' . $filename;
        }

        $game->save();

        return redirect()->route('games.index')
                         ->with('success', 'Game updated successfully.');
    }

    public function destroy($id)
    {
        $game = Game::findOrFail($id);

        if ($game->image && file_exists(public_path($game->image))) {
            unlink(public_path($game->image));
        }

        $game->delete();

        return redirect()->route('games.index')
                         ->with('success', 'Game deleted successfully.');
    }
}
