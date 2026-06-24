<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Project extends Model
{
    protected $fillable = [
        'title_en', 'title_dv', 'slug',
        'description_en', 'description_dv',
        'category', 'image', 'gallery',
        'specifications', 'before_image', 'after_image',
        'is_featured', 'is_active', 'completed_at',
    ];

    protected $casts = [
        'gallery' => 'array',
        'specifications' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'completed_at' => 'date',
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

    public static function categories(): array
    {
        return [
            'fiberglass' => 'Fiberglass Boats',
            'wooden' => 'Wooden Boats',
            'dive' => 'Dive Boats',
            'passenger' => 'Passenger Boats',
            'fishing' => 'Fishing Boats',
            'workshop' => 'Workshop Projects',
        ];
    }

    public static function booted(): void
    {
        static::creating(function (Project $project) {
            if (empty($project->slug)) {
                $project->slug = Str::slug($project->title_en);
            }
        });
    }
}
