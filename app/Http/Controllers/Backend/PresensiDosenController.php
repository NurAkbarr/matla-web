<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PresensiDosen;
use App\Models\Jadwal;
use App\Models\User;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;

class PresensiDosenController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->get('bulan', date('Y-m')); // Format: YYYY-MM
        $user = Auth::user();

        $hariIndo = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu'
        ];
        $hariIni = $hariIndo[date('l')];

        $presensis = PresensiDosen::where('user_id', $user->id)
            ->where('bulan', $bulan)
            ->get();

        $jadwals = Jadwal::where('dosen_id', $user->id)->get();

        $rows = [];
        foreach ($jadwals as $jadwal) {
            // Cari data presensi yang sudah tersimpan bulan ini untuk jadwal tersebut
            $p = $presensis->where('mata_kuliah', $jadwal->mata_kuliah)
                           ->where('semester', $jadwal->semester)
                           ->first();

            $rows[] = [
                'id' => $p ? $p->id : null,
                'mata_kuliah' => $jadwal->mata_kuliah,
                'semester' => $jadwal->semester,
                'angkatan' => $jadwal->angkatan ?? '-', // Gunakan angkatan dari Jadwal
                'pekan_1' => $p ? $p->pekan_1 : '',
                'pekan_2' => $p ? $p->pekan_2 : '',
                'pekan_3' => $p ? $p->pekan_3 : '',
                'pekan_4' => $p ? $p->pekan_4 : '',
            ];
        }

        $honorPerPertemuan = Setting::get_value('honor_per_pertemuan', 75000);
        
        $totalHadir = 0;
        foreach ($rows as $row) {
            if ($row['pekan_1'] == 'Hadir') $totalHadir++;
            if ($row['pekan_2'] == 'Hadir') $totalHadir++;
            if ($row['pekan_3'] == 'Hadir') $totalHadir++;
            if ($row['pekan_4'] == 'Hadir') $totalHadir++;
        }
        
        $estimasiHonor = $totalHadir * $honorPerPertemuan;

        return view('backend.dosen.presensi.index', compact('rows', 'bulan', 'totalHadir', 'estimasiHonor', 'honorPerPertemuan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'bulan' => 'required|date_format:Y-m',
            'rows' => 'nullable|array',
            'rows.*.semester' => 'required',
            'rows.*.angkatan' => 'required',
            'rows.*.mata_kuliah' => 'required',
            'rows.*.pekan_1' => 'nullable|in:Hadir,Izin,Sakit,Alfa',
            'rows.*.pekan_2' => 'nullable|in:Hadir,Izin,Sakit,Alfa',
            'rows.*.pekan_3' => 'nullable|in:Hadir,Izin,Sakit,Alfa',
            'rows.*.pekan_4' => 'nullable|in:Hadir,Izin,Sakit,Alfa',
        ]);

        $userId = Auth::id();
        $bulan = $request->bulan;

        // Ambil daftar jadwal mengajar sah milik dosen ini untuk validasi kepemilikan baris
        $allowedJadwals = Jadwal::where('dosen_id', $userId)->get();

        // Ambil ID yang dikirim untuk hapus yang tidak ada (jika user menghapus baris)
        $submittedIds = [];

        if ($request->has('rows')) {
            foreach ($request->rows as $row) {
                $matchedJadwal = $allowedJadwals->first(function ($jadwal) use ($row) {
                    return trim((string) $jadwal->mata_kuliah) === trim((string) $row['mata_kuliah'])
                        && (string) $jadwal->semester === (string) $row['semester'];
                });

                if (!$matchedJadwal) {
                    abort(403, 'Mata kuliah tidak terdaftar pada jadwal mengajar Anda.');
                }

                // Cari apakah baris ini sudah ada, atau buat baru menggunakan data jadwal yang sah
                $presensi = PresensiDosen::updateOrCreate(
                    [
                        'user_id' => $userId,
                        'bulan' => $bulan,
                        'semester' => $matchedJadwal->semester,
                        'angkatan' => $matchedJadwal->angkatan ?? '-',
                        'mata_kuliah' => $matchedJadwal->mata_kuliah,
                    ],
                    [
                        'pekan_1' => $row['pekan_1'] ?? null,
                        'pekan_2' => $row['pekan_2'] ?? null,
                        'pekan_3' => $row['pekan_3'] ?? null,
                        'pekan_4' => $row['pekan_4'] ?? null,
                    ]
                );
                $submittedIds[] = $presensi->id;
            }
        }

        // Hapus baris yang ada di database untuk bulan ini tapi tidak disubmit (dihapus oleh user)
        PresensiDosen::where('user_id', $userId)
            ->where('bulan', $bulan)
            ->whereNotIn('id', $submittedIds)
            ->delete();

        return back()->with('success', 'Data absensi bulanan berhasil disimpan!');
    }

    public function destroy($id)
    {
        $presensi = PresensiDosen::findOrFail($id);
        
        if ($presensi->user_id !== Auth::id()) {
            abort(403);
        }

        $presensi->delete();

        return back()->with('success', 'Baris absensi berhasil dihapus!');
    }
}
