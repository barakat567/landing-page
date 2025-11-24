<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Translation extends Model
{
    protected $fillable = ['key', 'locale', 'value', 'group'];

    public static function getTranslation($key, $locale = null, $group = 'landing')
    {
        $locale = $locale ?: app()->getLocale();

        return static::where('key', $key)
            ->where('locale', $locale)
            ->where('group', $group)
            ->value('value') ?: $key;
    }

    public static function setTranslation($key, $value, $locale, $group = 'landing')
    {
        return static::updateOrCreate(
            ['key' => $key, 'locale' => $locale, 'group' => $group],
            ['value' => $value]
        );
    }
}
