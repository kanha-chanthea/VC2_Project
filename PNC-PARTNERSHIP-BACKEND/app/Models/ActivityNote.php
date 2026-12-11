<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityNote extends Model
{
    protected $fillable = [
        'activity_id',
        'user_id',
        'content',
        'edit_history',
        'is_deleted',
    ];

    protected function casts(): array
    {
        return [
            'edit_history' => 'array',
            'is_deleted' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::addGlobalScope('not_deleted', function ($query) {
            $query->where('is_deleted', false);
        });
    }

    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
