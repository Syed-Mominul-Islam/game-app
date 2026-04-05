<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        // Load roles relationship
        $user = $request->user()->load('roles');

        return response()->json([
            'status' => true,
            'message' => 'Profile fetched successfully',
            'data' => $user
        ]);
    }



    public function update(Request $request)
    {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'name'   => 'nullable|string|max:255',
            'bio'    => 'nullable|string|max:2000',
            'gender' => 'nullable|in:Male,Female,Other',
            'dob'    => 'nullable|date|before:today',
            'image'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 400);
        }

        // Update fields if provided
        if ($request->filled('name'))   $user->name = $request->name;
        if ($request->filled('bio'))    $user->bio = $request->bio;
        if ($request->filled('gender')) $user->gender = $request->gender;
        if ($request->filled('dob'))    $user->dob = $request->dob;
        if ($request->filled('country'))    $user->country = $request->country;

        /**
         * Image upload (YOUR METHOD)
         */
        if ($request->hasFile('image')) {

            // delete old image if exists
            if ($user->photo && file_exists(public_path($user->photo))) {
                unlink(public_path($user->photo));
            }

            $file = $request->file('image');
            $timestamp = time();
            $filename = $timestamp . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            // ensure directory exists
            if (!file_exists(public_path('profile'))) {
                mkdir(public_path('profile'), 0777, true);
            }

            $file->move(public_path('profile'), $filename);

            // save relative path in DB
            $user->photo = 'profile/' . $filename;
        }

        $user->save();

        // Load roles & append image url
        $user = $user->fresh()->load('roles');
        $user->photo_url = $user->photo ? asset($user->photo) : null;

        return response()->json([
            'status' => true,
            'message' => 'Profile updated successfully',
            'data' => $user
        ]);
    }
    
    
    
    public function toggleProfileHide(Request $request)
    {
        $request->validate([
            'profile_hide' => 'required|boolean'
        ]);

        $user = $request->user(); // logged-in user

        $user->profile_hide = $request->profile_hide;
        $user->save();

        return response()->json([
            'status' => true,
            'message' => $user->profile_hide ? 'Profile hidden successfully' : 'Profile visible successfully',
            'profile_hide' => $user->profile_hide
        ]);
    }

    // 🔹 Get User Profile (Respect Hide)
    public function getProfile($id)
    {
        $user = User::findOrFail($id);

        // If profile is hidden
        if ($user->profile_hide == 1) {
            return response()->json([
                'status' => false,
                'message' => 'This profile is hidden by the user.'
            ], 403);
        }

        return response()->json([
            'status' => true,
            'message' => 'User profile data',
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'username' => $user->username ?? null,
                'avatar' => $user->avatar ?? null,
                'bio' => $user->bio ?? null,
            ]
        ]);
    }






}
