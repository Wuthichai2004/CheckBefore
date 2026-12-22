<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FormItem extends Model
{
    protected $fillable = ['form_category_id', 'title', 'description', 'image_path', 'sort_order'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(FormCategory::class, 'form_category_id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(InspectionAnswer::class);
    }

    public static function resolveImageUrl(?string $path): ?string
    {
        return $path ? asset('media/'.ltrim($path, '/')) : null;
    }

    public function imageUrl(): ?string
    {
        return static::resolveImageUrl($this->image_path);
    }
}
