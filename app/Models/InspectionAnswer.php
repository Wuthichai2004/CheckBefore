<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InspectionAnswer extends Model
{
    protected $fillable = [
        'inspection_id', 'form_item_id', 'category_name', 'item_title',
        'result', 'note', 'photo_path', 'sort_order',
    ];

    public function inspection(): BelongsTo
    {
        return $this->belongsTo(Inspection::class);
    }

    public function formItem(): BelongsTo
    {
        return $this->belongsTo(FormItem::class);
    }

    public function photoUrl(): ?string
    {
        return $this->photo_path ? asset('media/'.ltrim($this->photo_path, '/')) : null;
    }
}
