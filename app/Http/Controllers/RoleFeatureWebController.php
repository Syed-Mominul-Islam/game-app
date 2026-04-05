<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RoleFeature;
use Spatie\Permission\Models\Role;

class RoleFeatureWebController extends Controller
{
    public function index(Request $request)
    {
        $roles = Role::all();

        $selectedRole = $request->role_id;

        $features = [];

        if ($selectedRole) {
            $features = RoleFeature::where('role_id', $selectedRole)->get();
        }

        return view('role_features.index', compact('roles', 'features', 'selectedRole'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'role_id' => 'required|exists:roles,id',
            'feature_name' => 'required|string',
            'status' => 'required|in:enable,disable',
        ]);

        RoleFeature::updateOrCreate(
            [
                'role_id' => $request->role_id,
                'feature_name' => $request->feature_name
            ],
            [
                'status' => $request->status
            ]
        );

        return redirect()->back()->with('success', 'Feature saved successfully.');
    }

    public function toggle($id)
    {
        $feature = RoleFeature::findOrFail($id);

        $feature->status = $feature->status === 'enable'
            ? 'disable'
            : 'enable';

        $feature->save();

        return redirect()->back()->with('success', 'Status updated.');
    }

    public function destroy($id)
    {
        RoleFeature::findOrFail($id)->delete();

        return redirect()->back()->with('success', 'Feature deleted.');
    }
}