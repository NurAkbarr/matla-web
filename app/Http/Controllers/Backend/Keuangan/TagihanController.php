<?php

namespace App\Http\Controllers\Backend\Keuangan;

use App\Http\Controllers\Controller;
use App\Models\Tagihan;
use App\Models\User;
use App\Models\MasterJenisTagihan;
use App\Models\MasterSemester;
use App\Models\MasterTahunAkademik;
use App\Models\Pembayaran;
use App\Models\TransaksiKeuangan;
use App\Exports\TagihanExport;
use App\Mail\TagihanReminderMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TagihanController extends Controller
{
    public function spreadsheet(Request $request)
    {
        // 1. Ekspor langsung ke format Excel (.xlsx) jika diminta via parameter
        if ($request->get('format') === 'excel') {
            return Excel::download(new TagihanExport, 'tagihan_matla_' . date('Y-m-d_His') . '.xlsx');
        }

        $sheetId = $this->resolveGoogleSheetId();
        $client = $this->resolveGoogleClient();

        // 2. Fallback aman jika Google Sheets belum dikonfigurasi:
        // Unduh Excel alih-alih melempar error banner yang mengganggu antarmuka
        if (!$sheetId || !$client) {
            Log::info('Konfigurasi Google Sheets (GOOGLE_SHEET_ID atau kredensial) belum tersedia. Dialihkan ke download Excel.');
            return Excel::download(new TagihanExport, 'tagihan_matla_' . date('Y-m-d_His') . '.xlsx');
        }

        try {
            $service = new \Google_Service_Sheets($client);

            // Get Data
            $tagihans = Tagihan::with('user')->get()->sortBy(function($t) {
                return $t->user->nim ?? '';
            });

            $values = [
                ['Username (NIM)', 'Nama Lengkap', 'Item Tagihan', 'Nominal', 'Status'] // Header
            ];

            foreach ($tagihans as $t) {
                $values[] = [
                    $t->user->nim ?? '-',
                    $t->user->name ?? 'Unknown',
                    $t->nama_tagihan,
                    $t->nominal_total,
                    strtoupper($t->status)
                ];
            }

            $body = new \Google_Service_Sheets_ValueRange([
                'values' => $values
            ]);
            $params = [
                'valueInputOption' => 'RAW'
            ];

            // 1. Clear existing data
            $clearRequest = new \Google_Service_Sheets_ClearValuesRequest();
            $service->spreadsheets_values->clear($sheetId, 'Sheet1!A:E', $clearRequest);

            // 2. Append new data
            $service->spreadsheets_values->update($sheetId, 'Sheet1!A1', $body, $params);

            // 3. Format the Sheet (Bold Header, Colors, Borders)
            $requests = [
                // Header Format (Green Background, White Bold Text)
                new \Google_Service_Sheets_Request([
                    'repeatCell' => [
                        'range' => [
                            'sheetId' => 0, // Assuming first sheet has ID 0
                            'startRowIndex' => 0,
                            'endRowIndex' => 1,
                            'startColumnIndex' => 0,
                            'endColumnIndex' => 5
                        ],
                        'cell' => [
                            'userEnteredFormat' => [
                                'backgroundColor' => [
                                    'red' => 0.0,
                                    'green' => 0.44, // #00703C approx
                                    'blue' => 0.23,
                                ],
                                'textFormat' => [
                                    'foregroundColor' => [
                                        'red' => 1.0,
                                        'green' => 1.0,
                                        'blue' => 1.0,
                                    ],
                                    'bold' => true,
                                ],
                                'horizontalAlignment' => 'CENTER'
                            ]
                        ],
                        'fields' => 'userEnteredFormat(backgroundColor,textFormat,horizontalAlignment)'
                    ]
                ]),
                // Borders for all data
                new \Google_Service_Sheets_Request([
                    'updateBorders' => [
                        'range' => [
                            'sheetId' => 0,
                            'startRowIndex' => 0,
                            'endRowIndex' => count($values),
                            'startColumnIndex' => 0,
                            'endColumnIndex' => 5
                        ],
                        'top' => ['style' => 'SOLID', 'width' => 1, 'color' => ['red' => 0, 'green' => 0, 'blue' => 0]],
                        'bottom' => ['style' => 'SOLID', 'width' => 1, 'color' => ['red' => 0, 'green' => 0, 'blue' => 0]],
                        'left' => ['style' => 'SOLID', 'width' => 1, 'color' => ['red' => 0, 'green' => 0, 'blue' => 0]],
                        'right' => ['style' => 'SOLID', 'width' => 1, 'color' => ['red' => 0, 'green' => 0, 'blue' => 0]],
                        'innerHorizontal' => ['style' => 'SOLID', 'width' => 1, 'color' => ['red' => 0, 'green' => 0, 'blue' => 0]],
                        'innerVertical' => ['style' => 'SOLID', 'width' => 1, 'color' => ['red' => 0, 'green' => 0, 'blue' => 0]],
                    ]
                ])
            ];

            $batchUpdateRequest = new \Google_Service_Sheets_BatchUpdateSpreadsheetRequest([
                'requests' => $requests
            ]);
            $service->spreadsheets->batchUpdate($sheetId, $batchUpdateRequest);

            // Redirect to the actual Google Sheet
            return redirect("https://docs.google.com/spreadsheets/d/{$sheetId}/edit");

        } catch (\Throwable $e) {
            Log::warning('Sinkronisasi Google Sheets gagal: ' . $e->getMessage() . '. Fallback ke unduhan file Excel.');
            return Excel::download(new TagihanExport, 'tagihan_matla_' . date('Y-m-d_His') . '.xlsx');
        }
    }

    /**
     * Cek apakah integrasi Google Sheets telah siap & terkonfigurasi
     */
    public function isGoogleSheetsConfigured(): bool
    {
        return $this->resolveGoogleSheetId() !== null && $this->resolveGoogleClient() !== null;
    }

    /**
     * Dapatkan Sheet ID dari konfigurasi atau .env
     */
    private function resolveGoogleSheetId(): ?string
    {
        $sheetId = config('services.google_sheets.sheet_id') ?: env('GOOGLE_SHEET_ID');

        if (!$sheetId) {
            return null;
        }

        if (preg_match('/\/d\/([a-zA-Z0-9-_]+)/', $sheetId, $matches)) {
            return $matches[1];
        }

        return trim($sheetId);
    }

    /**
     * Inisialisasi Google Client dengan Service Account atau fallback OAuth
     */
    private function resolveGoogleClient(): ?\Google_Client
    {
        try {
            $client = new \Google_Client();
            $client->setApplicationName('Matla University Tagihan');
            $client->setScopes([\Google_Service_Sheets::SPREADSHEETS]);
            $client->setAccessType('offline');

            // 1. Cek file kredensial JSON (Service Account)
            $possiblePaths = [
                config('services.google_sheets.credentials_path'),
                env('GOOGLE_SHEETS_CREDENTIALS_PATH'),
                env('GOOGLE_APPLICATION_CREDENTIALS'),
                storage_path('app/google-credentials.json'),
                storage_path('app/private/google-credentials.json'),
                storage_path('google-credentials.json'),
                base_path('google-credentials.json'),
            ];

            foreach ($possiblePaths as $path) {
                if ($path && file_exists($path) && is_readable($path)) {
                    $client->setAuthConfig($path);
                    return $client;
                }
            }

            // 2. Fallback OAuth Refresh Token jika kredensial file tidak ditemukan
            $clientId = config('services.google_sheets.client_id')
                ?: env('GOOGLE_DRIVE_KEUANGAN_CLIENT_ID')
                ?: env('GOOGLE_DRIVE_CLIENT_ID');
            $clientSecret = config('services.google_sheets.client_secret')
                ?: env('GOOGLE_DRIVE_KEUANGAN_CLIENT_SECRET')
                ?: env('GOOGLE_DRIVE_CLIENT_SECRET');
            $refreshToken = config('services.google_sheets.refresh_token')
                ?: env('GOOGLE_DRIVE_KEUANGAN_REFRESH_TOKEN')
                ?: env('GOOGLE_DRIVE_REFRESH_TOKEN');

            if ($clientId && $clientSecret && $refreshToken) {
                $client->setClientId($clientId);
                $client->setClientSecret($clientSecret);
                $client->refreshToken($refreshToken);
                return $client;
            }

            return null;
        } catch (\Throwable $e) {
            Log::warning('Inisialisasi Google Client gagal: ' . $e->getMessage());
            return null;
        }
    }

    public function index()
    {
        // For mass billing filters (hanya mahasiswa aktif)
        $mahasiswas = User::where('role', 'mahasiswa')
            ->where(function($q) {
                $q->whereNull('status')->orWhereRaw("LOWER(status) = 'aktif'");
            })
            ->orderBy('name', 'asc')
            ->get();

        $programStudis = $mahasiswas->map(function($mhs) {
            return $mhs->education['program_studi'] ?? null;
        })->filter()->unique()->sort()->values();

        $angkatans = $mahasiswas->pluck('angkatan')->filter()->unique()->sort()->values();

        // Master Jenis Tagihan
        $masterJenisTagihans = MasterJenisTagihan::orderByRaw("CASE WHEN UPPER(nama_tagihan) = 'SPP' THEN 0 ELSE 1 END")
            ->orderBy('nama_tagihan', 'asc')
            ->get();

        // Ambil periode Master Tahun Akademik & Semester yang Aktif di menu Tahun & Semester
        $activeSemesters = MasterSemester::with('tahunAkademik')
            ->where('is_active', true)
            ->whereHas('tahunAkademik', function ($q) {
                $q->where('is_active', true);
            })
            ->get();

        if ($activeSemesters->isEmpty()) {
            $activeSemesters = MasterSemester::with('tahunAkademik')->where('is_active', true)->get();
        }

        if ($activeSemesters->isEmpty()) {
            $activeTa = MasterTahunAkademik::with('semesters')->where('is_active', true)->first();
            if ($activeTa && $activeTa->semesters->isNotEmpty()) {
                $activeSemesters = $activeTa->semesters;
            }
        }

        $activePeriods = $activeSemesters->map(function ($sem) {
            $tahun = $sem->tahunAkademik->tahun ?? date('Y');
            $tipeLabel = ucfirst($sem->tipe);
            $namaSem = $sem->nama_semester;
            $daftarBulan = $sem->getDaftarBulan();

            return [
                'id' => $sem->id,
                'tahun' => $tahun,
                'tipe' => $sem->tipe,
                'nama_semester' => $namaSem,
                'label' => "{$tahun} ({$tipeLabel})",
                'months' => $daftarBulan,
            ];
        })->values();

        // Data ringkasan mahasiswa untuk estimasi real-time di UI
        $mhsSummaryList = $mahasiswas->map(function ($mhs) {
            return [
                'id' => $mhs->id,
                'prodi' => $mhs->education['program_studi'] ?? '',
                'angkatan' => (string)($mhs->angkatan ?? ''),
            ];
        })->values();

        // Riwayat tagihan terakhir dengan Laravel Pagination (default 25 per halaman)
        $perPage = (int) request('per_page', 25);
        if (!in_array($perPage, [10, 15, 25, 50, 100])) {
            $perPage = 25;
        }

        $query = Tagihan::with('user')->latest();

        if ($search = trim((string)(request('search') ?: request('q')))) {
            $query->where(function($q) use ($search) {
                $q->where('nama_tagihan', 'like', "%{$search}%")
                  ->orWhereHas('user', function($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('nim', 'like', "%{$search}%");
                  });
            });
        }

        $recentTagihans = $query->paginate($perPage)->withQueryString();
        $riwayatTagihans = $recentTagihans;

        // Get Massal groups
        $massalGroups = Tagihan::selectRaw('nama_tagihan, sum(nominal_total) as total_nominal, count(id) as total_mhs, min(jatuh_tempo) as jatuh_tempo, max(jenis_tagihan) as jenis_tagihan')
            ->groupBy('nama_tagihan')
            ->orderByRaw('MAX(created_at) DESC')
            ->get();

        $isGoogleSheetsConfigured = $this->isGoogleSheetsConfigured();

        return view('backend.keuangan.tagihan.index', compact(
            'programStudis', 
            'angkatans', 
            'mahasiswas', 
            'recentTagihans', 
            'riwayatTagihans',
            'massalGroups', 
            'masterJenisTagihans',
            'activePeriods',
            'mhsSummaryList',
            'isGoogleSheetsConfigured'
        ));
    }

    public function storeMass(Request $request)
    {
        $isSpp = stripos($request->nama_tagihan, 'spp') !== false;
        if (!$isSpp) {
            $masterJenis = MasterJenisTagihan::where('nama_tagihan', $request->nama_tagihan)->first();
            if ($masterJenis && $masterJenis->tipe_nominal === 'otomatis_spp') {
                $isSpp = true;
            }
        }

        $request->validate([
            'program_studi' => 'nullable|string',
            'angkatan' => 'nullable|string',
            'periode_id' => 'required|exists:master_semester,id',
            'nama_tagihan' => 'required|string|max:255',
            'nominal_total' => $isSpp ? 'nullable|numeric|min:0' : 'required|numeric|min:0',
            'jatuh_tempo' => 'nullable|date',
            'jenis_tagihan' => 'required|in:lunas,cicilan',
            'keterangan' => 'nullable|string|max:500',
        ], [
            'periode_id.required' => 'Periode semester aktif wajib dipilih di Kolom 3.',
            'nama_tagihan.required' => 'Jenis tagihan / bulan SPP wajib dipilih di Kolom 4.',
            'nominal_total.required' => 'Nominal tagihan wajib diisi untuk jenis tagihan non-SPP.',
            'nominal_total.numeric' => 'Nominal tagihan harus berupa angka.',
            'nominal_total.min' => 'Nominal tagihan tidak boleh bernilai negatif.',
        ]);

        $semester = MasterSemester::with('tahunAkademik')->find($request->periode_id);
        $daftarBulan = $semester ? $semester->getDaftarBulan() : [];
        $targetMonthNum = null;
        $targetYearNum = null;

        // Cari nomor bulan & tahun kalender dari periode terpilih
        foreach ($daftarBulan as $b) {
            if (strcasecmp('SPP ' . $b['nama'], $request->nama_tagihan) === 0 || strcasecmp($b['nama'], $request->nama_tagihan) === 0) {
                $targetMonthNum = (int)$b['num'];
                $targetYearNum = (int)$b['year'];
                break;
            }
        }

        if (!$targetMonthNum) {
            $info = Tagihan::extractMonthAndYear($request->nama_tagihan, $request->jatuh_tempo);
            $targetMonthNum = $info['month'];
            $targetYearNum = $info['year'];
        }

        // Tentukan jatuh tempo: jika tidak diisi dan merupakan SPP bulanan, otomatis tanggal 10 bulan tersebut
        $jatuhTempo = $request->jatuh_tempo;
        if (empty($jatuhTempo) && $targetMonthNum && $targetYearNum) {
            $jatuhTempo = sprintf('%04d-%02d-10', $targetYearNum, $targetMonthNum);
        }

        // Keterangan khusus (Kolom 5)
        $keteranganInput = trim($request->input('keterangan', ''));
        $keteranganTagihan = $keteranganInput !== '' ? $keteranganInput : 'Tagihan Massal';

        // HANYA mahasiswa aktif yang diikutsertakan dalam pembuatan tagihan massal
        $query = User::where('role', 'mahasiswa')
            ->where(function($q) {
                $q->whereNull('status')->orWhereRaw("LOWER(status) = 'aktif'");
            });

        if ($request->filled('angkatan')) {
            $query->where('angkatan', $request->angkatan);
        }

        if ($request->filled('program_studi')) {
            $prodi = $request->program_studi;
            $query->where(function($q) use ($prodi) {
                $q->where('education->program_studi', $prodi);
            });
        }

        $mahasiswas = $query->get();
        $count = 0;
        $skippedDuplicate = 0;
        $skippedAlreadyPaid = 0;
        $createdPairs = [];
        $shouldSendEmail = $request->boolean('send_email');
        $emailSentCount = 0;
        $emailLastError = null;
        $isLogDriver = config('mail.default') === 'log';

        // Fase 1: Simpan seluruh tagihan ke database terlebih dahulu agar tidak pernah terpotong timeout SMTP
        foreach ($mahasiswas as $mhs) {
            // Anti-double billing validation: periksa apakah mahasiswa sudah memiliki tagihan pada jenis/periode & tahun yang sama
            $duplicate = Tagihan::findDuplicate($mhs->id, $request->nama_tagihan, $jatuhTempo);
            if ($duplicate) {
                $skippedDuplicate++;
                continue;
            }

            if ($isSpp && $targetMonthNum && Tagihan::hasVerifiedPaymentForMonth($mhs->id, $targetMonthNum, $targetYearNum)) {
                $skippedAlreadyPaid++;
                continue;
            }

            // Untuk tagihan SPP, otomatis gunakan nominal_spp masing-masing mahasiswa (fallback Rp 300.000)
            if ($isSpp) {
                $nominal = ($mhs->nominal_spp !== null && (float)$mhs->nominal_spp > 0)
                    ? (float)$mhs->nominal_spp
                    : 300000;
            } else {
                $nominal = (float)$request->nominal_total;
            }

            $tagihan = Tagihan::create([
                'user_id' => $mhs->id,
                'nama_tagihan' => $request->nama_tagihan,
                'nominal_total' => $nominal,
                'sisa_tagihan' => $nominal,
                'status' => 'belum lunas',
                'jatuh_tempo' => $jatuhTempo,
                'keterangan' => $keteranganTagihan,
                'jenis_tagihan' => $request->jenis_tagihan ?? 'lunas',
            ]);
            $count++;
            $createdPairs[] = ['tagihan' => $tagihan, 'mhs' => $mhs];
        }

        // Fase 2: Kirim email reminder setelah seluruh tagihan tersimpan aman di database
        if ($shouldSendEmail && !empty($createdPairs)) {
            @set_time_limit(300);
            foreach ($createdPairs as $pair) {
                $mhs = $pair['mhs'];
                $tagihan = $pair['tagihan'];
                if (!empty($mhs->email) && filter_var($mhs->email, FILTER_VALIDATE_EMAIL)) {
                    try {
                        Mail::to($mhs->email)->send(new TagihanReminderMail($tagihan, $mhs));
                        $emailSentCount++;
                    } catch (\Throwable $e) {
                        $emailLastError = $e->getMessage();
                        Log::warning("Gagal mengirim email reminder tagihan massal ke {$mhs->email}: " . $e->getMessage());
                    }
                }
            }
        }

        $skipped = $skippedDuplicate + $skippedAlreadyPaid;
        $skipDetails = [];
        if ($skippedDuplicate > 0) {
            $skipDetails[] = "{$skippedDuplicate} sudah memiliki tagihan periode ini";
        }
        if ($skippedAlreadyPaid > 0) {
            $skipDetails[] = "{$skippedAlreadyPaid} sudah memiliki pembayaran terverifikasi bulan ini";
        }
        $skipDetailText = !empty($skipDetails) ? ' (' . implode(', ', $skipDetails) . ')' : '';

        if ($count > 0 && $skipped > 0) {
            $msg = "Berhasil membuat tagihan massal '{$request->nama_tagihan}' untuk {$count} mahasiswa. {$skipped} mahasiswa dilewati{$skipDetailText}.";
        } elseif ($count > 0) {
            $msg = "Berhasil membuat tagihan massal '{$request->nama_tagihan}' untuk {$count} mahasiswa.";
        } else {
            $msg = "Tidak ada tagihan baru yang dibuat. Sebanyak {$skipped} mahasiswa dilewati{$skipDetailText}.";
        }

        if ($isSpp && $count > 0) {
            $msg .= " (Nominal SPP otomatis ditarik dari tarif masing-masing mahasiswa).";
        }
        if ($shouldSendEmail && $count > 0) {
            if ($isLogDriver) {
                $msg .= " [PERHATIAN]: Email hanya dicatat ke file log server (storage/logs/laravel.log) karena MAIL_MAILER di .env masih bernilai 'log'. Email belum terkirim ke Gmail mahasiswa sampai konfigurasi SMTP diaktifkan.";
            } elseif ($emailSentCount > 0) {
                $msg .= " Sebanyak {$emailSentCount} email notifikasi reminder berhasil dikirim.";
                if ($emailLastError) {
                    $msg .= " (Namun ada beberapa email gagal: {$emailLastError}).";
                }
            } else {
                $msg .= " Namun email gagal terkirim" . ($emailLastError ? ": " . $emailLastError : " (periksa koneksi SMTP di file .env).");
            }
        }

        return back()->with('success', $msg);
    }

    public function storePersonal(Request $request)
    {
        $masterJenis = MasterJenisTagihan::where('nama_tagihan', $request->nama_tagihan)->first();
        $isSpp = ($masterJenis && $masterJenis->tipe_nominal === 'otomatis_spp')
            || strtoupper(trim($request->nama_tagihan)) === 'SPP'
            || stripos($request->nama_tagihan, 'spp') !== false;

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'nama_tagihan' => 'required|string|max:255',
            'nominal_total' => $isSpp ? 'nullable|numeric|min:0' : 'required|numeric|min:0',
            'jatuh_tempo' => 'nullable|date',
            'keterangan' => 'nullable|string',
            'jenis_tagihan' => 'required|in:lunas,cicilan',
        ], [
            'user_id.required' => 'Mahasiswa wajib dipilih.',
            'nama_tagihan.required' => 'Nama tagihan wajib dipilih atau diisi.',
            'nominal_total.required' => 'Nominal tagihan wajib diisi untuk jenis tagihan non-SPP.',
        ]);

        $user = User::findOrFail($request->user_id);

        // Anti-double billing validation: periksa apakah mahasiswa sudah memiliki tagihan pada jenis/periode yang sama
        $duplicate = Tagihan::findDuplicate($request->user_id, $request->nama_tagihan, $request->jatuh_tempo);

        if ($duplicate) {
            $statusLabel = ucfirst($duplicate->status);
            return back()->with('error', "Gagal membuat tagihan: Mahasiswa ini sudah memiliki tagihan untuk periode yang sama (Nama: '{$duplicate->nama_tagihan}', Status: {$statusLabel}). Tagihan dilewati untuk mencegah duplikasi (anti-double billing).")->withInput();
        }

        if ($isSpp) {
            $info = Tagihan::extractMonthAndYear($request->nama_tagihan, $request->jatuh_tempo);
            if ($info['month'] && Tagihan::hasVerifiedPaymentForMonth($request->user_id, $info['month'], $info['year'])) {
                return back()->with('error', "Gagal membuat tagihan: Mahasiswa ini sudah memiliki pembayaran SPP terverifikasi lunas untuk periode bulan tersebut. Tagihan dilewati untuk mencegah duplikasi (anti-double billing).")->withInput();
            }
        }

        if ($isSpp) {
            $nominal = ($user->nominal_spp !== null && (float)$user->nominal_spp > 0)
                ? (float)$user->nominal_spp
                : ((float)$request->nominal_total > 0 ? (float)$request->nominal_total : 300000);
        } else {
            $nominal = (float)$request->nominal_total;
        }

        $tagihan = Tagihan::create([
            'user_id' => $request->user_id,
            'nama_tagihan' => $request->nama_tagihan,
            'nominal_total' => $nominal,
            'sisa_tagihan' => $nominal,
            'status' => 'belum lunas',
            'jatuh_tempo' => $request->jatuh_tempo,
            'keterangan' => $request->keterangan ?? 'Tagihan Personal',
            'jenis_tagihan' => $request->jenis_tagihan,
        ]);

        $msg = 'Berhasil membuat tagihan personal.';
        if ($request->boolean('send_email')) {
            if (empty($user->email) || !filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
                $msg .= " (Peringatan: Mahasiswa ini belum memiliki alamat email yang valid, sehingga email reminder tidak dikirim).";
            } else {
                $isLogDriver = config('mail.default') === 'log';
                try {
                    Mail::to($user->email)->send(new TagihanReminderMail($tagihan, $user));
                    if ($isLogDriver) {
                        $msg .= " [PERHATIAN]: Email reminder hanya tersimpan di log server (storage/logs/laravel.log) karena MAIL_MAILER di .env masih 'log'. Atur SMTP di file .env agar terkirim ke Gmail.";
                    } else {
                        $msg .= " Email notifikasi reminder berhasil dikirim ke {$user->email}.";
                    }
                } catch (\Throwable $e) {
                    Log::warning("Gagal mengirim email reminder tagihan personal ke {$user->email}: " . $e->getMessage());
                    $msg .= " (Namun gagal mengirim email reminder ke {$user->email}: " . $e->getMessage() . ").";
                }
            }
        }

        return back()->with('success', $msg);
    }

    public function resendReminder($id)
    {
        $tagihan = Tagihan::with('user')->findOrFail($id);
        $user = $tagihan->user;

        if (!$user || empty($user->email) || !filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
            return back()->with('error', "Gagal: Mahasiswa tidak memiliki alamat email yang valid.");
        }

        $isLogDriver = config('mail.default') === 'log';

        try {
            Mail::to($user->email)->send(new TagihanReminderMail($tagihan, $user));
            if ($isLogDriver) {
                return back()->with('warning', "Email reminder tagihan '{$tagihan->nama_tagihan}' berhasil dicatat ke log server (Catatan: Pengiriman nyata ke Gmail mahasiswa memerlukan konfigurasi SMTP di file .env. Saat ini MAIL_MAILER masih bernilai 'log').");
            }
            return back()->with('success', "Email reminder tagihan '{$tagihan->nama_tagihan}' berhasil dikirim ulang ke {$user->email}.");
        } catch (\Throwable $e) {
            Log::warning("Gagal mengirim ulang email reminder tagihan ke {$user->email}: " . $e->getMessage());
            return back()->with('error', "Gagal mengirim email reminder: " . $e->getMessage());
        }
    }

    public function updatePersonal(Request $request, $id)
    {
        $request->validate([
            'nama_tagihan' => 'required|string|max:255',
            'nominal_total' => 'required|numeric|min:0',
            'jatuh_tempo' => 'nullable|date',
            'keterangan' => 'nullable|string',
            'jenis_tagihan' => 'required|in:lunas,cicilan',
        ]);

        $tagihan = Tagihan::findOrFail($id);

        // Anti-double billing validation saat mengubah nama atau jatuh tempo
        if ($request->nama_tagihan !== $tagihan->nama_tagihan || $request->jatuh_tempo !== $tagihan->jatuh_tempo) {
            $duplicate = Tagihan::findDuplicate($tagihan->user_id, $request->nama_tagihan, $request->jatuh_tempo, $tagihan->id);
            if ($duplicate) {
                return back()->with('error', "Gagal mengubah tagihan: Mahasiswa ini sudah memiliki tagihan lain untuk periode yang sama ('{$duplicate->nama_tagihan}').")->withInput();
            }
        }
        
        // Cek jika tagihan sudah dibayar (sisa_tagihan < nominal_total)
        // Kita mungkin tidak ingin admin mengubah nominal secara drastis,
        // tapi jika admin tetap mau mengubah, kita sesuaikan sisa_tagihan
        $selisih = $request->nominal_total - $tagihan->nominal_total;
        $sisaBaru = $tagihan->sisa_tagihan + $selisih;
        
        // Cegah sisa_tagihan minus
        if ($sisaBaru < 0) $sisaBaru = 0;

        $tagihan->update([
            'nama_tagihan' => $request->nama_tagihan,
            'nominal_total' => $request->nominal_total,
            'sisa_tagihan' => $sisaBaru,
            'jatuh_tempo' => $request->jatuh_tempo,
            'keterangan' => $request->keterangan,
            'jenis_tagihan' => $request->jenis_tagihan,
        ]);

        return back()->with('success', 'Berhasil mengubah tagihan personal.');
    }

    public function updateMassal(Request $request)
    {
        $request->validate([
            'old_nama_tagihan' => 'required|string',
            'nama_tagihan' => 'required|string|max:255',
            'nominal_total' => 'required|numeric|min:0',
            'jatuh_tempo' => 'nullable|date',
            'jenis_tagihan' => 'required|in:lunas,cicilan',
        ]);

        $tagihans = Tagihan::where('nama_tagihan', $request->old_nama_tagihan)->get();
        $updated = 0;

        foreach ($tagihans as $tagihan) {
            $selisih = $request->nominal_total - $tagihan->nominal_total;
            $sisaBaru = $tagihan->sisa_tagihan + $selisih;
            if ($sisaBaru < 0) $sisaBaru = 0;

            $tagihan->update([
                'nama_tagihan' => $request->nama_tagihan,
                'nominal_total' => $request->nominal_total,
                'sisa_tagihan' => $sisaBaru,
                'jatuh_tempo' => $request->jatuh_tempo,
                'jenis_tagihan' => $request->jenis_tagihan,
            ]);
            $updated++;
        }

        return back()->with('success', "Berhasil mengubah {$updated} data tagihan massal.");
    }

    public function destroyMassal(Request $request)
    {
        $request->validate([
            'nama_tagihan' => 'required|string'
        ]);

        $tagihans = Tagihan::where('nama_tagihan', $request->nama_tagihan)->get();
        if ($tagihans->isEmpty()) {
            return redirect()->route('backend.keuangan.tagihan.index')
                ->with('warning', 'Data tagihan massal tidak ditemukan atau sudah dihapus sebelumnya.');
        }

        try {
            $deleted = 0;
            DB::transaction(function () use ($tagihans, &$deleted) {
                foreach ($tagihans as $tagihan) {
                    $pembayaranIds = Pembayaran::where('tagihan_id', $tagihan->id)->pluck('id')->all();

                    if (!empty($pembayaranIds)) {
                        TransaksiKeuangan::where(function ($q) use ($tagihan, $pembayaranIds) {
                            $q->where('tagihan_id', $tagihan->id)
                              ->orWhereIn('pembayaran_id', $pembayaranIds);
                        })->delete();
                    } else {
                        TransaksiKeuangan::where('tagihan_id', $tagihan->id)->delete();
                    }

                    Pembayaran::where('tagihan_id', $tagihan->id)->delete();
                    $tagihan->delete();
                    $deleted++;
                }
            });

            return redirect()->route('backend.keuangan.tagihan.index')
                ->with('success', "Berhasil menghapus {$deleted} data tagihan massal beserta riwayat transaksi terkait secara permanen.");
        } catch (\Throwable $e) {
            Log::error("Gagal menghapus tagihan massal: " . $e->getMessage(), ['exception' => $e]);

            return redirect()->route('backend.keuangan.tagihan.index')
                ->with('error', 'Gagal menghapus tagihan massal: ' . $e->getMessage());
        }
    }

    public function destroyBulk(Request $request)
    {
        $ids = $request->input('ids', []);
        if (is_string($ids)) {
            $ids = explode(',', $ids);
        }
        $ids = array_values(array_filter(array_map('intval', (array) $ids)));

        if (empty($ids)) {
            return redirect()->route('backend.keuangan.tagihan.index')
                ->with('warning', 'Pilih minimal satu data tagihan untuk dihapus.');
        }

        $tagihans = Tagihan::whereIn('id', $ids)->get();
        if ($tagihans->isEmpty()) {
            return redirect()->route('backend.keuangan.tagihan.index')
                ->with('warning', 'Data tagihan yang dipilih tidak ditemukan atau sudah dihapus sebelumnya.');
        }

        try {
            $deleted = 0;
            DB::transaction(function () use ($tagihans, &$deleted) {
                foreach ($tagihans as $tagihan) {
                    $pembayaranIds = Pembayaran::where('tagihan_id', $tagihan->id)->pluck('id')->all();

                    if (!empty($pembayaranIds)) {
                        TransaksiKeuangan::where(function ($q) use ($tagihan, $pembayaranIds) {
                            $q->where('tagihan_id', $tagihan->id)
                              ->orWhereIn('pembayaran_id', $pembayaranIds);
                        })->delete();
                    } else {
                        TransaksiKeuangan::where('tagihan_id', $tagihan->id)->delete();
                    }

                    Pembayaran::where('tagihan_id', $tagihan->id)->delete();
                    $tagihan->delete();
                    $deleted++;
                }
            });

            return redirect()->route('backend.keuangan.tagihan.index')
                ->with('success', "Berhasil menghapus {$deleted} data tagihan terpilih secara permanen.");
        } catch (\Throwable $e) {
            Log::error("Gagal menghapus tagihan terpilih (bulk): " . $e->getMessage(), [
                'ids' => $ids,
                'exception' => $e
            ]);

            return redirect()->route('backend.keuangan.tagihan.index')
                ->with('error', 'Gagal menghapus tagihan terpilih: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $tagihan = Tagihan::find($id);

        if (!$tagihan) {
            return redirect()->route('backend.keuangan.tagihan.index')
                ->with('warning', 'Data tagihan tidak ditemukan atau sudah dihapus sebelumnya.');
        }

        try {
            DB::transaction(function () use ($tagihan) {
                $pembayaranIds = Pembayaran::where('tagihan_id', $tagihan->id)->pluck('id')->all();

                // Bersihkan transaksi keuangan yang terkait dengan tagihan ini atau pembayarannya
                if (!empty($pembayaranIds)) {
                    TransaksiKeuangan::where(function ($q) use ($tagihan, $pembayaranIds) {
                        $q->where('tagihan_id', $tagihan->id)
                          ->orWhereIn('pembayaran_id', $pembayaranIds);
                    })->delete();
                } else {
                    TransaksiKeuangan::where('tagihan_id', $tagihan->id)->delete();
                }

                // Bersihkan pembayaran terkait tagihan ini
                Pembayaran::where('tagihan_id', $tagihan->id)->delete();

                // Hapus data tagihan secara permanen
                $tagihan->delete();
            });

            return redirect()->route('backend.keuangan.tagihan.index')
                ->with('success', 'Tagihan dan riwayat transaksi terkait berhasil dihapus secara permanen.');
        } catch (\Throwable $e) {
            Log::error("Gagal menghapus tagihan ID {$id}: " . $e->getMessage(), [
                'exception' => $e
            ]);

            return redirect()->route('backend.keuangan.tagihan.index')
                ->with('error', 'Gagal menghapus tagihan: ' . $e->getMessage());
        }
    }

    // =========================================================================
    // MASTER CRUD: JENIS TAGIHAN
    // =========================================================================

    public function storeJenis(Request $request)
    {
        $request->validate([
            'nama_tagihan' => 'required|string|max:100|unique:master_jenis_tagihan,nama_tagihan',
            'tipe_nominal' => 'nullable|in:otomatis_spp,manual',
            'nominal_default' => 'nullable|numeric|min:0',
        ], [
            'nama_tagihan.required' => 'Nama tagihan wajib diisi.',
            'nama_tagihan.unique' => 'Nama tagihan tersebut sudah terdaftar.',
            'nominal_default.numeric' => 'Nominal default harus berupa angka.',
            'nominal_default.min' => 'Nominal default tidak boleh negatif.',
        ]);

        $tipe = $request->input('tipe_nominal', 'manual');
        $nominal = ($tipe === 'otomatis_spp') ? null : $request->nominal_default;

        MasterJenisTagihan::create([
            'nama_tagihan' => trim($request->nama_tagihan),
            'tipe_nominal' => $tipe,
            'nominal_default' => $nominal,
        ]);

        return back()->with('success', 'Jenis tagihan baru berhasil ditambahkan.');
    }

    public function updateJenis(Request $request, $id)
    {
        $jenis = MasterJenisTagihan::findOrFail($id);

        $request->validate([
            'nama_tagihan' => 'required|string|max:100|unique:master_jenis_tagihan,nama_tagihan,' . $id,
            'tipe_nominal' => 'nullable|in:otomatis_spp,manual',
            'nominal_default' => 'nullable|numeric|min:0',
        ], [
            'nama_tagihan.required' => 'Nama tagihan wajib diisi.',
            'nama_tagihan.unique' => 'Nama tagihan tersebut sudah terdaftar.',
            'nominal_default.numeric' => 'Nominal default harus berupa angka.',
            'nominal_default.min' => 'Nominal default tidak boleh negatif.',
        ]);

        $isSpp = strtoupper(trim($jenis->nama_tagihan)) === 'SPP' || $jenis->tipe_nominal === 'otomatis_spp';
        $tipe = $isSpp ? 'otomatis_spp' : $request->input('tipe_nominal', 'manual');
        $nominal = ($tipe === 'otomatis_spp') ? null : $request->nominal_default;

        $jenis->update([
            'nama_tagihan' => trim($request->nama_tagihan),
            'tipe_nominal' => $tipe,
            'nominal_default' => $nominal,
        ]);

        return back()->with('success', 'Jenis tagihan berhasil diperbarui.');
    }

    public function destroyJenis($id)
    {
        $jenis = MasterJenisTagihan::findOrFail($id);

        if (strtoupper(trim($jenis->nama_tagihan)) === 'SPP' || $jenis->tipe_nominal === 'otomatis_spp') {
            return back()->with('error', 'Jenis tagihan SPP adalah komponen utama sistem dan dilindungi sehingga tidak dapat dihapus.');
        }

        $jenis->delete();

        return back()->with('success', "Jenis tagihan '{$jenis->nama_tagihan}' berhasil dihapus.");
    }
}
