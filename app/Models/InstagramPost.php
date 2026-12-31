<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class InstagramPost extends Model
{
    use HasFactory;

    public const HOME_CACHE_KEY = 'home_instagram_posts';

    protected $fillable = [
        'title',
        'type',
        'image',
        'instagram_link',
        'caption',
        'is_active',
        'order',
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
            fn () => self::where('is_active', true)->orderBy('order', 'asc')->take(9)->get()->map->getRawOriginal()->all()
        );

        return self::hydrate(is_array($rows) ? $rows : []);
    }
}
