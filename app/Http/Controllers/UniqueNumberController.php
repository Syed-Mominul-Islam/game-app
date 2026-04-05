<?php

namespace App\Http\Controllers;

use App\Models\UniqueNumber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UniqueNumberController extends Controller
{
    public function index()
    {
        $uniqueNumbers = UniqueNumber::latest()->get();
        return view('unique_number.index', compact('uniqueNumbers'));
    }

    public function create()
    {
        return view('unique_number.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'unique_number' => 'required|string|max:30',
            'coin_value'    => 'required|integer|min:0',
            'validity_type' => 'required|in:Day,Week,Month,Year,Permanent',
            'validity'      => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $uniqueNumber = new UniqueNumber();
        $uniqueNumber->unique_number = $request->unique_number;
        $uniqueNumber->coin_value    = $request->coin_value;
        $uniqueNumber->validity_type = $request->validity_type;
        $uniqueNumber->validity      = $request->validity;
        $uniqueNumber->save();

        return redirect()->route('unique-numbers.index')
                         ->with('success', 'Unique number created successfully.');
    }

    public function show($id)
    {
        $uniqueNumber = UniqueNumber::findOrFail($id);
        return view('unique_number.show', compact('uniqueNumber'));
    }

    public function edit($id)
    {
        $uniqueNumber = UniqueNumber::findOrFail($id);
        return view('unique_number.edit', compact('uniqueNumber'));
    }

    public function update(Request $request, $id)
    {
        $uniqueNumber = UniqueNumber::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'unique_number' => 'required|string|max:30',
            'coin_value'    => 'required|integer|min:0',
            'validity_type' => 'required|in:Day,Week,Month,Year,Permanent',
            'validity'      => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $uniqueNumber->unique_number = $request->unique_number;
        $uniqueNumber->coin_value    = $request->coin_value;
        $uniqueNumber->validity_type = $request->validity_type;
        $uniqueNumber->validity      = $request->validity;
        $uniqueNumber->save();

        return redirect()->route('unique-numbers.index')
                         ->with('success', 'Unique number updated successfully.');
    }

    public function destroy($id)
    {
        $uniqueNumber = UniqueNumber::findOrFail($id);
        $uniqueNumber->delete();

        return redirect()->route('unique-numbers.index')
                         ->with('success', 'Unique number deleted successfully.');
    }
}
