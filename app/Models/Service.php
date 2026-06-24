<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Service extends Model
{
    protected $fillable = [
        'title_en', 'title_dv', 'slug',
        'description_en', 'description_dv',
        'icon', 'image', 'sort_order', 'is_active',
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

    public static function booted(): void
    {
        static::creating(function (Service $service) {
            if (empty($service->slug)) {
                $service->slug = Str::slug($service->title_en);
            }
        });
    }
}
