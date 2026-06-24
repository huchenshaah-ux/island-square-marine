<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class BlogPost extends Model
{
    protected $fillable = [
        'title_en', 'title_dv', 'slug',
        'excerpt_en', 'excerpt_dv',
        'content_en', 'content_dv',
        'image', 'category', 'is_published', 'published_at',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function getTitleAttribute(): string
    {
        return app()->getLocale() === 'dv' && $this->title_dv
            ? $this->title_dv
            : $this->title_en;
    }

    public function getExcerptAttribute(): string
    {
        return app()->getLocale() === 'dv' && $this->excerpt_dv
            ? $this->excerpt_dv
            : $this->excerpt_en;
    }

    public function getContentAttribute(): string
    {
        return app()->getLocale() === 'dv' && $this->content_dv
            ? $this->content_dv
            : $this->content_en;
    }

    public static function booted(): void
    {
        static::creating(function (BlogPost $post) {
            if (empty($post->slug)) {
                $post->slug = Str::slug($post->title_en);
            }
        });
    }
}
