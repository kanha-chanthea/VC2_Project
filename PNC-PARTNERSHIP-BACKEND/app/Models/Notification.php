<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Notification extends Model
{
    // ─── Notification types (aligned with frontend) ────────────────────

    const TYPE_PARTNER_REGISTERED  = 'partner_registered';
    const TYPE_AGREEMENT_EXPIRING  = 'agreement_expiring';
    const TYPE_AGREEMENT_EXPIRED   = 'agreement_expired';
    const TYPE_AGREEMENT_EXPIRY    = 'agreement_expiry';
    const TYPE_REPORTING_DEADLINE  = 'reporting_deadline';
    const TYPE_GRANT_DEADLINE      = 'grant_deadline';
    const TYPE_SCHEDULED_MEETING   = 'scheduled_meeting';
    const TYPE_FOLLOW_UP           = 'follow_up';

    public static array $types = [
        self::TYPE_PARTNER_REGISTERED,
        self::TYPE_AGREEMENT_EXPIRING,
        self::TYPE_AGREEMENT_EXPIRED,
        self::TYPE_AGREEMENT_EXPIRY,
        self::TYPE_REPORTING_DEADLINE,
        self::TYPE_GRANT_DEADLINE,
        self::TYPE_SCHEDULED_MEETING,
        self::TYPE_FOLLOW_UP,
    ];

    protected $fillable = [
        'user_id',
        'type',
        'title',
        'message',
        'is_read',
        'read_at',
        'reference_type',
        'reference_id',
    ];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
            'read_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reference(): MorphTo
    {
        return $this->morphTo();
    }

    // ─── Scopes ─────────────────────────────────────────────────────────────

    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    // ─── Helpers ────────────────────────────────────────────────────────────

    /**
     * Create a notification for a single user.
     */
    public static function createForUser(
        int $userId,
        string $type,
        string $title,
        string $message,
        ?Model $reference = null,
    ): self {
        $data = [
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
        ];

        if ($reference) {
            $data['reference_type'] = $reference->getMorphClass();
            $data['reference_id'] = $reference->getKey();
        }

        return self::create($data);
    }

    /**
     * Create notifications for multiple users at once.
     */
    public static function createForUsers(
        array $userIds,
        string $type,
        string $title,
        string $message,
        ?Model $reference = null,
    ): void {
        $data = [
            'type' => $type,
            'title' => $title,
            'message' => $message,
        ];

        if ($reference) {
            $data['reference_type'] = $reference->getMorphClass();
            $data['reference_id'] = $reference->getKey();
        }

        $notifications = [];
        $now = now();

        foreach (array_unique($userIds) as $userId) {
            if (! $userId) {
                continue;
            }
            $notifications[] = array_merge($data, [
                'user_id' => $userId,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        if (! empty($notifications)) {
            self::insert($notifications);
        }
    }

    /**
     * Mark this notification as read.
     */
    public function markAsRead(): void
    {
        $this->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
    }
}
