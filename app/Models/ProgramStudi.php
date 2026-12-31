<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Cache;

class ProgramStudi extends Model
{
    use HasFactory;

    public const ACTIVE_CACHE_KEY = 'public_program_studi_active';

    protected $table = 'program_studis';

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::ACTIVE_CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::ACTIVE_CACHE_KEY));
    }

    public static function cachedActive()
    {
        $rows = Cache::remember(
            self::ACTIVE_CACHE_KEY,
            3600,
            fn () => self::active()->get()->map->getRawOriginal()->all()
        );

        return self::hydrate(is_array($rows) ? $rows : []);
    }

    protected $fillable = [
        'nama',
        'singkatan',
        'jenjang',
        'deskripsi',
        'akreditasi',
        'is_active',
        'urutan',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('urutan')->orderBy('nama');
    }

    public function classGroups()
    {
        return $this->hasMany(ClassGroup::class, 'prodi_id');
    }
}
