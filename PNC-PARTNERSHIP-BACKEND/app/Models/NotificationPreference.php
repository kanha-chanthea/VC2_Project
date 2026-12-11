<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationPreference extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'enabled',
    ];

    protected function casts(): array
    {
        return [
            'enabled' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if a user has enabled notifications for a given type.
     * Defaults to enabled if no preference record exists.
     */
    public static function isEnabledForUser(int $userId, string $type): bool
    {
        $preference = self::where('user_id', $userId)
            ->where('type', $type)
            ->first();

        // If no explicit preference, default to enabled
        if (! $preference) {
            return true;
        }

        return $preference->enabled;
    }

    /**
     * Get all enabled user IDs for a given notification type.
     */
    public static function enabledUserIds(string $type): array
    {
        return self::where('type', $type)
            ->where('enabled', true)
            ->pluck('user_id')
            ->toArray();
    }

    /**
     * Get all disabled user IDs for a given notification type.
     */
    public static function disabledUserIds(string $type): array
    {
        return self::where('type', $type)
            ->where('enabled', false)
            ->pluck('user_id')
            ->toArray();
    }

    /**
     * Toggle the enabled state for a user and type.
     */
    public static function toggle(int $userId, string $type): self
    {
        $preference = self::where('user_id', $userId)
            ->where('type', $type)
            ->first();

        if (! $preference) {
            $preference = self::create([
                'user_id' => $userId,
                'type' => $type,
                'enabled' => false,
            ]);
        } else {
            $preference->enabled = ! $preference->enabled;
            $preference->save();
        }

        return $preference;
    }
}
