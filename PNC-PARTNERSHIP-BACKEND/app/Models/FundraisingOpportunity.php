<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FundraisingOpportunity extends Model
{
    protected $fillable = [
        'funder_id',
        'opportunity_name',
        'requested_amount',
        'probability',
        'deadline',
        'stage',
        'assigned_user_id',
        'description',
    ];

    public function funder(): BelongsTo
    {
        return $this->belongsTo(Funder::class);
    }

    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }
}
