<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Prospect extends Model
{
    protected $fillable = [
        'partner_name',
        'industry',
        'contact_person',
        'assigned_user_id',
        'stage',
        'next_action',
        'follow_up_date',
        'notes',
    ];

    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }
}
