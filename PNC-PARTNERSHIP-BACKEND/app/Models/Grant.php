<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Grant extends Model
{
    protected $fillable = [
        'funder_id',
        'project_name',
        'grant_amount',
        'approved_amount',
        'start_date',
        'end_date',
        'reporting_frequency',
        'responsible_user_id',
        'status',
    ];

    public function funder(): BelongsTo
    {
        return $this->belongsTo(Funder::class);
    }

    public function responsibleUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsible_user_id');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }
}
