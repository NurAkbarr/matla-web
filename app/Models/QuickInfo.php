<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class QuickInfo extends Model
{
    public const HOME_CACHE_KEY = 'home_quick_infos';

    protected $fillable = [
        'label',
        'link',
        'order',
        'is_active',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::HOME_CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::HOME_CACHE_KEY));
    }

    public static function cachedForHome()
    {
        $rows = Cache::remember(
            self::HOME_CACHE_KEY,
            3600,
            fn () => self::where('is_active', true)->orderBy('order', 'asc')->get()->map->getRawOriginal()->all()
        );

        return self::hydrate(is_array($rows) ? $rows : []);
    }
}
