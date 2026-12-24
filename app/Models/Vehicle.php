<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    use BelongsToSchool;

    protected $fillable = ['school_id', 'branch_id', 'plate_no', 'province', 'vehicle_type', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function inspections(): HasMany
    {
        return $this->hasMany(Inspection::class);
    }

    public function label(): string
    {
        return "{$this->plate_no} {$this->province}";
    }

    public function typeIcon(): string
    {
        $type = (string) $this->vehicle_type;

        return match (true) {
            str_starts_with($type, 'รถจักรยานยนต์') => 'cb-icon-moto',
            str_starts_with($type, 'รถบรรทุก') => 'bi-truck',
            str_starts_with($type, 'รถโดยสาร') => 'bi-bus-front',
            default => 'bi-car-front-fill',
        };
    }
}
