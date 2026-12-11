<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Notification::forUser(Auth::id());

        // Filter by notification type
        if ($request->filled('type')) {
            $type = $request->input('type');

            if (in_array($type, Notification::$types, true)) {
                $query->ofType($type);
            }
        }

        // Filter by read/unread
        if ($request->has('is_read')) {
            $isRead = filter_var($request->input('is_read'), FILTER_VALIDATE_BOOLEAN);
            $isRead ? $query->where('is_read', true) : $query->unread();
        }

        // Date range filter
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->input('from_date'));
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->input('to_date'));
        }

        $notifications = $query->latest()->paginate($request->input('per_page', 20));

        return $this->respondWithPagination($notifications, 'Notifications retrieved successfully.');
    }

    public function unreadCount(): JsonResponse
    {
        $count = Notification::forUser(Auth::id())
            ->unread()
            ->count();

        return $this->respondOk(['count' => $count], 'Unread count retrieved successfully.');
    }

    public function markAsRead(Notification $notification): JsonResponse
    {
        if ($notification->user_id !== Auth::id()) {
            return $this->respondForbidden('You cannot mark this notification as read.');
        }

        $notification->markAsRead();

        return $this->respondSuccess('Notification marked as read.');
    }

    public function markAllAsRead(): JsonResponse
    {
        $count = Notification::forUser(Auth::id())
            ->unread()
            ->count();

        Notification::forUser(Auth::id())
            ->unread()
            ->update(['is_read' => true, 'read_at' => now()]);

        return $this->respondOk(
            ['marked_count' => $count],
            'All notifications marked as read.'
        );
    }

    /**
     * Delete a specific notification.
     */
    public function destroy(Notification $notification): JsonResponse
    {
        if ($notification->user_id !== Auth::id()) {
            return $this->respondForbidden('You cannot delete this notification.');
        }

        $notification->delete();

        return $this->respondSuccess('Notification deleted successfully.');
    }

    /**
     * Get counts grouped by notification type.
     */
    public function typeCounts(): JsonResponse
    {
        $counts = Notification::forUser(Auth::id())
            ->unread()
            ->selectRaw('type, COUNT(*) as count')
            ->whereNotNull('type')
            ->groupBy('type')
            ->pluck('count', 'type');

        return $this->respondOk($counts, 'Notification counts by type retrieved successfully.');
    }
}
