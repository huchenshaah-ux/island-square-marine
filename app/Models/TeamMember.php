<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    protected $fillable = [
        'name_en', 'name_dv', 'role_en', 'role_dv',
        'bio_en', 'bio_dv', 'photo', 'sort_order', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function getNameAttribute(): string
    {
        return app()->getLocale() === 'dv' && $this->name_dv
            ? $this->name_dv
            : $this->name_en;
    }

    public function getRoleAttribute(): string
    {
        return app()->getLocale() === 'dv' && $this->role_dv
            ? $this->role_dv
            : $this->role_en;
    }
}
