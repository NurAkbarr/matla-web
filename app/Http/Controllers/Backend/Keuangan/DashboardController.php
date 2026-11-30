<?php

namespace App\Http\Controllers\Backend\Keuangan;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use App\Models\TransaksiKeuangan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        Carbon::setLocale('id');
        $now = Carbon::now();

        // -----------------------------------------------------------------
        // AUTO CLEANUP ORPHANED TRANSACTIONS & PAYMENTS
        // Hapus otomatis pembayaran & transaksi kas tagihan mahasiswa yang induk tagihannya telah dihapus dari sistem
        // Catatan: Transaksi kas umum (pemasukan/pengeluaran kas) tidak boleh dihapus.
        // -----------------------------------------------------------------
        Pembayaran::whereNull('tagihan_id')->orWhereDoesntHave('tagihan')->delete();

        TransaksiKeuangan::where(function($q) {
            $q->whereNotNull('tagihan_id')->whereDoesntHave('tagihan')
              ->orWhereNotNull('pembayaran_id')->whereDoesntHave('pembayaran');
        })->delete();

        // -----------------------------------------------------------------
        // 1. TOP CARDS (ROW 1 - 3 Kolom Sejajar)
        // -----------------------------------------------------------------
        // A. Saldo Akun / Saldo Utama: Total saldo bersih keseluruhan yayasan/kampus (Uang Masuk - Uang Keluar)
        // ATURAN CUT-OFF: Hanya menjumlahkan pembayaran aktif (is_historical = false).
        // Transaksi pra-cut-off (Juli - Oktober 2026 yang ditandai Lunas Historis) dikecualikan agar saldo kas riil tidak membengkak.
        $totalPengeluaranAllTime = (float) TransaksiKeuangan::where('jenis_transaksi', 'keluar')
            ->where('status', 'verified')
            ->where('is_historical', false)
            ->sum('nominal');

        $pemasukanMhsAllTime = (float) Pembayaran::where('status', 'verified')
            ->where('is_historical', false)
            ->sum('nominal');

        $pemasukanInternalAllTime = (float) TransaksiKeuangan::where('jenis_transaksi', 'masuk')
            ->whereNull('pembayaran_id')
            ->where('status', 'verified')
            ->where('is_historical', false)
            ->sum('nominal');

        $totalPemasukanAllTime = $pemasukanMhsAllTime + $pemasukanInternalAllTime;
        $saldoAkun = max(0, $totalPemasukanAllTime - $totalPengeluaranAllTime);

        // B. Total Tagihan: Akumulasi tagihan mahasiswa AKTIF yang belum lunas (SPP & Non-SPP)
        // Audit dan hitung sisa tagihan murni (pembayaran pending atau rejected tidak mengurangi tagihan)
        $tagihanBelumLunasList = Tagihan::with(['pembayarans'])
            ->whereHas('user', function($u) {
                $u->where('role', 'mahasiswa')
                  ->where(function($q) {
                      $q->whereNull('status')->orWhereRaw("LOWER(status) = 'aktif'");
                  });
            })
            ->where(function($q) {
                $q->whereNotIn('status', ['lunas'])
                  ->where(function($sq) {
                      $sq->where('sisa_tagihan', '>', 0)
                         ->orWhereNull('sisa_tagihan');
                  });
            })
            ->get();

        $totalTagihan = 0;
        $jumlahTagihan = 0;
        $totalTagihanSpp = 0;
        $jumlahTagihanSpp = 0;
        $totalTagihanNonSpp = 0;
        $jumlahTagihanNonSpp = 0;

        foreach ($tagihanBelumLunasList as $t) {
            // Murni hitung pembayaran terverifikasi saja (pending & rejected tidak mengurangi sisa tagihan)
            $verifiedPaid = (float) $t->pembayarans->where('status', 'verified')->sum('nominal');
            $sisaMurni = max(0, (float)$t->nominal_total - $verifiedPaid);

            // Jika secara faktual sudah lunas melalui pembayaran verified, tandai lunas dan lewati
            if ($sisaMurni <= 0) {
                if ($t->status !== 'lunas' || (float)$t->sisa_tagihan !== 0.0) {
                    $t->update(['status' => 'lunas', 'sisa_tagihan' => 0]);
                }
                continue;
            }

            // Sinkronkan sisa_tagihan di DB jika terdapat selisih
            if ($t->sisa_tagihan === null || abs((float)$t->sisa_tagihan - $sisaMurni) > 0.01) {
                $t->update(['sisa_tagihan' => $sisaMurni]);
            }

            $totalTagihan += $sisaMurni;
            $jumlahTagihan++;

            if ($t->isSpp()) {
                $totalTagihanSpp += $sisaMurni;
                $jumlahTagihanSpp++;
            } else {
                $totalTagihanNonSpp += $sisaMurni;
                $jumlahTagihanNonSpp++;
            }
        }

        // C. Riwayat Transaksi: Total seluruh transaksi aktif tercatat di sistem (Mahasiswa + Kas Internal)
        $totalTransaksi = TransaksiKeuangan::where('status', 'verified')->where('is_historical', false)->count();
        if ($totalTransaksi === 0) {
            $totalTransaksi = Pembayaran::where('status', 'verified')->where('is_historical', false)->count();
        }

        // -----------------------------------------------------------------
        // 2. DYNAMIC MONTH FILTER (Laporan Keuangan Bulanan)
        // -----------------------------------------------------------------
        // Generate list of months dynamically from earliest transaction (or at least past 12 months) up to now()
        $earliestCreated = TransaksiKeuangan::min('tanggal_transaksi') 
            ?? Pembayaran::min('created_at') 
            ?? Tagihan::min('created_at');
        $startRange = $earliestCreated ? Carbon::parse($earliestCreated)->startOfMonth() : $now->copy()->subMonths(11)->startOfMonth();

        // Pastikan minimal 12 bulan terakhir tersedia di dropdown
        $minMonths = $now->copy()->subMonths(11)->startOfMonth();
        if ($startRange->greaterThan($minMonths)) {
            $startRange = $minMonths;
        }

        $daftarBulan = [];
        $cursor = $now->copy()->startOfMonth();
        while ($cursor->greaterThanOrEqualTo($startRange)) {
            $daftarBulan[] = [
                'value' => $cursor->format('Y-m'),
                'bulan' => (int) $cursor->format('m'),
                'tahun' => (int) $cursor->format('Y'),
                'label' => $cursor->translatedFormat('F Y'),
            ];
            $cursor->subMonth();
        }

        // Tentukan periode terpilih (mendukung ?periode=YYYY-MM maupun ?bulan=MM&tahun=YYYY)
        $selectedPeriode = $request->query('periode');
        if (!$selectedPeriode && $request->filled('bulan') && $request->filled('tahun')) {
            $selectedPeriode = sprintf('%04d-%02d', (int) $request->query('tahun'), (int) $request->query('bulan'));
        }

        if (!$selectedPeriode || !preg_match('/^\d{4}-\d{2}$/', $selectedPeriode)) {
            $selectedPeriode = $now->format('Y-m');
        }

        // Jika periode pilihan di luar rentang default daftarBulan, tambahkan secara dinamis
        $existsInList = collect($daftarBulan)->contains('value', $selectedPeriode);
        if (!$existsInList) {
            try {
                $customCarbon = Carbon::createFromFormat('Y-m', $selectedPeriode)->startOfMonth();
                $daftarBulan[] = [
                    'value' => $customCarbon->format('Y-m'),
                    'bulan' => (int) $customCarbon->format('m'),
                    'tahun' => (int) $customCarbon->format('Y'),
                    'label' => $customCarbon->translatedFormat('F Y'),
                ];
                // Urutkan kembali descending
                usort($daftarBulan, fn($a, $b) => strcmp($b['value'], $a['value']));
            } catch (\Exception $e) {
                $selectedPeriode = $now->format('Y-m');
            }
        }

        $selectedCarbon = Carbon::createFromFormat('Y-m', $selectedPeriode)->startOfMonth();
        $selectedLabel = $selectedCarbon->translatedFormat('F Y');
        $startOfSelectedMonth = $selectedCarbon->copy()->startOfMonth();
        $endOfSelectedMonth = $selectedCarbon->copy()->endOfMonth();

        // -----------------------------------------------------------------
        // 3. LAPORAN KEUANGAN BULANAN - BARIS 1 (4 KOLOM)
        // -----------------------------------------------------------------
        // Transaksi pembayaran terverifikasi aktif pada bulan yang dipilih (is_historical = false)
        // Mencakup alokasi bulan SPP yang sesuai (bulan_alokasi / catatan_alokasi)
        // dan/atau tanggal transaksi kas yang jatuh di bulan terpilih
        $pembayaranBulanIni = Pembayaran::where('status', 'verified')
            ->where('is_historical', false)
            ->where(function ($q) use ($selectedPeriode, $startOfSelectedMonth, $endOfSelectedMonth) {
                $q->whereJsonContains('bulan_alokasi', $selectedPeriode)
                  ->orWhere('catatan_alokasi', 'like', "%{$selectedPeriode}%")
                  ->orWhereHas('transaksiKeuangan', function ($tx) use ($startOfSelectedMonth, $endOfSelectedMonth) {
                      $tx->where('is_historical', false)
                         ->whereBetween('tanggal_transaksi', [$startOfSelectedMonth, $endOfSelectedMonth]);
                  })
                  ->orWhere(function ($fallback) use ($startOfSelectedMonth, $endOfSelectedMonth) {
                      $fallback->whereNull('bulan_alokasi')
                               ->whereDoesntHave('transaksiKeuangan')
                               ->whereBetween('created_at', [$startOfSelectedMonth, $endOfSelectedMonth]);
                  });
            });

        // 1. Total Pemasukan SPP
        $pemasukanSppMhs = (float) (clone $pembayaranBulanIni)
            ->where(function($q) {
                $q->whereHas('tagihan', function($t) {
                    $t->whereRaw('LOWER(nama_tagihan) LIKE ?', ['%spp%']);
                })->orWhereRaw('LOWER(jenis_pembayaran) LIKE ?', ['%spp%']);
            })
            ->sum('nominal');

        $pemasukanSppInternal = (float) TransaksiKeuangan::where('jenis_transaksi', 'masuk')
            ->whereNull('pembayaran_id')
            ->where('status', 'verified')
            ->where('is_historical', false)
            ->whereRaw('LOWER(kategori) LIKE ?', ['%spp%'])
            ->whereBetween('tanggal_transaksi', [$startOfSelectedMonth, $endOfSelectedMonth])
            ->sum('nominal');

        $pemasukanSpp = $pemasukanSppMhs + $pemasukanSppInternal;

        // 2. Total Pemasukan Saldo Lain (termasuk saldo bulan sebelumnya)
        // A. Pemasukan non-SPP pada bulan tersebut (Non-SPP mhs + Transaksi kas masuk internal non-spp)
        $pemasukanNonSppMhsBulanIni = (float) (clone $pembayaranBulanIni)
            ->where(function($q) {
                $q->whereDoesntHave('tagihan', function($t) {
                    $t->whereRaw('LOWER(nama_tagihan) LIKE ?', ['%spp%']);
                })->whereRaw('LOWER(jenis_pembayaran) NOT LIKE ?', ['%spp%']);
            })
            ->sum('nominal');

        $pemasukanInternalBulanIni = (float) TransaksiKeuangan::where('jenis_transaksi', 'masuk')
            ->whereNull('pembayaran_id')
            ->where('status', 'verified')
            ->where('is_historical', false)
            ->whereRaw('LOWER(kategori) NOT LIKE ?', ['%spp%'])
            ->whereBetween('tanggal_transaksi', [$startOfSelectedMonth, $endOfSelectedMonth])
            ->sum('nominal');

        $pemasukanNonSppBulanIni = $pemasukanNonSppMhsBulanIni + $pemasukanInternalBulanIni;

        // B. Sisa saldo akumulasi sebelum bulan yang dipilih (Hanya kas aktif is_historical = false)
        $pengeluaranSebelumnya = (float) TransaksiKeuangan::where('jenis_transaksi', 'keluar')
            ->where('status', 'verified')
            ->where('is_historical', false)
            ->where('tanggal_transaksi', '<', $startOfSelectedMonth)
            ->sum('nominal');

        $pemasukanSebelumnyaMhs = (float) Pembayaran::where('status', 'verified')
            ->where('is_historical', false)
            ->where(function ($q) use ($startOfSelectedMonth, $selectedPeriode) {
                $q->whereHas('transaksiKeuangan', function ($tx) use ($startOfSelectedMonth) {
                    $tx->where('is_historical', false)
                       ->where('tanggal_transaksi', '<', $startOfSelectedMonth);
                })->orWhere(function ($sub) use ($startOfSelectedMonth, $selectedPeriode) {
                    $sub->whereDoesntHave('transaksiKeuangan')
                        ->where(function ($sub2) use ($startOfSelectedMonth, $selectedPeriode) {
                            $sub2->where('created_at', '<', $startOfSelectedMonth)
                                 ->orWhereRaw("JSON_UNQUOTE(JSON_EXTRACT(bulan_alokasi, '$[0]')) < ?", [$selectedPeriode]);
                        });
                });
            })
            ->sum('nominal');

        $pemasukanSebelumnyaInternal = (float) TransaksiKeuangan::where('jenis_transaksi', 'masuk')
            ->whereNull('pembayaran_id')
            ->where('status', 'verified')
            ->where('is_historical', false)
            ->where('tanggal_transaksi', '<', $startOfSelectedMonth)
            ->sum('nominal');

        $saldoSebelumnya = max(0, ($pemasukanSebelumnyaMhs + $pemasukanSebelumnyaInternal) - $pengeluaranSebelumnya);

        $pemasukanLain = $pemasukanNonSppBulanIni + $saldoSebelumnya;

        // 3. Total Pengeluaran pada bulan yang dipilih
        $totalPengeluaranBulanIni = (float) TransaksiKeuangan::where('jenis_transaksi', 'keluar')
            ->where('status', 'verified')
            ->where('is_historical', false)
            ->whereBetween('tanggal_transaksi', [$startOfSelectedMonth, $endOfSelectedMonth])
            ->sum('nominal');

        // 4. Total Tunggakan SPP (Saldo Minus) pada bulan tersebut (Hanya mahasiswa AKTIF & Tagihan Aktif)
        $tunggakanSpp = (float) Tagihan::where('status', '!=', 'lunas')
            ->where('is_historical', false)
            ->whereHas('user', function($u) {
                $u->where('role', 'mahasiswa')
                  ->where(function($q) {
                      $q->whereNull('status')->orWhereRaw("LOWER(status) = 'aktif'");
                  });
            })
            ->whereRaw('LOWER(nama_tagihan) LIKE ?', ['%spp%'])
            ->where(function($q) use ($startOfSelectedMonth, $endOfSelectedMonth) {
                $q->whereBetween('jatuh_tempo', [$startOfSelectedMonth, $endOfSelectedMonth])
                  ->orWhere(function($sub) use ($startOfSelectedMonth, $endOfSelectedMonth) {
                      $sub->whereNull('jatuh_tempo')
                          ->whereBetween('created_at', [$startOfSelectedMonth, $endOfSelectedMonth]);
                  });
            })
            ->sum('sisa_tagihan');

        // -----------------------------------------------------------------
        // 4. LAPORAN KEUANGAN BULANAN - BARIS 2 (TOTAL KESELURUHAN)
        // -----------------------------------------------------------------
        // Rumus: (Total Pemasukan SPP + Total Pemasukan Saldo Lain) - Total Pengeluaran
        $totalKeseluruhan = ($pemasukanSpp + $pemasukanLain) - $totalPengeluaranBulanIni;

        // -----------------------------------------------------------------
        // 5. LAPORAN KEUANGAN BULANAN - BARIS 3 (STATISTIK MAHASISWA - 3 KOLOM)
        // -----------------------------------------------------------------
        // 1. Jumlah Seluruh Mahasiswa Aktif
        $totalMahasiswaAktif = User::where('role', 'mahasiswa')
            ->where(function($q) {
                $q->whereNull('status')->orWhereRaw("LOWER(status) = 'aktif'");
            })
            ->count();

        // 2. Mahasiswa Menunggak (memiliki tagihan belum lunas pada periode bulan tersebut, hanya mahasiswa AKTIF & tagihan aktif)
        $tagihanBulanTerpilih = Tagihan::where('is_historical', false)
            ->whereHas('user', function($u) {
                $u->where('role', 'mahasiswa')
                  ->where(function($q) {
                      $q->whereNull('status')->orWhereRaw("LOWER(status) = 'aktif'");
                  });
            })
            ->where(function($q) use ($startOfSelectedMonth, $endOfSelectedMonth) {
                $q->whereBetween('jatuh_tempo', [$startOfSelectedMonth, $endOfSelectedMonth])
                  ->orWhere(function($sub) use ($startOfSelectedMonth, $endOfSelectedMonth) {
                      $sub->whereNull('jatuh_tempo')
                          ->whereBetween('created_at', [$startOfSelectedMonth, $endOfSelectedMonth]);
                  });
            });

        $mahasiswaPunyaTagihanBulanIni = (clone $tagihanBulanTerpilih)
            ->distinct('user_id')
            ->pluck('user_id')
            ->toArray();

        $mahasiswaMenunggakIds = (clone $tagihanBulanTerpilih)
            ->where('status', '!=', 'lunas')
            ->distinct('user_id')
            ->pluck('user_id')
            ->toArray();

        $mahasiswaMenunggak = count($mahasiswaMenunggakIds);
        $mahasiswaLunas = count(array_diff($mahasiswaPunyaTagihanBulanIni, $mahasiswaMenunggakIds));
        $totalMahasiswaBertagihan = count($mahasiswaPunyaTagihanBulanIni);

        // -----------------------------------------------------------------
        // 6. RIWAYAT TRANSAKSI TERKINI (Hanya Transaksi Kas Aktif)
        // -----------------------------------------------------------------
        if (TransaksiKeuangan::where('status', 'verified')->where('is_historical', false)->exists()) {
            $riwayatTerkini = TransaksiKeuangan::with(['user', 'tagihan'])
                ->where('status', 'verified')
                ->where('is_historical', false)
                ->latest('tanggal_transaksi')
                ->take(5)
                ->get();
        } else {
            $riwayatTerkini = Pembayaran::with(['user', 'tagihan'])
                ->has('tagihan')
                ->where('status', 'verified')
                ->where('is_historical', false)
                ->latest('updated_at')
                ->take(5)
                ->get();
        }

        $pembayaranPendingCount = Pembayaran::where('status', 'pending')
            ->where('is_historical', false)
            ->count();

        return view('backend.keuangan.dashboard', compact(
            'saldoAkun',
            'totalTagihan',
            'jumlahTagihan',
            'totalTagihanSpp',
            'jumlahTagihanSpp',
            'totalTagihanNonSpp',
            'jumlahTagihanNonSpp',
            'totalTransaksi',
            'pembayaranPendingCount',
            'daftarBulan',
            'selectedPeriode',
            'selectedLabel',
            'pemasukanSpp',
            'pemasukanLain',
            'saldoSebelumnya',
            'pemasukanNonSppBulanIni',
            'totalPengeluaranBulanIni',
            'tunggakanSpp',
            'totalKeseluruhan',
            'totalMahasiswaAktif',
            'totalMahasiswaBertagihan',
            'mahasiswaMenunggak',
            'mahasiswaLunas',
            'riwayatTerkini'
        ));
    }
}
