<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\Storage;

class Partner extends Model
{
    protected $fillable = [
        'user_id',
        'partner_name',
        'industry',
        'partnership_type',
        'organization_type',
        'description',
        'contact_person',
        'website',
        'email',
        'phone',
        'address',
        'logo',
        'status',
        'start_at',
        'end_at',
        'is_deleted',
    ];

    protected function casts(): array
    {
        return [
            'start_at' => 'datetime',
            'end_at' => 'datetime',
            'archived_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::addGlobalScope('not_deleted', function ($query) {
            $query->where('is_deleted', false);
        });


    }

    // ─── Basic status scopes ───────────────────────────────────────────────

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNull('archived_at');
    }

    public function scopeArchived(Builder $query): Builder
    {
        return $query->whereNotNull('archived_at');
    }

    // ─── Filter scopes ─────────────────────────────────────────────────────

    public function scopePartnerName(Builder $query, string $name): Builder
    {
        return $query->where('partner_name', 'like', "%{$name}%");
    }

    public function scopeContactPerson(Builder $query, string $name): Builder
    {
        return $query->whereHas('contacts', function (Builder $q) use ($name) {
            $q->where('full_name', 'like', "%{$name}%");
        });
    }

    public function scopeIndustry(Builder $query, string $industry): Builder
    {
        return $query->where('industry', $industry);
    }

    public function scopePartnershipType(Builder $query, string $type): Builder
    {
        return $query->where('partnership_type', $type);
    }

    public function scopeDateRange(Builder $query, ?string $startDate, ?string $endDate): Builder
    {
        if ($startDate) {
            $query->where('start_at', '>=', $startDate);
        }
        if ($endDate) {
            $query->where('end_at', '<=', $endDate);
        }
        return $query;
    }

    // ─── Advanced search ────────────────────────────────────────────────────

    public function scopeAdvancedSearch(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['partner_name'] ?? null, fn ($q, $v) => $q->partnerName($v))
            ->when($filters['contact_person'] ?? null, fn ($q, $v) => $q->contactPerson($v))
            ->when($filters['industry'] ?? null, fn ($q, $v) => $q->industry($v))
            ->when($filters['partnership_type'] ?? null, fn ($q, $v) => $q->partnershipType($v))
            ->when(
                ($filters['start_date'] ?? null) || ($filters['end_date'] ?? null),
                fn ($q) => $q->dateRange($filters['start_date'] ?? null, $filters['end_date'] ?? null)
            )
            ->when($filters['search'] ?? null, function ($q) use ($filters) {
                $term = $filters['search'];
                $q->where(function ($sub) use ($term) {
                    $sub->where('partner_name', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%")
                        ->orWhere('industry', 'like', "%{$term}%");
                });
            });
    }

    public function logoUrl(): Attribute
    {
        return Attribute::get(fn () => $this->logo
            ? Storage::disk('public')->url($this->logo)
            : null);
    }

    public function archive(): void
    {
        $this->archived_at = now();
        $this->save();
    }

    public function restore(): void
    {
        $this->archived_at = null;
        $this->save();
    }

    public function isArchived(): bool
    {
        return ! is_null($this->archived_at);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(PartnerContact::class);
    }

    public function agreements(): HasMany
    {
        return $this->hasMany(Agreement::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }

    public function impacts(): HasMany
    {
        return $this->hasMany(PartnershipImpact::class);
    }

    public function attachments(): MorphMany
    {
        return $this->morphMany(Attachment::class, 'module');
    }
}
