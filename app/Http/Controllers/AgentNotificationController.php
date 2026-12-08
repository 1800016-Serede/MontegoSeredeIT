<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Agent;
use App\Models\Notification;

class AgentNotificationController extends Controller
{
    /**
     * Get the current authenticated agent
     */
    protected function getCurrentAgent()
    {
        return Agent::where('user_id', Auth::id())->first();
    }

    /**
     * Display agent notifications page
     */
    public function index()
    {
        $agent = $this->getCurrentAgent();
        $notifications = Notification::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('agent-notifications', compact('agent', 'notifications'));
    }

    /**
     * Mark a notification as read
     */
    public function markAsRead(Request $request, $id)
    {
        $notification = Notification::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $notification->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }

    /**
     * Mark all notifications as read
     */
    public function markAllAsRead(Request $request)
    {
        Notification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json(['success' => true, 'message' => 'All notifications marked as read']);
    }

    /**
     * Delete a notification
     */
    public function destroy($id)
    {
        $notification = Notification::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $notification->delete();

        return response()->json(['success' => true]);
    }

    /**
     * Delete all notifications
     */
    public function destroyAll()
    {
        Notification::where('user_id', Auth::id())->delete();

        return response()->json(['success' => true, 'message' => 'All notifications deleted']);
    }

    /**
     * Get unread notifications count (for AJAX)
     */
    public function unreadCount()
    {
        $count = Notification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->count();

        return response()->json(['count' => $count]);
    }

    /**
     * Get notification icon class based on type
     */
    public static function getIconClass($type)
    {
        return match($type) {
            'booking' => 'isax-calendar-edit5',
            'booking_cancelled' => 'isax-calendar-remove5',
            'booking_reminder' => 'isax-info-circle5',
            'payment' => 'isax-wallet-add-15',
            'review' => 'isax-magic-star5',
            'message' => 'isax-message-square5',
            'maintenance' => 'isax-note-26',
            'warning' => 'isax-danger5',
            'success' => 'isax-tick-circle5',
            default => 'isax-notification-bing5',
        };
    }

    /**
     * Get notification badge color based on type
     */
    public static function getBadgeColor($type)
    {
        return match($type) {
            'booking' => 'bg-purple',
            'booking_cancelled' => 'bg-danger',
            'booking_reminder' => 'bg-primary',
            'payment' => 'bg-success',
            'review' => 'bg-warning',
            'message' => 'bg-info',
            'maintenance' => 'bg-pink',
            'warning' => 'bg-orange',
            'success' => 'bg-success',
            default => 'bg-secondary',
        };
    }
}
