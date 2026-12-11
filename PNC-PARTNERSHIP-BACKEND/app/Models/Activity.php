<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Activity extends Model
{
    /**
     * The allowed activity type values.
     */
    const ALLOWED_TYPES = [
        'Internship',
        'Company Visit',
        'Career Talk',
        'Career Fair',
        'External Workshop',
        'Bootcamp',
        'Mock Interview',
        'Technical Training',
        'Mentorship Session',
        'Recruitment Event',
        'Networking Event',
        'Scholarship Award',
        'Student Competition/Hackathon',
        'Industry Project',
        'CSR Activity',
        'Graduation Event',
        'Proposal Development',
        'Volunteer Activity',
        'Alumni Sharing Session',
        'Donor Visit',
        'Job Placement Support',
        'Meeting',
        'Workshop',
    ];
    protected function casts(): array
    {
        return [
            'activity_type' => 'array',
        ];
    }

    protected $fillable = [
        'partner_id',
        'activity_type',
        'start_time',
        'end_time',
        'location',
        'description',
        'created_by',
        'is_deleted',
    ];

    protected $casts = [
        'activity_type' => 'array',
        'start_time'    => 'datetime',
        'end_time'      => 'datetime',
    ];
    protected static function booted(): void
    {
        static::addGlobalScope('not_deleted', function ($query) {
            $query->where('is_deleted', false);
        });
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(ActivityNote::class);
    }

    public function attachments(): MorphMany
    {
        return $this->morphMany(Attachment::class, 'module');
    }
}
