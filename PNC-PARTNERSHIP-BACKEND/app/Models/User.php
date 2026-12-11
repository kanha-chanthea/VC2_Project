<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, HasRoles, Notifiable;

    protected $hidden = [
        'password',
        'remember_token',
        'roles',
        'permissions',
    ];

    protected $appends = [
        'avatar_url',
    ];

    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'phone',
        'address',
        'avatar',
        'is_active',
        'is_deleted',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function avatarUrl(): Attribute
    {
        return Attribute::get(fn () => $this->avatar
            ? Storage::disk('public')->url($this->avatar)
            : null);
    }

    protected static function booted(): void
    {
        static::addGlobalScope('not_deleted', function ($query) {
            $query->where('is_deleted', false);
        });
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function partners(): HasMany
    {
        return $this->hasMany(Partner::class);
    }

    public function agreements(): HasMany
    {
        return $this->hasMany(Agreement::class, 'responsible_user_id');
    }

    public function prospects(): HasMany
    {
        return $this->hasMany(Prospect::class, 'assigned_user_id');
    }

    public function fundraisingOpportunities(): HasMany
    {
        return $this->hasMany(FundraisingOpportunity::class, 'assigned_user_id');
    }

    public function grants(): HasMany
    {
        return $this->hasMany(Grant::class, 'responsible_user_id');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class, 'responsible_user_id');
    }

    public function createdActivities(): HasMany
    {
        return $this->hasMany(Activity::class, 'created_by');
    }

    public function uploadedAttachments(): HasMany
    {
        return $this->hasMany(Attachment::class, 'uploaded_by');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function profileImages(): HasMany
    {
        return $this->hasMany(ProfileImage::class);
    }

    public function primaryProfileImage(): HasOne
    {
        return $this->hasOne(ProfileImage::class)->where('is_primary', true)->latestOfMany();
    }
}
