<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Tagihan extends Model
{
    protected $fillable = [
        'user_id',
        'nama_tagihan',
        'nominal_total',
        'sisa_tagihan',
        'status',
        'jatuh_tempo',
        'keterangan',
        'jenis_tagihan',
        'is_historical',
    ];

    protected $casts = [
        'is_historical' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pembayarans()
    {
        return $this->hasMany(Pembayaran::class);
    }

    public function transaksis()
    {
        return $this->hasMany(TransaksiKeuangan::class);
    }

    /**
     * Cek apakah tagihan ini merupakan kategori SPP
     */
    public function isSpp(): bool
    {
        $namaLower = strtolower(trim($this->nama_tagihan ?? ''));
        $ketLower = strtolower(trim($this->keterangan ?? ''));

        return str_contains($namaLower, 'spp') || str_contains($ketLower, 'spp');
    }

    /**
     * Scope untuk tagihan kategori SPP saja
     */
    public function scopeSpp($query)
    {
        return $query->where(function ($q) {
            $q->where('nama_tagihan', 'like', '%spp%')
              ->orWhere('keterangan', 'like', '%spp%');
        });
    }

    /**
     * Scope untuk tagihan Non-SPP (insidentil: wisuda, skripsi, pengindukan, dll.)
     */
    public function scopeNonSpp($query)
    {
        return $query->where(function ($q) {
            $q->where('nama_tagihan', 'not like', '%spp%')
              ->where(function ($k) {
                  $k->whereNull('keterangan')
                    ->orWhere('keterangan', 'not like', '%spp%');
              });
        });
    }

    /**
     * Peta nomor bulan dan alias nama (Indonesia & Inggris)
     */
    public static function getMonthMap(): array
    {
        return [
            1 => ['januari', 'january', 'jan'],
            2 => ['februari', 'february', 'feb'],
            3 => ['maret', 'march', 'mar'],
            4 => ['april', 'apr'],
            5 => ['mei', 'may'],
            6 => ['juni', 'june', 'jun'],
            7 => ['juli', 'july', 'jul'],
            8 => ['agustus', 'august', 'ags', 'aug'],
            9 => ['september', 'sept', 'sep'],
            10 => ['oktober', 'october', 'okt', 'oct'],
            11 => ['november', 'nov'],
            12 => ['desember', 'december', 'des', 'dec'],
        ];
    }

    /**
     * Ekstraksi nomor bulan, tahun, dan penanda SPP dari nama tagihan atau jatuh tempo
     */
    public static function extractMonthAndYear(?string $namaTagihan, $jatuhTempo = null): array
    {
        $namaLower = strtolower(trim($namaTagihan ?? ''));
        $isSpp = str_contains($namaLower, 'spp');
        
        $detectedMonth = null;
        $detectedYear = null;

        // 1. Deteksi tahun kalender (4 digit 20xx)
        if (preg_match('/\b(20\d{2})\b/', $namaLower, $mYear)) {
            $detectedYear = (int)$mYear[1];
        }

        // 2. Deteksi bulan dari nama tagihan
        $monthMap = self::getMonthMap();
        foreach ($monthMap as $mNum => $aliases) {
            foreach ($aliases as $alias) {
                if (preg_match('/\b' . preg_quote($alias, '/') . '\b/i', $namaLower)) {
                    $detectedMonth = $mNum;
                    break 2;
                }
            }
        }

        // 3. Fallback jika bulan/tahun belum lengkap: gunakan jatuh_tempo
        if ($jatuhTempo) {
            try {
                $jt = Carbon::parse($jatuhTempo);
                if ($detectedMonth === null) {
                    $detectedMonth = (int)$jt->month;
                }
                if ($detectedYear === null) {
                    $detectedYear = (int)$jt->year;
                }
            } catch (\Throwable $e) {}
        }

        return [
            'month' => $detectedMonth,
            'year' => $detectedYear,
            'is_spp' => $isSpp,
        ];
    }

    /**
     * Cek apakah suatu tagihan cocok dengan bulan dan tahun SPP tertentu
     */
    public static function isMatchingSppMonth($tagihan, int $targetMonth, int $targetYear, ?string $targetMonthName = null): bool
    {
        if (!$tagihan) {
            return false;
        }

        // Tagihan non-SPP (wisuda, skripsi, pengindukan, dll.) wajib dikecualikan secara mutlak dari matriks SPP bulanan
        $isSpp = is_object($tagihan) && method_exists($tagihan, 'isSpp')
            ? $tagihan->isSpp()
            : (str_contains(strtolower(trim($tagihan->nama_tagihan ?? '')), 'spp') || str_contains(strtolower(trim($tagihan->keterangan ?? '')), 'spp'));

        if (!$isSpp) {
            return false;
        }

        $namaLower = strtolower(trim($tagihan->nama_tagihan ?? ''));
        $ketLower = strtolower(trim($tagihan->keterangan ?? ''));

        $extracted = self::extractMonthAndYear($tagihan->nama_tagihan, $tagihan->jatuh_tempo);

        // Jika bulan belum terdeteksi dari nama/jatuh tempo, periksa keterangan
        if ($extracted['month'] === null && $ketLower !== '') {
            $fromKet = self::extractMonthAndYear($tagihan->keterangan, $tagihan->jatuh_tempo);
            if ($fromKet['month'] !== null) {
                $extracted['month'] = $fromKet['month'];
            }
            if ($extracted['year'] === null && $fromKet['year'] !== null) {
                $extracted['year'] = $fromKet['year'];
            }
        }

        // Jika masih belum terdeteksi, cek created_at untuk SPP
        if ($extracted['month'] === null && $tagihan->created_at && str_contains($namaLower, 'spp')) {
            $extracted['month'] = (int)$tagihan->created_at->month;
            if ($extracted['year'] === null) {
                $extracted['year'] = (int)$tagihan->created_at->year;
            }
        }

        if ($extracted['month'] === $targetMonth) {
            // Jika tahun tagihan diketahui, harus cocok dengan targetYear
            if ($extracted['year'] !== null) {
                return $extracted['year'] === $targetYear;
            }
            // Jika tahun tidak tertera, bandingkan dengan created_at jika ada
            if ($tagihan->created_at) {
                return (int)$tagihan->created_at->year === $targetYear;
            }
            return true;
        }

        // Fallback pencocokan nama bulan eksplisit jika targetMonthName disediakan
        if ($targetMonthName) {
            $mNameLower = strtolower($targetMonthName);
            $mShort = strtolower(substr($targetMonthName, 0, 3));
            if (str_contains($namaLower, $mNameLower) || (strlen($mShort) >= 3 && str_contains($namaLower, $mShort))) {
                if ($extracted['year'] !== null) {
                    return $extracted['year'] === $targetYear;
                }
                if ($tagihan->created_at) {
                    return (int)$tagihan->created_at->year === $targetYear;
                }
                return true;
            }
        }

        return false;
    }

    /**
     * Cek apakah mahasiswa sudah memiliki pembayaran terverifikasi untuk bulan & tahun tersebut
     */
    public static function hasVerifiedPaymentForMonth($userId, int $targetMonth, ?int $targetYear = null): bool
    {
        $year = $targetYear ?: (int)date('Y');
        $monthKey = sprintf('%04d-%02d', $year, $targetMonth);
        $monthMap = self::getMonthMap();
        $aliases = $monthMap[$targetMonth] ?? [];
        // Hanya gunakan nama bulan penuh (>= 4 karakter, misal "desember"/"december") untuk pencarian teks bebas
        // agar potongan 3 huruf seperti "des"/"mar"/"mei" tidak salah cocok dengan kata lain.
        $fullAliases = array_values(array_filter($aliases, fn ($a) => strlen($a) >= 4));

        return Pembayaran::where('user_id', $userId)
            ->where('status', 'verified')
            ->where(function ($q) use ($monthKey, $targetMonth, $year, $aliases, $fullAliases) {
                // 1. Format standar YYYY-MM (sudah menyertakan tahun secara eksplisit)
                $q->whereJsonContains('bulan_alokasi', $monthKey)
                  ->orWhere('catatan_alokasi', 'like', "%{$monthKey}%");

                // 2. Format legacy tanpa tahun: wajib dibatasi ke tahun kalender yang sama ($year)
                $q->orWhere(function ($legacy) use ($targetMonth, $year, $aliases, $fullAliases) {
                    $legacy->where(function ($yearFilter) use ($year) {
                        $yearFilter->whereYear('created_at', $year)
                            ->orWhere('catatan_alokasi', 'like', "%{$year}%");
                    })->where(function ($monthMatch) use ($targetMonth, $aliases, $fullAliases) {
                        $monthMatch->whereJsonContains('bulan_alokasi', $targetMonth)
                            ->orWhereJsonContains('bulan_alokasi', (string)$targetMonth);
                        foreach ($aliases as $alias) {
                            $monthMatch->orWhereJsonContains('bulan_alokasi', $alias);
                        }
                        foreach ($fullAliases as $fullAlias) {
                            $monthMatch->orWhere('catatan_alokasi', 'like', "%{$fullAlias}%");
                        }
                    });
                });
            })
            ->exists();
    }

    /**
     * Cari apakah mahasiswa sudah memiliki tagihan aktif / terdaftar dengan jenis dan periode yang sama (Anti-Double Billing)
     */
    public static function findDuplicate($userId, $namaTagihan, $jatuhTempo = null, ?int $excludeTagihanId = null): ?self
    {
        $query = self::where('user_id', $userId);
        if ($excludeTagihanId) {
            $query->where('id', '!=', $excludeTagihanId);
        }
        $existingBills = $query->get();
        if ($existingBills->isEmpty()) {
            return null;
        }

        $namaTrim = trim($namaTagihan ?? '');
        $namaLower = strtolower($namaTrim);
        $cleanNew = preg_replace('/[^a-z0-9]/', '', $namaLower);

        $newInfo = self::extractMonthAndYear($namaTrim, $jatuhTempo);
        $newIsSpp = $newInfo['is_spp'];
        $newYear = $newInfo['year'] ?? ($jatuhTempo ? (int)Carbon::parse($jatuhTempo)->year : null);

        foreach ($existingBills as $exist) {
            $existNama = trim($exist->nama_tagihan ?? '');
            $existLower = strtolower($existNama);
            $existIsSpp = $exist->isSpp();

            // Pisahkan mutlak antara tagihan SPP dan Non-SPP:
            // Tagihan non-SPP (Ujian, Wisuda, dll.) tidak boleh memblokir pembuatan SPP bulanan (dan sebaliknya).
            if ($newIsSpp !== $existIsSpp) {
                continue;
            }

            if ($newIsSpp) {
                // Tagihan SPP wajib dibandingkan berdasarkan BULAN + TAHUN (bukan hanya string "SPP DESEMBER")
                // agar SPP DESEMBER tahun 2025 tidak memblokir pembuatan SPP DESEMBER tahun 2026.
                $existInfo = self::extractMonthAndYear($existNama, $exist->jatuh_tempo);

                if ($existInfo['month'] === null && !empty($exist->keterangan)) {
                    $fromKet = self::extractMonthAndYear($exist->keterangan, $exist->jatuh_tempo);
                    if ($fromKet['month'] !== null) {
                        $existInfo['month'] = $fromKet['month'];
                    }
                    if ($existInfo['year'] === null && $fromKet['year'] !== null) {
                        $existInfo['year'] = $fromKet['year'];
                    }
                }

                $existYear = $existInfo['year'] ?? ($exist->created_at ? (int)$exist->created_at->year : null);

                if ($newInfo['month'] !== null && $existInfo['month'] !== null) {
                    if ($newInfo['month'] === $existInfo['month']) {
                        if ($newYear !== null && $existYear !== null) {
                            if ($newYear === $existYear) {
                                return $exist;
                            }
                            // Bulan sama tetapi tahun berbeda (mis. Desember 2025 vs Desember 2026) -> BUKAN duplikat
                            continue;
                        }

                        return $exist;
                    }

                    continue;
                }

                // Fallback jika bulan tidak terdeteksi sama sekali: cocokan nama hanya pada tahun yang sama
                if (strcasecmp($existNama, $namaTrim) === 0 || ($cleanNew !== '' && $cleanNew === preg_replace('/[^a-z0-9]/', '', $existLower))) {
                    if ($newYear !== null && $existYear !== null && $newYear !== $existYear) {
                        continue;
                    }
                    return $exist;
                }

                continue;
            }

            // Non-SPP: cek kecocokan nama persis / alfanumerik
            if (strcasecmp($existNama, $namaTrim) === 0) {
                return $exist;
            }

            $cleanExist = preg_replace('/[^a-z0-9]/', '', $existLower);
            if ($cleanNew !== '' && $cleanNew === $cleanExist) {
                return $exist;
            }
        }

        return null;
    }

    /**
     * Cek apakah tagihan ini sudah jatuh tempo atau masuk ke periode bulan berjalan/sebelumnya (Smart Reminder)
     */
    public function isOverdueOrCurrentMonth(): bool
    {
        // Tagihan yang sudah lunas, tidak ada sisa tagihan, atau berstatus historis dikecualikan
        if ($this->is_historical || strtolower(trim((string)$this->status)) === 'lunas' || (float)$this->sisa_tagihan <= 0) {
            return false;
        }

        $now = Carbon::now();
        $currentYearMonth = $now->format('Y-m'); // e.g. "2026-11"

        // 1. Jika tanggal jatuh tempo sudah lewat dari sekarang, otomatis terhitung tunggakan
        if ($this->jatuh_tempo) {
            $jt = Carbon::parse($this->jatuh_tempo)->endOfDay();
            if ($jt->lte($now)) {
                return true;
            }
        }

        // 2. Deteksi periode bulan & tahun tagihan (khususnya SPP atau tagihan berperiode)
        $extracted = self::extractMonthAndYear($this->nama_tagihan, $this->jatuh_tempo);
        if ($extracted['month'] !== null) {
            $billYear = $extracted['year'] ?? ($this->created_at ? (int)$this->created_at->year : (int)$now->year);
            $billYearMonth = sprintf('%04d-%02d', $billYear, $extracted['month']);

            // Periode bulan yang LEBIH AWAL dari bulan berjalan (< YYYY-MM) selalu masuk daftar tunggakan
            if ($billYearMonth < $currentYearMonth) {
                return true;
            }

            // Periode bulan SAMA DENGAN bulan berjalan (== YYYY-MM):
            // Jika tagihan memiliki jatuh tempo spesifik, cek apakah sudah lewat.
            // Jika tidak ada tanggal jatuh tempo atau tanggal jatuh tempo hari ini/lewat, masuk peringatan.
            if ($billYearMonth === $currentYearMonth) {
                if ($this->jatuh_tempo) {
                    return Carbon::parse($this->jatuh_tempo)->endOfDay()->lte($now);
                }
                // Tagihan bulan berjalan tanpa jatuh_tempo spesifik: aktif diingatkan
                return true;
            }

            // Periode bulan di MASA DEPAN (> YYYY-MM, misal Desember saat ini November):
            // Belum masuk peringatan tunggakan
            return false;
        }

        // 3. Untuk tagihan non-SPP tanpa nama bulan:
        if ($this->jatuh_tempo) {
            return Carbon::parse($this->jatuh_tempo)->endOfDay()->lte($now);
        }

        // Jika tanpa jatuh tempo, tagihan yang dibuat pada atau sebelum bulan ini masuk peringatan
        if ($this->created_at) {
            return $this->created_at->format('Y-m') <= $currentYearMonth;
        }

        return true;
    }

    /**
     * Dapatkan data ringkasan Smart Billing Reminder untuk seorang mahasiswa
     */
    public static function getBillingReminderData($user = null): array
    {
        $user = $user ?: auth()->user();
        if (!$user || $user->role !== 'mahasiswa') {
            return [
                'has_tunggakan' => false,
                'total_nominal' => 0,
                'total_nominal_formatted' => 'Rp 0',
                'jumlah_item' => 0,
                'daftar_tagihan' => collect(),
                'daftar_nama' => [],
                'daftar_nama_string' => '',
                'level' => 'normal',
            ];
        }

        // Ambil seluruh tagihan aktif milik mahasiswa yang belum lunas
        $tagihans = self::where('user_id', $user->id)
            ->where('is_historical', false)
            ->whereNotIn('status', ['lunas', 'Lunas'])
            ->where('sisa_tagihan', '>', 0)
            ->orderBy('jatuh_tempo', 'asc')
            ->orderBy('created_at', 'asc')
            ->get();

        $overdueItems = $tagihans->filter(function ($t) {
            return $t->isOverdueOrCurrentMonth();
        })->values();

        $jumlahItem = $overdueItems->count();
        $totalNominal = (float) $overdueItems->sum('sisa_tagihan');

        $monthNamesId = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        $daftarNama = [];
        foreach ($overdueItems as $t) {
            $extracted = self::extractMonthAndYear($t->nama_tagihan, $t->jatuh_tempo);
            if ($extracted['is_spp'] && $extracted['month'] !== null) {
                $mName = $monthNamesId[$extracted['month']] ?? 'Bulan ' . $extracted['month'];
                $cleanName = "SPP {$mName}";
            } else {
                $cleanName = preg_replace('/\s*\(.*?\)\s*/', ' ', $t->nama_tagihan);
                $cleanName = trim($cleanName);
            }

            if (!in_array($cleanName, $daftarNama)) {
                $daftarNama[] = $cleanName;
            }
        }

        $daftarNamaString = '';
        if (count($daftarNama) > 0) {
            if (count($daftarNama) <= 3) {
                $daftarNamaString = implode(', ', $daftarNama);
            } else {
                $firstThree = array_slice($daftarNama, 0, 3);
                $remaining = count($daftarNama) - 3;
                $daftarNamaString = implode(', ', $firstThree) . ", dan {$remaining} tagihan lainnya";
            }
        }

        $hasTunggakan = ($jumlahItem > 0 && $totalNominal > 0);
        $level = $jumlahItem > 1 ? 'danger' : ($jumlahItem === 1 ? 'warning' : 'normal');

        return [
            'has_tunggakan' => $hasTunggakan,
            'total_nominal' => $totalNominal,
            'total_nominal_formatted' => 'Rp ' . number_format($totalNominal, 0, ',', '.'),
            'jumlah_item' => $jumlahItem,
            'daftar_tagihan' => $overdueItems,
            'daftar_nama' => $daftarNama,
            'daftar_nama_string' => $daftarNamaString,
            'level' => $level,
        ];
    }

    protected static function booted()
    {
        static::deleting(function ($tagihan) {
            $pembayaranIds = \App\Models\Pembayaran::where('tagihan_id', $tagihan->id)->pluck('id')->toArray();
            \App\Models\TransaksiKeuangan::where('tagihan_id', $tagihan->id)
                ->orWhereIn('pembayaran_id', $pembayaranIds)
                ->delete();
            \App\Models\Pembayaran::where('tagihan_id', $tagihan->id)->delete();
        });
    }
}
