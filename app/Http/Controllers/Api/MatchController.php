<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\UserLike;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MatchController extends Controller
{
    public function like(Request $request, $id)
    {
        $me = $request->user()->id;
        $other = (int)$id;

        if ($me === $other) {
            return response()->json(['success'=>false,'message'=>'Cannot like yourself'], 422);
        }

        UserLike::firstOrCreate([
            'liker_id' => $me,
            'liked_id' => $other
        ]);

        $isMatch = UserLike::where('liker_id', $other)
            ->where('liked_id', $me)
            ->exists();

        return response()->json([
            'success' => true,
            'message' => $isMatch ? 'Matched!' : 'Liked',
            'data' => ['matched' => $isMatch]
        ]);
    }

    public function unlike(Request $request, $id)
    {
        $me = $request->user()->id;

        UserLike::where('liker_id', $me)
            ->where('liked_id', $id)
            ->delete();

        return response()->json(['success'=>true,'message'=>'Unliked']);
    }

    // Matches = users I liked who also liked me
    public function myMatches(Request $request)
    {
        $me = $request->user()->id;

        // get all users I liked
        $likedIds = UserLike::where('liker_id', $me)->pluck('liked_id');

        // those who liked me back
        $matches = UserLike::where('liked_id', $me)
            ->whereIn('liker_id', $likedIds)
            ->latest()
            ->paginate(20);

        return response()->json(['success'=>true,'data'=>$matches]);
    }
}

