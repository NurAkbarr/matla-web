<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\PmbRegistration;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PmbRegistrationExport;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminPmbController extends Controller
{
    public function index(Request $request)
    {
        $query = PmbRegistration::query();

        // Filter by Status
        if ($request->filled('status')) {
            $query->where('status', trim($request->status));
        }

        // Filter by Program Studi
        if ($request->filled('prodi')) {
            $query->where('study_program', $request->prodi);
        }

        $registrations = $query->latest()->paginate(10)->withQueryString();
        $activePrograms = ProgramStudi::where('is_active', 1)->orderBy('urutan')->get();

        return view('backend.admin.pmb.index', compact('registrations', 'activePrograms'));
    }

    public function exportExcel(Request $request)
    {
        $status = $request->status;
        $prodi = $request->prodi;
        
        $fileName = 'Pendaftar_PMB_' . date('Y-m-d_H-i') . '.xlsx';
        
        return Excel::download(new PmbRegistrationExport($status, $prodi), $fileName);
    }

    public function exportPdf(Request $request)
    {
        $query = PmbRegistration::query();

        if ($request->filled('status')) {
            $query->where('status', trim($request->status));
        }

        if ($request->filled('prodi')) {
            $query->where('study_program', $request->prodi);
        }

        $registrations = $query->latest()->get();
        $status = $request->status;
        $prodi = $request->prodi;

        $pdf = Pdf::loadView('backend.admin.pmb.export-pdf', compact('registrations', 'status', 'prodi'))
                  ->setPaper('a4', 'landscape');

        return $pdf->download('Laporan_PMB_' . date('Y-m-d_H-i') . '.pdf');
    }

    public function show(PmbRegistration $registration)
    {
        return view('backend.admin.pmb.show', compact('registration'));
    }

    public function updateStatus(Request $request, PmbRegistration $registration)
    {
        $request->validate([
            'status' => 'required|in:pending,verified,rejected,accepted',
            'admin_notes' => 'nullable|string'
        ]);

        $previousStatus = $registration->status;

        $registration->update([
            'status' => $request->status,
            'admin_notes' => $request->admin_notes
        ]);

        $message = 'Status pendaftar berhasil diperbarui.';
        $initialPassword = null;

        // Otomatis generate akun mahasiswa jika diterima
        if ($request->status === 'accepted') {
            $userExists = User::where('email', $registration->email)->exists();

            if (!$userExists) {
                try {
                    $initialPassword = \Illuminate\Support\Str::password(12, true, true, false, false);
                    User::create([
                        'name' => $registration->full_name,
                        'email' => $registration->email,
                        'password' => Hash::make($initialPassword),
                        'role' => 'mahasiswa',
                        'status' => 'AKTIF',
                        'phone' => $registration->whatsapp_number,
                        'address' => $registration->address,
                        'angkatan' => date('Y'),
                        'semester' => 1,
                    ]);
                    $message = "Status berhasil diperbarui & Akun Mahasiswa otomatis dibuat (Password acak awal: {$initialPassword})";
                } catch (\Exception $e) {
                    return redirect()->back()->with('error', 'Status diperbarui, tapi gagal membuat akun mahasiswa otomatis: ' . $e->getMessage());
                }
            }

            // Kirim email pemberitahuan teks biasa saat pendaftar baru disetujui (accepted)
            if ($previousStatus !== 'accepted' && !empty($registration->email)) {
                try {
                    $waGroup = \App\Http\Controllers\PmbRegistrationController::resolveWaGroup($registration);

                    \Illuminate\Support\Facades\Mail::to($registration->email)->send(
                        new \App\Mail\PmbAcceptedMail($registration, $initialPassword, $waGroup['label'], $waGroup['url'])
                    );
                    $message .= ' Email pemberitahuan penerimaan juga telah dikirim ke pendaftar.';
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::error('Gagal mengirim email penerimaan PMB: ' . $e->getMessage(), [
                        'registration_code' => $registration->registration_code,
                    ]);
                    $message .= ' (Catatan: email pemberitahuan gagal terkirim, cek Error Log.)';
                }
            }
        }

        return redirect()->back()->with('success', $message);
    }

    public function generateStudent(PmbRegistration $registration)
    {
        if ($registration->status !== 'accepted') {
            return redirect()->back()->with('error', 'Akun mahasiswa hanya bisa dibuat untuk pendaftar yang sudah Diterima.');
        }

        // Check if user already exists
        $userExists = User::where('email', $registration->email)->exists();
        if ($userExists) {
            return redirect()->back()->with('error', 'Gagal! Email ini sudah terdaftar sebagai pengguna/mahasiswa di sistem.');
        }

        try {
            DB::beginTransaction();

            $initialPassword = \Illuminate\Support\Str::password(12, true, true, false, false);

            // Create User Account
            $user = User::create([
                'name' => $registration->full_name,
                'email' => $registration->email,
                'password' => Hash::make($initialPassword),
                'role' => 'mahasiswa',
                'status' => 'AKTIF',
                'phone' => $registration->whatsapp_number,
                'address' => $registration->address,
                'angkatan' => date('Y'),
                'semester' => 1,
            ]);

            // Track that this registration has been migrated (optional, but good for UI)
            // For now we just use the email check, but we could add a column if needed.

            DB::commit();

            return redirect()->back()->with('success', "Akun Mahasiswa berhasil dibuat! Mahasiswa bisa login dengan email mereka dan password acak awal: {$initialPassword}");

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan saat membuat akun: ' . $e->getMessage());
        }
    }

    public function destroy(PmbRegistration $registration)
    {
        // Only super_admin can delete
        if (auth()->user()->role !== 'super_admin') {
            return redirect()->back()->with('error', 'Akses ditolak! Hanya Super Admin yang diizinkan untuk menghapus data pendaftaran.');
        }

        try {
            $registration->delete(); // This will perform a soft delete

            return redirect()->route('backend.admin.pmb.registrations.index')
                           ->with('success', 'Data pendaftaran ' . $registration->registration_code . ' berhasil dipindahkan ke tempat sampah (Soft Delete).');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menghapus data: ' . $e->getMessage());
        }
    }

    public function trash()
    {
        if (auth()->user()->role !== 'super_admin') {
            return redirect()->back()->with('error', 'Akses ditolak!');
        }

        $registrations = PmbRegistration::onlyTrashed()->latest()->paginate(10);
        return view('backend.admin.pmb.trash', compact('registrations'));
    }

    public function restore($id)
    {
        if (auth()->user()->role !== 'super_admin') {
            return redirect()->back()->with('error', 'Akses ditolak!');
        }

        try {
            $registration = PmbRegistration::withTrashed()->findOrFail($id);
            $registration->restore();

            return redirect()->route('backend.admin.pmb.registrations.trash')
                           ->with('success', 'Data pendaftaran ' . $registration->registration_code . ' berhasil dipulihkan.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memulihkan data: ' . $e->getMessage());
        }
    }

    public function forceDelete($id)
    {
        if (auth()->user()->role !== 'super_admin') {
            return redirect()->back()->with('error', 'Akses ditolak!');
        }

        try {
            $registration = PmbRegistration::withTrashed()->findOrFail($id);
            $registrationCode = $registration->registration_code;
            $registration->forceDelete();

            return redirect()->route('backend.admin.pmb.registrations.trash')
                           ->with('success', 'Data pendaftaran ' . $registrationCode . ' telah dihapus secara permanen dari sistem.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus permanen data: ' . $e->getMessage());
        }
    }
}
