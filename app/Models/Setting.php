<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value_en', 'value_dv'];

    public static function get(string $key, ?string $default = null): ?string
    {
        $setting = static::where('key', $key)->first();

        if (! $setting) {
            return $default;
        }

        return app()->getLocale() === 'dv' && $setting->value_dv
            ? $setting->value_dv
            : $setting->value_en;
    }
}
