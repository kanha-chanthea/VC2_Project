<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PartnerContact extends Model
{
    protected $fillable = [
        'partner_id',
        'full_name',
        'position',
        'email',
        'phone',
        'is_primary',
        'status',
        'is_deleted',
    ];

    const STATUS_ACTIVE = 'active';
    const STATUS_DEACTIVE = 'deactive';

    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
        ];
    }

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

    protected function phone(): Attribute
    {
        return Attribute::make(
            get: function ($value) {
                if (is_null($value) || $value === '') {
                    return [''];
                }
                $decoded = json_decode($value, true);
                if (is_array($decoded)) {
                    return $decoded;
                }
                return [$value];
            },
            set: fn ($value) => json_encode(array_values(array_filter((array) $value))),
        );
    }
}
