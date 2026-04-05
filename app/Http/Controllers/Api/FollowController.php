<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\UserFollow;
use Illuminate\Http\Request;

class FollowController extends Controller
{
    public function follow(Request $request, $id)
    {
        $me = $request->user()->id;
        $target = (int)$id;

        if ($me === $target) {
            return response()->json(['success'=>false,'message'=>'Cannot follow yourself'], 422);
        }

        UserFollow::firstOrCreate([
            'follower_id' => $me,
            'following_id' => $target,
        ]);

        return response()->json(['success'=>true,'message'=>'Followed']);
    }

    public function unfollow(Request $request, $id)
    {
        $me = $request->user()->id;

        UserFollow::where('follower_id', $me)
            ->where('following_id', $id)
            ->delete();

        return response()->json(['success'=>true,'message'=>'Unfollowed']);
    }

    public function myFollowers(Request $request)
    {
        $me = $request->user()->id;

        $followers = UserFollow::where('following_id', $me)
            ->with('follower:id,name') // requires relation in UserFollow if you add it; else remove this line
            ->latest()
            ->paginate(20);

        return response()->json(['success'=>true,'data'=>$followers]);
    }

    public function myFollowing(Request $request)
    {
        $me = $request->user()->id;

        $following = UserFollow::where('follower_id', $me)
            ->with('following:id,name') // requires relation in UserFollow if you add it; else remove this line
            ->latest()
            ->paginate(20);

        return response()->json(['success'=>true,'data'=>$following]);
    }
}