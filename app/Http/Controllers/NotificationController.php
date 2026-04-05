<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class NotificationController extends Controller
{
    // Mark notification as read
    public function markAsRead($id, Request $request)
    {
        $user = $request->user();
        $notification = $user->unreadNotifications()->find($id);

        if ($notification) {
            $notification->markAsRead();
            return response()->json(['success' => true]);
        }

        return response()->json(['error' => 'Notification not found'], 404);
    }

    // Fetch all notifications
    public function fetchAll()
    {
        $notifications = Auth::user()->notifications()->latest()->take(50)->get();

        $formatted = $notifications->map(function ($notification) {
            return [
                'id' => $notification->id,
                'data' => $notification->data,
                'created_at_diff' => \Carbon\Carbon::parse($notification->created_at)->diffForHumans(),
                'read_at' => $notification->read_at,
            ];
        });

        return response()->json([
            'notifications' => $formatted,
        ]);
    }
}
