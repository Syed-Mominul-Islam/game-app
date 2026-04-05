<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\MessageAttachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MessageController extends Controller
{
    public function index(Request $request, $id)
    {
        $me = $request->user()->id;

        $conversation = Conversation::findOrFail($id);
        $isMember = $conversation->users()->where('user_id', $me)->exists();
        if (!$isMember) return response()->json(['success'=>false,'message'=>'Forbidden'], 403);

        $messages = Message::query()
            ->where('conversation_id', $conversation->id)
            ->with(['attachments','replyTo:id,message,type'])
            ->latest('id')
            ->paginate(30);

        return response()->json(['success'=>true,'data'=>$messages]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'conversation_id' => ['required','integer','exists:conversations,id'],
            'type'            => ['nullable','in:text,image,audio,video,file'],
            'message'         => ['nullable','string','max:5000'],
            'reply_to_id'     => ['nullable','integer','exists:messages,id'],
            'attachments'     => ['nullable','array','max:10'],
            'attachments.*.kind' => ['required_with:attachments','in:image,audio,video,file'],
            'attachments.*.path' => ['required_with:attachments','string','max:255'],
            'attachments.*.mime_type' => ['nullable','string','max:150'],
            'attachments.*.size' => ['nullable','integer','min:0'],
        ]);

        $me = (int)$request->user()->id;
        $conversation = Conversation::findOrFail($data['conversation_id']);

        $isMember = $conversation->users()->where('user_id', $me)->exists();
        if (!$isMember) return response()->json(['success'=>false,'message'=>'Forbidden'], 403);

        $hasText = !empty($data['message']);
        $hasFiles = !empty($data['attachments']) && count($data['attachments']) > 0;
        if (!$hasText && !$hasFiles) {
            return response()->json(['success'=>false,'message'=>'Message or attachments required'], 422);
        }

        // Validate reply_to_id belongs to same conversation
        if (!empty($data['reply_to_id'])) {
            $reply = Message::findOrFail($data['reply_to_id']);
            if ((int)$reply->conversation_id !== (int)$conversation->id) {
                return response()->json(['success'=>false,'message'=>'Invalid reply_to_id'], 422);
            }
        }

        return DB::transaction(function () use ($data, $conversation, $me) {
            $type = $data['type'] ?? 'text';
            if ($type === 'text' && !empty($data['attachments'])) {
                $type = $data['attachments'][0]['kind'];
            }

            $msg = Message::create([
                'conversation_id' => $conversation->id,
                'sender_id'       => $me,
                'type'            => $type,
                'message'         => $data['message'] ?? null,
                'reply_to_id'     => $data['reply_to_id'] ?? null,
            ]);

            foreach ($data['attachments'] ?? [] as $att) {
                MessageAttachment::create([
                    'message_id' => $msg->id,
                    'kind'       => $att['kind'],
                    'path'       => $att['path'],
                    'mime_type'  => $att['mime_type'] ?? null,
                    'size'       => $att['size'] ?? 0,
                ]);
            }

            $conversation->update(['last_message_at' => now()]);

            $msg->load('attachments');

            return response()->json([
                'success' => true,
                'message' => 'Message sent',
                'data' => $msg,
            ], 201);
        });
    }

    public function markRead(Request $request, $id)
    {
        $me = $request->user()->id;

        $conversation = Conversation::findOrFail($id);
        $isMember = $conversation->users()->where('user_id', $me)->exists();
        if (!$isMember) return response()->json(['success'=>false,'message'=>'Forbidden'], 403);

        Message::where('conversation_id', $conversation->id)
            ->whereNull('read_at')
            ->where('sender_id', '!=', $me)
            ->update(['read_at' => now()]);

        return response()->json(['success'=>true,'message'=>'Marked as read']);
    }
}

