<?php

namespace App\Models\Concerns;

use App\Models\School;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

trait BelongsToSchool
{
    public static function bootBelongsToSchool(): void
    {
        static::addGlobalScope('school', function (Builder $builder) {
            $schoolId = static::currentSchoolId();

            if ($schoolId !== null) {
                static::applySchoolScope($builder, $schoolId);
            }
        });

        static::creating(function ($model) {
            $schoolId = static::currentSchoolId();

            if ($schoolId !== null && empty($model->school_id) && ! static::allowsNullSchool()) {
                $model->school_id = $schoolId;
            }
        });
    }

    protected static function applySchoolScope(Builder $builder, int $schoolId): void
    {
        $builder->where($builder->qualifyColumn('school_id'), $schoolId);
    }

    protected static function allowsNullSchool(): bool
    {
        return false;
    }

    protected static function currentSchoolId(): ?int
    {
        if (! Auth::hasUser()) {
            return null;
        }

        $id = Auth::user()->school_id;

        return $id ? (int) $id : null;
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }
}
