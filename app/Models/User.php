<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'avatar',
        'status',
        'last_login_at',
        'last_login_ip',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'user_role');
    }

    public function employee(): HasOne
    {
        return $this->hasOne(Employee::class);
    }

    public function guest(): HasOne
    {
        return $this->hasOne(Guest::class);
    }

    public function systemNotifications(): HasMany
    {
        return $this->hasMany(SystemNotification::class);
    }

    public function hasRole(string $slug): bool
    {
        return $this->roles->contains('slug', $slug);
    }

    public function hasAnyRole(array $slugs): bool
    {
        return $this->roles->whereIn('slug', $slugs)->isNotEmpty();
    }

    public function hasPermission(string $permissionSlug): bool
    {
        if ($this->hasRole('super_admin')) {
            return true;
        }

        return $this->roles()
            ->whereHas('permissions', fn ($q) => $q->where('slug', $permissionSlug))
            ->exists();
    }

    public function primaryRoleName(): string
    {
        return $this->roles->first()?->name ?? 'User';
    }

    public function dashboardRoute(): string
    {
        if ($this->hasAnyRole(['super_admin', 'admin', 'management'])) {
            return route('dashboard.management');
        }
        if ($this->hasAnyRole(['hr_manager', 'hr_officer'])) {
            return route('hr.index');
        }
        if ($this->hasRole('finance_officer')) {
            return route('finance.index');
        }
        if ($this->hasAnyRole(['accommodation_manager', 'receptionist'])) {
            return route('accommodation.index');
        }
        if ($this->hasAnyRole(['training_manager', 'trainer'])) {
            return route('training.index');
        }
        if ($this->hasRole('event_manager')) {
            return route('events.index');
        }
        if ($this->hasRole('asset_manager')) {
            return route('assets.index');
        }
        if ($this->hasRole('cleaner')) {
            return route('cleaning.index');
        }
        if ($this->hasRole('employee')) {
            return route('employee-portal.index');
        }
        if ($this->hasRole('guest')) {
            return route('guest-portal.index');
        }

        return route('dashboard.management');
    }
}
