<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    /**
     * Display a listing of rooms with filters
     */
    public function index(Request $request)
    {
        $query = Room::with('host');

        // Filter by type (audio | video)
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by status (live | closed | banned)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Optional search by room name
        if ($request->filled('search')) {
            $query->where('room_name', 'like', '%' . $request->search . '%');
        }

        $rooms = $query
            ->latest()
            ->paginate(15)
            ->appends($request->query());

        return view('rooms.index', compact('rooms'));
    }

    /**
     * Close a room (status = closed)
     */
    public function close($id)
    {
        $room = Room::findOrFail($id);

        $room->update([
            'status' => 'closed'
        ]);

        return redirect()->back()->with('success', 'Room closed successfully.');
    }

    /**
     * Ban a room (status = banned)
     */
    public function ban($id)
    {
        $room = Room::findOrFail($id);

        $room->update([
            'status' => 'banned'
        ]);

        return redirect()->back()->with('success', 'Room banned successfully.');
    }

    /**
     * Remove the specified room from storage
     */
    public function destroy($id)
    {
        $room = Room::findOrFail($id);

        $room->delete();

        return redirect()->back()->with('success', 'Room deleted successfully.');
    }
}
