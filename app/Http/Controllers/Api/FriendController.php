<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FriendRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FriendController extends Controller
{
    public function sendRequest(Request $request, $id)
    {
        $me = $request->user()->id;
        $other = (int)$id;

        if ($me === $other) {
            return response()->json(['success'=>false,'message'=>'Cannot friend yourself'], 422);
        }

        // if reverse pending exists, auto accept (optional)
        $reverse = FriendRequest::where('requester_id', $other)
            ->where('addressee_id', $me)
            ->where('status', 'pending')
            ->first();

        if ($reverse) {
            $reverse->update(['status' => 'accepted']);
            return response()->json(['success'=>true,'message'=>'Friend request accepted (auto match)']);
        }

        FriendRequest::updateOrCreate(
            ['requester_id' => $me, 'addressee_id' => $other],
            ['status' => 'pending']
        );

        return response()->json(['success'=>true,'message'=>'Friend request sent']);
    }

    public function incomingRequests(Request $request)
    {
        $me = $request->user()->id;

        $requests = FriendRequest::where('addressee_id', $me)
            ->where('status', 'pending')
            ->with('requester:id,name') // add relation if you want
            ->latest()->get();

        return response()->json(['success'=>true,'data'=>$requests]);
    }

    public function accept(Request $request, $id)
    {
        $me = $request->user()->id;

        $fr = FriendRequest::findOrFail($id);

        if ((int)$fr->addressee_id !== (int)$me) {
            return response()->json(['success'=>false,'message'=>'Forbidden'], 403);
        }

        $fr->update(['status' => 'accepted']);

        return response()->json(['success'=>true,'message'=>'Friend request accepted']);
    }

    public function reject(Request $request, $id)
    {
        $me = $request->user()->id;

        $fr = FriendRequest::findOrFail($id);

        if ((int)$fr->addressee_id !== (int)$me) {
            return response()->json(['success'=>false,'message'=>'Forbidden'], 403);
        }

        $fr->update(['status' => 'rejected']);

        return response()->json(['success'=>true,'message'=>'Friend request rejected']);
    }

    // Friends list = accepted requests in either direction
    public function myFriends(Request $request)
    {
        $me = $request->user()->id;

        $friends = FriendRequest::query()
            ->where('status', 'accepted')
            ->where(function ($q) use ($me) {
                $q->where('requester_id', $me)->orWhere('addressee_id', $me);
            })
            ->latest()->get();

        return response()->json(['success'=>true,'data'=>$friends]);
    }

    public function unfriend(Request $request, $id)
    {
        $me = $request->user()->id;
        $other = (int)$id;

        // delete accepted relationship either direction
        FriendRequest::where('status', 'accepted')
            ->where(function ($q) use ($me, $other) {
                $q->where('requester_id', $me)->where('addressee_id', $other);
            })
            ->orWhere(function ($q) use ($me, $other) {
                $q->where('requester_id', $other)->where('addressee_id', $me);
            })
            ->delete();

        return response()->json(['success'=>true,'message'=>'Unfriended']);
    }
}

