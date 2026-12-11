<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AgreementCategory extends Model
{
    protected $fillable = [
        'category_name',
        'description',
        'color',
        'is_deleted',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope('not_deleted', function ($query) {
            $query->where('is_deleted', false);
        });
    }

    public function agreements(): HasMany
    {
        return $this->hasMany(Agreement::class, 'category_id');
    }
}
