<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    //index, markAsRead
    public function index()
    {
        $notifications = Notification::where(
            'user_id',
            auth()->id()
        )
            ->latest()
            ->get();

        return response()->json([
            'notifications' => $notifications
        ]);
    }


    public function markAsRead(Notification $notification)
    {
        if ($notification->user_id != Auth::id()) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $notification->update([
            'is_read' => true
        ]);
        return response()->json([
            'message' => 'Notification marked as read'
        ]);
    }
}
