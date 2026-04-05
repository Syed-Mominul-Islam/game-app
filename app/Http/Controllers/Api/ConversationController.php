<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\ConversationUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConversationController extends Controller
{
    public function index(Request $request)
    {
        $me = $request->user()->id;

        $conversations = Conversation::query()
            ->whereHas('users', fn($q) => $q->where('user_id', $me))
            ->with([
                'latestMessage.attachments',
                'users.user:id,name'
            ])
            ->orderByDesc('last_message_at')
            ->paginate(20);

        return response()->json(['success' => true, 'data' => $conversations]);
    }

    // Create or get direct conversation with another user
    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
        ]);

        $me = (int)$request->user()->id;
        $other = (int)$data['user_id'];

        if ($me === $other) {
            return response()->json(['success'=>false,'message'=>'Cannot chat with yourself'], 422);
        }

        return DB::transaction(function () use ($me, $other) {
            $conversation = Conversation::query()
                ->whereHas('users', fn($q) => $q->where('user_id', $me))
                ->whereHas('users', fn($q) => $q->where('user_id', $other))
                ->first();

            if (!$conversation) {
                $conversation = Conversation::create();

                ConversationUser::insert([
                    ['conversation_id' => $conversation->id, 'user_id' => $me, 'created_at'=>now(), 'updated_at'=>now()],
                    ['conversation_id' => $conversation->id, 'user_id' => $other, 'created_at'=>now(), 'updated_at'=>now()],
                ]);
            }

            return response()->json(['success'=>true,'data'=>$conversation], 201);
        });
    }

    public function show(Request $request, $id)
    {
        $me = $request->user()->id;

        $conversation = Conversation::with(['users.user:id,name'])->findOrFail($id);

        $isMember = $conversation->users()->where('user_id', $me)->exists();
        if (!$isMember) {
            return response()->json(['success'=>false,'message'=>'Forbidden'], 403);
        }

        return response()->json(['success'=>true,'data'=>$conversation]);
    }
}
