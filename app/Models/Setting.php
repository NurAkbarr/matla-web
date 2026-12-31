<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    use HasFactory;

    public const CACHE_KEY = 'matla_settings_all';

    protected static ?array $allCache = null;

    protected $fillable = ['key', 'value', 'type'];

    protected static function booted(): void
    {
        static::saved(fn () => static::clearCache());
        static::deleted(fn () => static::clearCache());
    }

    public static function clearCache(): void
    {
        static::$allCache = null;
        Cache::forget(self::CACHE_KEY);
    }

    protected static function allValues(): array
    {
        if (static::$allCache !== null) {
            return static::$allCache;
        }

        try {
            static::$allCache = Cache::remember(self::CACHE_KEY, 3600, function () {
                return self::query()->pluck('value', 'key')->all();
            });
        } catch (\Throwable $e) {
            static::$allCache = self::query()->pluck('value', 'key')->all();
        }

        return static::$allCache;
    }

    /**
     * Get a setting value by key (cached in-memory + Laravel Cache).
     */
    public static function get_value($key, $default = null)
    {
        $all = static::allValues();

        return array_key_exists($key, $all) && $all[$key] !== null
            ? $all[$key]
            : $default;
    }

    /**
     * Set a setting value by key and invalidate cache immediately.
     */
    public static function set_value($key, $value, $type = 'string')
    {
        $record = self::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'type' => $type]
        );

        static::clearCache();

        return $record;
    }
}
