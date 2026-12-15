<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\SoftDeletes;

class Form extends Model
{
    use BelongsToSchool, SoftDeletes;

    protected $fillable = ['school_id', 'name', 'vehicle_type', 'description', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    protected static function applySchoolScope(Builder $builder, int $schoolId): void
    {
        $column = $builder->qualifyColumn('school_id');

        $builder->where(fn (Builder $q) => $q->where($column, $schoolId)->orWhereNull($column));
    }

    protected static function allowsNullSchool(): bool
    {
        return true;
    }

    public function isCentral(): bool
    {
        return $this->school_id === null;
    }

    public function vehicleTypeLabel(): string
    {
        return $this->vehicle_type ?: 'ทุกประเภทรถ';
    }

    public function vehicleTypeIcon(): string
    {
        return match ($this->vehicle_type) {
            'รถจักรยานยนต์' => 'cb-icon-moto',
            'รถบรรทุก' => 'bi-truck',
            'รถโดยสาร' => 'bi-bus-front',
            'รถยนต์' => 'bi-car-front-fill',
            default => 'bi-ui-checks',
        };
    }

    public function categories(): HasMany
    {
        return $this->hasMany(FormCategory::class)->orderBy('sort_order')->orderBy('id');
    }

    public function items(): HasManyThrough
    {
        return $this->hasManyThrough(FormItem::class, FormCategory::class);
    }

    public function branches(): BelongsToMany
    {
        return $this->belongsToMany(Branch::class);
    }

    public function inspections(): HasMany
    {
        return $this->hasMany(Inspection::class);
    }

    public function scopeCentral(Builder $query): Builder
    {
        return $query->whereNull('school_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
