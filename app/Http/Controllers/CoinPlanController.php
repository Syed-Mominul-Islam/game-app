<?php

namespace App\Http\Controllers;

use App\Models\CoinPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CoinPlanController extends Controller
{
    public function index()
    {
        $coinPlans = CoinPlan::latest()->get();
        return view('coin_plan.index', compact('coinPlans'));
    }

    public function create()
    {
        return view('coin_plan.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'coins'       => 'required|string|max:30',
            'amount'      => 'required|numeric|min:0',
            'product_key' => 'required|string|max:40',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $coinPlan = new CoinPlan();
        $coinPlan->coins       = $request->coins;
        $coinPlan->amount      = $request->amount;
        $coinPlan->product_key = $request->product_key;
        $coinPlan->save();

        return redirect()->route('coin-plans.index')
                         ->with('success', 'Coin plan created successfully.');
    }

    public function show($id)
    {
        $coinPlan = CoinPlan::findOrFail($id);
        return view('coin_plan.show', compact('coinPlan'));
    }

    public function edit($id)
    {
        $coinPlan = CoinPlan::findOrFail($id);
        return view('coin_plan.edit', compact('coinPlan'));
    }

    public function update(Request $request, $id)
    {
        $coinPlan = CoinPlan::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'coins'       => 'required|string|max:30',
            'amount'      => 'required|numeric|min:0',
            'product_key' => 'required|string|max:40',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $coinPlan->coins       = $request->coins;
        $coinPlan->amount      = $request->amount;
        $coinPlan->product_key = $request->product_key;
        $coinPlan->save();

        return redirect()->route('coin-plans.index')
                         ->with('success', 'Coin plan updated successfully.');
    }

    public function destroy($id)
    {
        $coinPlan = CoinPlan::findOrFail($id);
        $coinPlan->delete();

        return redirect()->route('coin-plans.index')
                         ->with('success', 'Coin plan deleted successfully.');
    }
}
