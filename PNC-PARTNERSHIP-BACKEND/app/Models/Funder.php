<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Funder extends Model
{
    protected $fillable = [
        'funder_name',
        'country',
        'organization_type',
        'website',
        'email',
        'phone',
        'status',
    ];

    public function fundraisingOpportunities(): HasMany
    {
        return $this->hasMany(FundraisingOpportunity::class);
    }

    public function grants(): HasMany
    {
        return $this->hasMany(Grant::class);
    }
}
