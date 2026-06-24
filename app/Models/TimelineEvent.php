<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimelineEvent extends Model
{
    protected $fillable = [
        'title_en', 'title_dv',
        'description_en', 'description_dv',
        'year', 'image', 'sort_order', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function getTitleAttribute(): string
    {
        return app()->getLocale() === 'dv' && $this->title_dv
            ? $this->title_dv
            : $this->title_en;
    }

    public function getDescriptionAttribute(): string
    {
        return app()->getLocale() === 'dv' && $this->description_dv
            ? $this->description_dv
            : $this->description_en;
    }
}
