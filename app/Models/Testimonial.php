<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [
        'name_en', 'name_dv', 'company',
        'content_en', 'content_dv',
        'rating', 'photo', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'rating' => 'integer',
    ];

    public function getNameAttribute(): string
    {
        return app()->getLocale() === 'dv' && $this->name_dv
            ? $this->name_dv
            : $this->name_en;
    }

    public function getContentAttribute(): string
    {
        return app()->getLocale() === 'dv' && $this->content_dv
            ? $this->content_dv
            : $this->content_en;
    }
}
