<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AgreementRenewal extends Model
{
    protected $fillable = [
        'agreement_id',
        'previous_start_date',
        'previous_end_date',
        'new_start_date',
        'new_end_date',
        'notes',
        'renewed_by',
        'is_deleted',
    ];

    protected function casts(): array
    {
        return [
            'previous_start_date' => 'date',
            'previous_end_date' => 'date',
            'new_start_date' => 'date',
            'new_end_date' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::addGlobalScope('not_deleted', function ($query) {
            $query->where('is_deleted', false);
        });
    }

    public function agreement(): BelongsTo
    {
        return $this->belongsTo(Agreement::class);
    }

    public function renewedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'renewed_by');
    }
}
