<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class Agreement extends Model
{
    const STATUS_DRAFT = 'Draft';
    const STATUS_ACTIVE = 'Active';
    const STATUS_INACTIVE = 'Inactive';
    const STATUS_EXPIRED = 'Expired';
    const STATUS_EXPIRING = 'Expiring';
    const STATUS_RENEWED = 'Renewed';
    const STATUS_TERMINATED = 'Terminated';

    public static array $statuses = [
        self::STATUS_DRAFT,
        self::STATUS_ACTIVE,
        self::STATUS_INACTIVE,
        self::STATUS_EXPIRED,
        self::STATUS_EXPIRING,
        self::STATUS_RENEWED,
        self::STATUS_TERMINATED,
    ];

    protected $fillable = [
        'partner_id',
        'category_id',
        'agreement_code',
        'title',
        'agreement_type',
        'start_date',
        'end_date',
        'duration',
        'description',
        'responsible_user_id',
        'created_by',
        'reporting_requirement',
        'status',
        'file_path',
        'termination_date',
        'termination_reason',
        'terminated_by',
        'parent_agreement_id',
        'is_deleted',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'termination_date' => 'date',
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

    public function category(): BelongsTo
    {
        return $this->belongsTo(AgreementCategory::class, 'category_id');
    }

    public function responsibleUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsible_user_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function terminatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'terminated_by');
    }

    public function parentAgreement(): BelongsTo
    {
        return $this->belongsTo(Agreement::class, 'parent_agreement_id');
    }

    public function renewals(): HasMany
    {
        return $this->hasMany(AgreementRenewal::class);
    }

    public function approvals(): HasMany
    {
        return $this->hasMany(AgreementApproval::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class, 'module_id')->where('module_type', 'agreement');
    }

    // ─── Existing scopes ────────────────────────────────────────────────────

    public function scopeStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    public function scopeType(Builder $query, string $type): Builder
    {
        return $query->where('agreement_type', $type);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function scopeExpired(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_EXPIRED);
    }

    public function scopeExpiringSoon(Builder $query, int $days = 30): Builder
    {
        return $query->where('status', self::STATUS_ACTIVE)
            ->whereNotNull('end_date')
            ->where('end_date', '>=', now())
            ->where('end_date', '<=', now()->addDays($days));
    }

    public function scopeSearch(Builder $query, string $term): Builder
    {
        return $query->where(function (Builder $q) use ($term) {
            $q->where('agreement_code', 'like', "%{$term}%")
                ->orWhere('title', 'like', "%{$term}%")
                ->orWhereHas('partner', function (Builder $pq) use ($term) {
                    $pq->where('partner_name', 'like', "%{$term}%");
                });
        });
    }

    // ─── New filter scopes ──────────────────────────────────────────────────

    public function scopeFilterByCategory(Builder $query, mixed $categoryId): Builder
    {
        if (is_array($categoryId)) {
            return $query->whereIn('category_id', $categoryId);
        }
        return $query->where('category_id', $categoryId);
    }

    public function scopeFilterByResponsibleOfficer(Builder $query, mixed $userId): Builder
    {
        if (is_array($userId)) {
            return $query->whereIn('responsible_user_id', $userId);
        }
        return $query->where('responsible_user_id', $userId);
    }

    public function scopeDateRange(Builder $query, ?string $startDate, ?string $endDate): Builder
    {
        if ($startDate) {
            $query->where('start_date', '>=', $startDate);
        }
        if ($endDate) {
            $query->where('end_date', '<=', $endDate);
        }
        return $query;
    }

    // ─── Advanced search — applies all filters at once ──────────────────────

    public function scopeAdvancedSearch(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['status'] ?? null, fn ($q, $v) => $q->status($v))
            ->when($filters['agreement_type'] ?? null, fn ($q, $v) => $q->type($v))
            ->when($filters['category_id'] ?? null, fn ($q, $v) => $q->filterByCategory($v))
            ->when($filters['responsible_user_id'] ?? null, fn ($q, $v) => $q->filterByResponsibleOfficer($v))
            ->when($filters['partner_id'] ?? null, fn ($q, $v) => $q->where('partner_id', $v))
            ->when(
                ($filters['start_date'] ?? null) || ($filters['end_date'] ?? null),
                fn ($q) => $q->dateRange($filters['start_date'] ?? null, $filters['end_date'] ?? null)
            )
            ->when($filters['search'] ?? null, fn ($q, $v) => $q->search($v));
    }
}
