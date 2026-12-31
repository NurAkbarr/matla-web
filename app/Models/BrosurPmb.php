<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class BrosurPmb extends Model
{
    public const HOME_CACHE_KEY = 'home_brosurs_all';
    public const PMB_CACHE_KEY = 'pmb_brosurs_active';

    protected $fillable = [
        'title',
        'description',
        'image',
        'file',
        'is_active',
        'order',
    ];

    protected static function booted(): void
    {
        $flush = function () {
            Cache::forget(self::HOME_CACHE_KEY);
            Cache::forget(self::PMB_CACHE_KEY);
        };
        static::saved($flush);
        static::deleted($flush);
    }

    public static function cachedForHome()
    {
        $rows = Cache::remember(
            self::HOME_CACHE_KEY,
            3600,
            fn () => self::orderBy('order')->get()->map->getRawOriginal()->all()
        );

        return self::hydrate(is_array($rows) ? $rows : []);
    }

    public static function cachedActiveForPmb()
    {
        $rows = Cache::remember(
            self::PMB_CACHE_KEY,
            3600,
            fn () => self::where('is_active', true)->orderBy('order')->get()->map->getRawOriginal()->all()
        );

        return self::hydrate(is_array($rows) ? $rows : []);
    }
}
