<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, HasRoles, Notifiable;

    protected $fillable = [
        'school_id',
        'branch_id',
        'name',
        'username',
        'phone',
        'password',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function inspections(): HasMany
    {
        return $this->hasMany(Inspection::class);
    }

    public function passwordResetOtps(): HasMany
    {
        return $this->hasMany(PasswordResetOtp::class);
    }

    public static function normalizePhone(?string $phone): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);

        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '66') && strlen($digits) === 11) {
            $digits = '0'.substr($digits, 2);
        }

        return $digits;
    }

    public function roleName(): ?string
    {
        return $this->getRoleNames()->first();
    }

    public function roleLabel(): string
    {
        return config('checkbefore.roles.'.$this->roleName(), '-');
    }

    public function homeRoute(): string
    {
        return match ($this->roleName()) {
            'super-admin' => 'admin.dashboard',
            'school-admin' => 'school.dashboard',
            'branch-admin' => 'branch.dashboard',
            'inspector' => 'inspector.forms',
            default => 'profile',
        };
    }

    public function canAccessSystem(): bool
    {
        if (! $this->is_active) {
            return false;
        }

        $role = $this->roleName();

        if ($role === 'school-admin' && ! $this->school_id) {
            return false;
        }

        if (in_array($role, ['branch-admin', 'inspector'], true) && (! $this->school_id || ! $this->branch_id)) {
            return false;
        }

        if ($this->school_id && ! School::whereKey($this->school_id)->where('is_active', true)->exists()) {
            return false;
        }

        if ($this->branch_id && ! Branch::withoutGlobalScopes()->whereKey($this->branch_id)->where('is_active', true)->exists()) {
            return false;
        }

        return true;
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
