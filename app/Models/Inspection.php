<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Inspection extends Model
{
    use BelongsToSchool;

    protected $fillable = [
        'school_id', 'branch_id', 'form_id', 'vehicle_id', 'user_id',
        'form_name', 'mileage', 'note', 'pass_count', 'fail_count', 'inspected_at',
    ];

    protected function casts(): array
    {
        return [
            'inspected_at' => 'datetime',
            'mileage' => 'integer',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function form(): BelongsTo
    {
        return $this->belongsTo(Form::class)->withTrashed();
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(InspectionAnswer::class)->orderBy('sort_order')->orderBy('id');
    }

    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->hasRole('branch-admin')) {
            $query->where('branch_id', $user->branch_id);
        } elseif ($user->hasRole('inspector')) {
            $query->where('user_id', $user->id);
        } elseif (! $user->hasAnyRole(['school-admin', 'super-admin'])) {
            $query->whereRaw('1 = 0');
        }

        return $query;
    }

    public function isPassed(): bool
    {
        return $this->fail_count === 0;
    }
}
