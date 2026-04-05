<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Ride;

class RideController extends Controller
{
     public function index()
    {
        $rides = Ride::latest()->get();
        return view('store.rides.index', compact('rides'));
    }

    public function create()
    {
        return view('store.rides.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ride_name'     => 'required|string|max:30',
            'coins'         => 'required|string',
            'validity_type' => 'required|string|max:40',
            'validity'      => 'required|string',
            'image'         => 'required|max:15048',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $ride = new Ride();
        $ride->ride_name     = $request->ride_name;
        $ride->coins         = $request->coins;
        $ride->validity_type = $request->validity_type;
        $ride->validity      = $request->validity;
        $ride->ride_type     = $request->ride_type;
        $ride->status        = 'active';

        // IMAGE UPLOAD (your system)
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $timestamp = time();
            $filename = $timestamp . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('ride'), $filename);
            $ride->image = 'ride/' . $filename;
        }

        $ride->save();

        return redirect()->route('rides.index')->with('success', 'Ride created successfully');
    }

    public function edit($id)
    {
        $ride = Ride::findOrFail($id);
        return view('store.rides.edit', compact('ride'));
    }

    public function update(Request $request, $id)
    {
        $ride = Ride::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'ride_name'     => 'nullable|string|max:30',
            'coins'         => 'nullable',
            'validity_type' => 'nullable|string|max:40',
            'validity'      => 'nullable|string',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png|max:15048',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $ride->ride_name     = $request->ride_name;
        $ride->coins         = $request->coins;
        $ride->validity_type = $request->validity_type;
        $ride->validity      = $request->validity;
        $ride->ride_type     = $request->ride_type;
        $ride->status        = $request->status;

        // IMAGE UPDATE (your system)
        if ($request->hasFile('image')) {

            // delete old image
            if ($ride->image && file_exists(public_path($ride->image))) {
                unlink(public_path($ride->image));
            }

            $file = $request->file('image');
            $timestamp = time();
            $filename = $timestamp . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('ride'), $filename);
            $ride->image = 'ride/' . $filename;
        }

        $ride->save();

        return redirect()->route('rides.index')->with('success', 'Ride updated successfully');
    }

    public function destroy($id)
    {
        $ride = Ride::findOrFail($id);

        if ($ride->image && file_exists(public_path($ride->image))) {
            unlink(public_path($ride->image));
        }

        $ride->delete();

        return redirect()->route('rides.index')->with('success', 'Ride deleted successfully');
    }
}
