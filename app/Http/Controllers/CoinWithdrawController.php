<?php

namespace App\Http\Controllers;

use App\Models\CoinWithdraw;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CoinWithdrawController extends Controller
{
    public function index()
    {
        $coinWithdraws = CoinWithdraw::latest()->get();
        return view('coin_withdraw.index', compact('coinWithdraws'));
    }

    public function create()
    {
        return view('coin_withdraw.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'coins'  => 'required|string|max:30',
            'amount' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $coinWithdraw = new CoinWithdraw();
        $coinWithdraw->coins  = $request->coins;
        $coinWithdraw->amount = $request->amount;
        $coinWithdraw->save();

        return redirect()->route('coin-withdraws.index')
            ->with('success', 'Coin withdraw created successfully.');
    }

    public function show($id)
    {
        $coinWithdraw = CoinWithdraw::findOrFail($id);
        return view('coin_withdraw.show', compact('coinWithdraw'));
    }

    public function edit($id)
    {
        $coinWithdraw = CoinWithdraw::findOrFail($id);
        return view('coin_withdraw.edit', compact('coinWithdraw'));
    }

    public function update(Request $request, $id)
    {
        $coinWithdraw = CoinWithdraw::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'coins'  => 'required|string|max:30',
            'amount' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $coinWithdraw->coins  = $request->coins;
        $coinWithdraw->amount = $request->amount;
        $coinWithdraw->save();

        return redirect()->route('coin-withdraws.index')
            ->with('success', 'Coin withdraw updated successfully.');
    }

    public function destroy($id)
    {
        $coinWithdraw = CoinWithdraw::findOrFail($id);
        $coinWithdraw->delete();

        return redirect()->route('coin-withdraws.index')
            ->with('success', 'Coin withdraw deleted successfully.');
    }
}
