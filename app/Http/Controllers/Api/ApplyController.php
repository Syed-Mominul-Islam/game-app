<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BuyRide;
use App\Models\BuyFrame;
use App\Models\BuyTheme;
use Illuminate\Http\Request;

class ApplyController extends Controller
{
    public function applyRide(Request $request)
    {
        $data = $request->validate([
            'ride_id' => ['required','integer','exists:rides,id'],
        ]);

        $user = $request->user();

        $purchased = BuyRide::where('user_id', $user->id)
            ->where('ride_id', $data['ride_id'])
            ->where('status', 'Paid')
            ->exists();

        if (!$purchased) {
            return response()->json(['success'=>false,'message'=>'Ride not purchased or not paid'], 403);
        }

        $user->ride_id = $data['ride_id'];
        $user->save();

        return response()->json(['success'=>true,'message'=>'Ride applied']);
    }

    public function applyFrame(Request $request)
    {
        $data = $request->validate([
            'frame_id' => ['required','integer','exists:frames,id'],
        ]);

        $user = $request->user();

        $purchased = BuyFrame::where('user_id', $user->id)
            ->where('frame_id', $data['frame_id'])
            ->where('status', 'Paid')
            ->exists();

        if (!$purchased) {
            return response()->json(['success'=>false,'message'=>'Frame not purchased or not paid'], 403);
        }

        $user->frame_id = $data['frame_id'];
        $user->save();

        return response()->json(['success'=>true,'message'=>'Frame applied']);
    }

    public function applyTheme(Request $request)
    {
        $data = $request->validate([
            'theme_id' => ['required','integer','exists:themes,id'],
        ]);

        $user = $request->user();

        $purchased = BuyTheme::where('user_id', $user->id)
            ->where('theme_id', $data['theme_id'])
            ->where('status', 'Paid')
            ->exists();

        if (!$purchased) {
            return response()->json(['success'=>false,'message'=>'Theme not purchased or not paid'], 403);
        }

        $user->theme_id = $data['theme_id'];
        $user->save();

        return response()->json(['success'=>true,'message'=>'Theme applied']);
    }
}
