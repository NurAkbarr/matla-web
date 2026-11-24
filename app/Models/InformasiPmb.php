<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InformasiPmb extends Model
{
    protected $fillable = [
        'title',
        'category',
        'tahun_akademik',
        'description',
        'image',
        'is_active',
        'order',
    ];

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

