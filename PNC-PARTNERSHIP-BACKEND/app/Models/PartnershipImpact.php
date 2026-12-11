<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PartnershipImpact extends Model
{
    protected $fillable = [
        'partner_id',
        'internship_count',
        'recruitment_count',
        'scholarship_count',
        'donation_value',
        'sponsorship_value',
        'volunteer_hours',
        'software_license_value',
        'in_kind_support',
        'total_value',
    ];

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class);
    }
}
