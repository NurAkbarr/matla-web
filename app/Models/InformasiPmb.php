<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class InformasiPmb extends Model
{
    public const PMB_CACHE_KEY = 'pmb_informasi_active';

    protected $fillable = [
        'title',
        'category',
        'tahun_akademik',
        'description',
        'image',
        'is_active',
        'order',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::PMB_CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::PMB_CACHE_KEY));
    }

    public static function cachedActiveForPmb()
    {
        $rows = Cache::remember(
            self::PMB_CACHE_KEY,
            3600,
            fn () => self::active()->ordered()->get()->map->getRawOriginal()->all()
        );

        return self::hydrate(is_array($rows) ? $rows : []);
    }

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    public const DEFAULT_CATEGORIES = [
        'Biaya Kuliah',
        'Persyaratan',
        'Jadwal',
        'Brosur',
        'Beasiswa',
        'Umum',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc')->orderByDesc('created_at');
    }

    public function getImageUrlAttribute(): string
    {
        return asset('informasi-pmb/' . $this->image);
    }
}

