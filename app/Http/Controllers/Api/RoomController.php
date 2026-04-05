<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Auth;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int)($request->get('per_page', 20));
        $perPage = max(1, min($perPage, 100));

        $query = Room::query()
            ->withCount('members')
            ->with('host:id,name')
            ->where('status', 'live');

        // optional filter: /api/rooms?type=audio OR video
        if ($request->filled('type')) {
            $type = $request->get('type');
            if (!in_array($type, ['audio', 'video'], true)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid type. Allowed: audio, video'
                ], 422);
            }
            $query->where('type', $type);
        }

        $rooms = $query->latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Rooms fetched',
            'data' => $rooms
        ], 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'room_name'  => ['nullable', 'string', 'max:100'],
            'room_topic' => ['nullable', 'string', 'max:200'],
            'type'       => ['nullable', 'in:audio,video'], // ✅ new
        ]);

        return DB::transaction(function () use ($request, $data) {
            $room = Room::create([
                'host_id'    => $request->user()->id,
                'room_name'  => $data['room_name'] ?? null,
                'room_topic' => $data['room_topic'] ?? null,
                'type'       => $data['type'] ?? 'audio',   // ✅ new
                'status'     => 'live',
            ]);

            // host joins automatically
            RoomMember::firstOrCreate(
                ['room_id' => $room->id, 'user_id' => $request->user()->id],
                ['is_muted' => false, 'joined_at' => now()]
            );

            $room->load(['host:id,name'])->loadCount('members');

            return response()->json([
                'success' => true,
                'message' => 'Room created',
                'data'    => $room,
            ], 201);
        });
    }

    public function show($id)
    {
        $room = Room::with(['host:id,name', 'members.user:id,name'])
            ->withCount('members')
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Room fetched',
            'data' => $room
        ], 200);
    }

    public function join(Request $request, $id)
    {
        $room = Room::findOrFail($id);

        $data = $request->validate([
            'password' => ['nullable', 'string'],
        ]);

        if ($room->status !== 'live') {
            throw ValidationException::withMessages([
                'room' => 'Room is not live',
            ]);
        }

        // check private room password
        if ($room->visibility === 'private') {
            if (empty($room->password)) {
                throw ValidationException::withMessages([
                    'room' => 'This private room has no valid password set',
                ]);
            }

            if (empty($data['password']) || !Hash::check($data['password'], $room->password)) {
                throw ValidationException::withMessages([
                    'password' => 'Invalid room password',
                ]);
            }
        }

        RoomMember::firstOrCreate(
            ['room_id' => $room->id, 'user_id' => $request->user()->id],
            ['is_muted' => false, 'joined_at' => now()]
        );

        return response()->json([
            'success' => true,
            'message' => 'Joined room',
        ], 200);
    }

    public function leave(Request $request, $id)
    {
        $room = Room::findOrFail($id);

        // host cannot leave unless closing room
        if ((int)$room->host_id === (int)$request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Host cannot leave. Close the room instead.'
            ], 403);
        }

        $deleted = RoomMember::where('room_id', $room->id)
            ->where('user_id', $request->user()->id)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => $deleted ? 'Left room' : 'Not in room'
        ], 200);
    }

    public function close(Request $request, $id)
    {
        $room = Room::findOrFail($id);

        if ((int)$room->host_id !== (int)$request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Only host can close room'
            ], 403);
        }

        return DB::transaction(function () use ($room) {
            $room->update(['status' => 'closed']);
            RoomMember::where('room_id', $room->id)->delete();

            return response()->json([
                'success' => true,
                'message' => 'Room closed'
            ], 200);
        });
    }

    public function kick(Request $request, $id, $userId)
    {
        $room = Room::findOrFail($id);

        if ((int)$room->host_id !== (int)$request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Only host can kick'
            ], 403);
        }

        if ((int)$userId === (int)$room->host_id) {
            return response()->json([
                'success' => false,
                'message' => 'Host cannot be kicked'
            ], 403);
        }

        $deleted = RoomMember::where('room_id', $room->id)
            ->where('user_id', $userId)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => $deleted ? 'User kicked' : 'User not found in room'
        ], 200);
    }

    public function mute(Request $request, $id, $userId)
    {
        $data = $request->validate([
            'mute' => ['nullable', 'boolean'], // default true
        ]);

        $room = Room::findOrFail($id);

        if ((int)$room->host_id !== (int)$request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Only host can mute'
            ], 403);
        }

        if ((int)$userId === (int)$room->host_id) {
            return response()->json([
                'success' => false,
                'message' => 'Host cannot be muted'
            ], 403);
        }

        $member = RoomMember::where('room_id', $room->id)
            ->where('user_id', $userId)
            ->firstOrFail();

        $member->update([
            'is_muted' => $data['mute'] ?? true
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Mute updated',
            'data' => $member
        ], 200);
    }
    
    
    public function setPassword(Request $request, Room $room)
    {

       
        if ($room->host_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $data = $request->validate([
            'password' => ['required', 'string', 'min:4', 'max:50'],
        ]);

        $room->update([
            'visibility' => 'private',
            'password'   => Hash::make($data['password']),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Room locked successfully',
        ]);
    }


    public function resetPassword(Request $request, Room $room)
    {
        if ($room->host_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        if ($room->visibility !== 'private') {
            return response()->json([
                'success' => false,
                'message' => 'This room is not private',
            ], 422);
        }

        $data = $request->validate([
            'password' => ['required', 'string', 'min:4', 'max:50'],
        ]);

        $room->update([
            'password' => Hash::make($data['password']),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Room password reset successfully',
        ]);
    }


    public function removePassword(Request $request, Room $room)
    {
        if ($room->host_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $room->update([
            'visibility' => 'public',
            'password'   => null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Room is now public',
        ]);
    }

}
