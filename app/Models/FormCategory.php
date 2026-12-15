<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FormCategory extends Model
{
    protected $fillable = ['form_id', 'name', 'sort_order'];

    public function form(): BelongsTo
    {
        return $this->belongsTo(Form::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(FormItem::class)->orderBy('sort_order')->orderBy('id');
    }
}
