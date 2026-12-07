<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QrisTestTransaction extends Model
{
    protected $fillable = [
        'reference_code',
        'payer_name',
        'payer_note',
        'base_amount',
        'admin_fee',
        'unique_code',
        'total_amount',
        'qris_payload',
        'proof_image',
        'status',
        'verified_by',
        'verified_at',
        'expires_at',
    ];

    protected $casts = [
        'base_amount' => 'integer',
        'admin_fee' => 'integer',
        'unique_code' => 'integer',
        'total_amount' => 'integer',
        'verified_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function getProofUrlAttribute(): ?string
    {
        if (!$this->proof_image) {
            return null;
        }

        return asset('qris-test-proofs/' . $this->proof_image);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'uploaded' => 'Menunggu Verifikasi',
            'verified' => 'Lunas Terverifikasi',
            'rejected' => 'Ditolak',
            default => 'Menunggu Pembayaran',
        };
    }
}
