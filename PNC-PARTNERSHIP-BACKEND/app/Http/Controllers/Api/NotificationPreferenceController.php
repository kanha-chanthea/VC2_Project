<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\NotificationPreference;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationPreferenceController extends Controller
{
    /**
     * Get all notification preferences for the authenticated user.
     */
    public function index(): JsonResponse
    {
        $preferences = NotificationPreference::where('user_id', Auth::id())
            ->get()
            ->keyBy('type');

        // Return all types with their enabled status
        $result = [];
        foreach (Notification::$types as $type) {
            $result[] = [
                'type' => $type,
                'enabled' => $preferences->get($type)?->enabled ?? true,
            ];
        }

        return $this->respondOk($result, 'Notification preferences retrieved successfully.');
    }

    /**
     * Toggle a specific notification type preference for the authenticated user.
     */
    public function toggle(Request $request, string $type): JsonResponse
    {
        if (! in_array($type, Notification::$types, true)) {
            return $this->respondBadRequest("Invalid notification type: {$type}");
        }

        $preference = NotificationPreference::toggle(Auth::id(), $type);

        return $this->respondOk(
            [
                'type' => $preference->type,
                'enabled' => $preference->enabled,
            ],
            $preference->enabled
                ? "{$type} notifications enabled."
                : "{$type} notifications disabled."
        );
    }

    /**
     * Update multiple preferences at once.
     */
    public function updateAll(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'preferences' => ['required', 'array'],
            'preferences.*.type' => ['required', 'string', 'in:' . implode(',', Notification::$types)],
            'preferences.*.enabled' => ['required', 'boolean'],
        ]);

        foreach ($validated['preferences'] as $pref) {
            NotificationPreference::updateOrCreate(
                [
                    'user_id' => Auth::id(),
                    'type' => $pref['type'],
                ],
                [
                    'enabled' => $pref['enabled'],
                ]
            );
        }

        return $this->respondSuccess('Notification preferences updated successfully.');
    }
}
