<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class FileProxyController extends Controller
{
    public function foto(string $path)
    {
        $baseDir = realpath(storage_path('app/public'));
        if ($baseDir === false) {
            abort(404);
        }
        $baseDirWithSep = rtrim($baseDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
        $fullPath = realpath($baseDirWithSep . $path);

        // Pastikan path yang diselesaikan secara absolut berada di dalam direktori storage/app/public/
        if ($fullPath === false || !str_starts_with($fullPath, $baseDirWithSep) || !is_file($fullPath)) {
            abort(404);
        }

        // Normalisasi relative path setelah realpath() agar tidak bisa di-bypass dengan ./ atau ../
        $relativePath = str_replace('\\', '/', substr($fullPath, strlen($baseDirWithSep)));

        // Security Check: Lindungi bukti pembayaran PMB dari akses publik
        if (str_starts_with($relativePath, 'pmb_payments/')) {
            $user = auth()->user();
            if (!$user || !in_array($user->role, ['super_admin', 'admin', 'dosen'], true)) {
                abort(403, 'Akses tidak sah untuk file pembayaran ini.');
            }
        }

        // Security Check: Lindungi bukti pembayaran mahasiswa & salinan kwitansi dari akses publik
        if (str_starts_with($relativePath, 'pembayaran/') || str_starts_with($relativePath, 'kwitansi/')) {
            $user = auth()->user();
            if (!$user || !in_array($user->role, ['super_admin', 'admin', 'keuangan'], true)) {
                abort(403, 'Akses tidak sah untuk file keuangan ini.');
            }
        }

        return response()->file($fullPath);
    }

    public function tugas(string $path)
    {
        $path = urldecode($path);
        if (!auth()->check()) {
            abort(403, 'Unauthorized');
        }

        $submission = AssignmentSubmission::with('assignment')->where('submitted_file_path', $path)->first();
        if (!$submission) {
            abort(404, 'Data submission tidak ditemukan.');
        }

        $user = auth()->user();
        $isAuthorized = false;

        if (in_array($user->role, ['super_admin', 'admin'], true)) {
            $isAuthorized = true;
        } elseif ($user->role === 'mahasiswa') {
            $isAuthorized = ((int) $submission->student_id === (int) $user->id);
        } elseif ($user->role === 'dosen') {
            $assignment = $submission->assignment;
            if ($assignment) {
                $isOwner = ((int) $assignment->created_by === (int) $user->id);
                $teachesCourse = $assignment->mata_kuliah_id
                    && $user->taughtSchedules()->where('mata_kuliah_id', $assignment->mata_kuliah_id)->exists();
                $isAuthorized = ($isOwner || $teachesCourse);
            }
        }

        if (!$isAuthorized) {
            abort(403, 'Akses ditolak.');
        }

        $disk = Storage::disk('google');
        if (!$disk->exists($path)) {
            abort(404, 'File tidak ditemukan di Google Drive.');
        }

        try {
            $mimeType = $disk->mimeType($path) ?: 'application/octet-stream';
            $safeFileName = str_replace(['"', "\r", "\n", '/', '\\'], '_', basename($path));

            return response($disk->get($path))
                ->header('Content-Type', $mimeType)
                ->header('Content-Disposition', 'inline; filename="' . $safeFileName . '"');
        } catch (\Exception $e) {
            Log::error('Drive download error: ' . $e->getMessage(), ['exception' => $e]);
            abort(500, 'Gagal mengunduh file dari Google Drive.');
        }
    }

    public function soal(string $path)
    {
        $path = urldecode($path);
        if (!auth()->check()) {
            abort(403, 'Unauthorized');
        }

        $assignment = Assignment::with('classGroup')->where('file_path', $path)->first();
        if (!$assignment) {
            abort(404, 'Data tugas tidak ditemukan.');
        }

        $user = auth()->user();
        $isAuthorized = false;

        if (in_array($user->role, ['super_admin', 'admin'], true)) {
            $isAuthorized = true;
        } elseif ($user->role === 'mahasiswa') {
            $isAuthorized = $assignment->classGroup
                && $assignment->classGroup->students()->where('users.id', $user->id)->exists();
        } elseif ($user->role === 'dosen') {
            $isOwner = ((int) $assignment->created_by === (int) $user->id);
            $teachesCourse = $assignment->mata_kuliah_id
                && $user->taughtSchedules()->where('mata_kuliah_id', $assignment->mata_kuliah_id)->exists();
            $isAuthorized = ($isOwner || $teachesCourse);
        }

        if (!$isAuthorized) {
            abort(403, 'Akses ditolak.');
        }

        $disk = Storage::disk('google');
        if (!$disk->exists($path)) {
            abort(404, 'File tidak ditemukan di Google Drive.');
        }

        try {
            $mimeType = $disk->mimeType($path) ?: 'application/octet-stream';
            $safeFileName = str_replace(['"', "\r", "\n", '/', '\\'], '_', basename($path));

            return response($disk->get($path))
                ->header('Content-Type', $mimeType)
                ->header('Content-Disposition', 'inline; filename="' . $safeFileName . '"');
        } catch (\Exception $e) {
            Log::error('Drive download error: ' . $e->getMessage(), ['exception' => $e]);
            abort(500, 'Gagal mengunduh file dari Google Drive.');
        }
    }
}
