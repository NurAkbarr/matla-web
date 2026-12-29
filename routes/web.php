<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\InformasiController;
use App\Http\Controllers\PmbController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\ProgramStudiController;
use App\Http\Controllers\Backend\AffiliateController;
use App\Http\Controllers\Backend\ClassGroupController;

Route::get('/', function () {
    $pmb_end_date = \App\Models\Setting::get_value('pmb_end_date', date('Y-m-d\TH:i:s', strtotime('+30 days')));
    
    // Auto turn off popup if PMB ended
    if (strtotime($pmb_end_date) < time()) {
        if (\App\Models\Setting::get_value('pmb_auto_off_handled', '0') == '0') {
            \App\Models\Setting::set_value('show_brosur_popup', '0', 'boolean');
            \App\Models\Setting::set_value('pmb_auto_off_handled', '1', 'boolean');
        }
    }

    $brosurs = \App\Models\BrosurPmb::orderBy('order')->get();
    
    // Safety check agar tidak crash kalau belum migrate
    try {
        $quickInfos = \App\Models\QuickInfo::where('is_active', true)->orderBy('order', 'asc')->get();
        $instagramPosts = \App\Models\InstagramPost::where('is_active', true)->orderBy('order', 'asc')->take(9)->get();
        $featuredQuiz = \App\Models\PromoQuiz::getLandingFeatured();
    } catch (\Exception $e) {
        $quickInfos = collect();
        $instagramPosts = collect();
        $featuredQuiz = null;
    }

    return view('welcome', compact('brosurs', 'quickInfos', 'instagramPosts', 'featuredQuiz'));
});

// Authentication
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:login');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Google OAuth Routes
Route::get('/auth/google', [App\Http\Controllers\Auth\GoogleController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [App\Http\Controllers\Auth\GoogleController::class, 'handleGoogleCallback']);



Route::get('/pmb', [PmbController::class, 'index'])->name('pmb');
Route::get('/pmb/register', [\App\Http\Controllers\PmbRegistrationController::class, 'create'])->name('pmb.register');
Route::post('/pmb/register', [\App\Http\Controllers\PmbRegistrationController::class, 'store'])->name('pmb.register.store')->middleware('throttle:registration');
Route::get('/pmb/success/{registration_code}', [\App\Http\Controllers\PmbRegistrationController::class, 'success'])->name('pmb.success');
Route::get('/pmb/status', [\App\Http\Controllers\PmbStatusController::class, 'index'])->name('pmb.status');
Route::post('/pmb/status', [\App\Http\Controllers\PmbStatusController::class, 'check'])->middleware('throttle:10,1')->name('pmb.status.check');
Route::get('/pmb/loa/{registration_code}', [\App\Http\Controllers\PmbStatusController::class, 'printLoa'])->name('pmb.loa');
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak');
Route::post('/kontak', [KontakController::class, 'store'])->name('kontak.store')->middleware('throttle:contact');

// ===== Promotional Quiz Public Routes =====
Route::get('/quiz', [\App\Http\Controllers\PromoQuizController::class, 'index'])->name('quiz.index');
Route::get('/quiz/{slug}', [\App\Http\Controllers\PromoQuizController::class, 'show'])->name('quiz.show');
Route::post('/quiz/{slug}/submit', [\App\Http\Controllers\PromoQuizController::class, 'submit'])->middleware('throttle:quiz_submit')->name('quiz.submit');
Route::get('/quiz/{slug}/hasil/{token}', [\App\Http\Controllers\PromoQuizController::class, 'result'])->name('quiz.result');

// ===== KTM Public Route (QR Scan) =====
Route::get('/p/{qr_token}', function ($qr_token) {
    $user = \App\Models\User::where('qr_token', $qr_token)
        ->where('role', 'mahasiswa')
        ->with(['profil', 'skills', 'portofolio'])
        ->firstOrFail();
    return view('mahasiswa.ktm.public', compact('user'));
})->middleware('throttle:60,1')->name('ktm.public');

/*
|--------------------------------------------------------------------------
| Maintenance endpoints (locked down)
|--------------------------------------------------------------------------
|
| Untuk production tanpa SSH (cPanel), endpoint ini boleh ada tapi HARUS:
| - POST only
| - auth + super_admin
| - token rahasia dari .env (MAINTENANCE_TOKEN)
| - HTTPS in production
|
*/
Route::middleware(['auth', 'role:super_admin', 'maintenance.gate'])->prefix('_maintenance')->group(function () {
    Route::post('/migrate', function () {
        Artisan::call('migrate', ['--force' => true]);
        return back()->with('success', 'Migration berhasil dijalankan.');
    })->middleware('throttle:5,1')->name('maintenance.migrate');

    Route::post('/clear-cache', function () {
        \Illuminate\Support\Facades\Artisan::call('optimize:clear');
        return back()->with('success', 'Cache berhasil dibersihkan.');
    })->middleware('throttle:5,1')->name('maintenance.clear_cache');

    Route::post('/fix-qr-tokens', function () {
        $users = \App\Models\User::where('role', 'mahasiswa')->get();
        $count = 0;
        foreach ($users as $user) {
            if (empty($user->qr_token) || strlen($user->qr_token) < 30) {
                $user->qr_token = (string) \Illuminate\Support\Str::uuid();
                $user->save();
                $count++;
            }
        }
        return back()->with('success', "Berhasil men-generate QR Token untuk $count mahasiswa lama!");
    })->middleware('throttle:5,1')->name('maintenance.fix_qr_tokens');

    Route::post('/git-reset', function () {
        try {
            // Kita coba buang perubahan lokal yang bikin bentrok
            shell_exec('git reset --hard HEAD 2>&1');
            return back()->with('success', "Perubahan lokal di server berhasil dibuang. Sekarang silakan coba PUSH/DEPLOY lagi dari cPanel!");
        } catch (\Exception $e) {
            return back()->with('error', "Gagal melakukan reset: " . $e->getMessage());
        }
    })->middleware('throttle:5,1')->name('maintenance.git_reset');

    Route::post('/clear-server-cache', function () {
        \Illuminate\Support\Facades\Artisan::call('view:clear');
        \Illuminate\Support\Facades\Artisan::call('cache:clear');
        \Illuminate\Support\Facades\Artisan::call('config:clear');
        return back()->with('success', 'Server cache (view/cache/config) berhasil dibersihkan.');
    })->middleware('throttle:5,1')->name('maintenance.clear_server_cache');

    Route::post('/read-logs', [\App\Http\Controllers\Backend\MaintenanceController::class, 'readLogs'])
        ->middleware('throttle:15,1')
        ->name('maintenance.read_logs');

    Route::post('/clear-logs', [\App\Http\Controllers\Backend\MaintenanceController::class, 'clearLogs'])
        ->middleware('throttle:5,1')
        ->name('maintenance.clear_logs');
});

// ===== FALLBACK ROUTE: Jika Symlink Gagal, Laravel yang akan mengirimkan gambarnya =====
// Jalur Khusus Foto (Bypass Symlink cPanel yang sering rusak)
Route::get('/_foto/{path}', function ($path) {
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
})->where('path', '.*')->name('foto.bypass');

// ===== Google Drive File Download Route (Tugas Mahasiswa) =====
Route::get('/_tugas/{path}', function ($path) {
    $path = urldecode($path);
    if (!auth()->check()) {
        abort(403, 'Unauthorized');
    }

    $submission = \App\Models\AssignmentSubmission::with('assignment')->where('submitted_file_path', $path)->first();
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

    $disk = \Illuminate\Support\Facades\Storage::disk('google');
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
        \Illuminate\Support\Facades\Log::error('Drive download error: ' . $e->getMessage(), ['exception' => $e]);
        abort(500, 'Gagal mengunduh file dari Google Drive.');
    }
})->where('path', '.*')->name('tugas.download');

// ===== Google Drive File Download Route (Lampiran Soal Tugas) =====
Route::get('/_soal/{path}', function ($path) {
    $path = urldecode($path);
    if (!auth()->check()) {
        abort(403, 'Unauthorized');
    }

    $assignment = \App\Models\Assignment::with('classGroup')->where('file_path', $path)->first();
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

    $disk = \Illuminate\Support\Facades\Storage::disk('google');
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
        \Illuminate\Support\Facades\Log::error('Drive download error: ' . $e->getMessage(), ['exception' => $e]);
        abort(500, 'Gagal mengunduh file dari Google Drive.');
    }
})->where('path', '.*')->name('assignment.download');

// Deprecated (keamanan): jangan expose endpoint maintenance via GET/public.

// ===== Mahasiswa Area =====
Route::middleware(['auth', 'role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/ktm', [\App\Http\Controllers\Mahasiswa\KtmController::class, 'show'])->name('ktm');
    Route::get('/profil', [\App\Http\Controllers\Mahasiswa\ProfilController::class, 'edit'])->name('profil');
    Route::post('/profil', [\App\Http\Controllers\Mahasiswa\ProfilController::class, 'update'])->name('profil.update');
    Route::post('/skill', [\App\Http\Controllers\Mahasiswa\SkillController::class, 'store'])->name('skill.store');
    Route::delete('/skill/{id}', [\App\Http\Controllers\Mahasiswa\SkillController::class, 'destroy'])->name('skill.destroy');
    Route::post('/portofolio', [\App\Http\Controllers\Mahasiswa\PortofolioController::class, 'store'])->name('portofolio.store');
    Route::delete('/portofolio/{id}', [\App\Http\Controllers\Mahasiswa\PortofolioController::class, 'destroy'])->name('portofolio.destroy');
    
    // KHS
    Route::get('/khs', [\App\Http\Controllers\Mahasiswa\KhsController::class, 'index'])->name('khs.index');
    Route::get('/khs/download/{khs}', [\App\Http\Controllers\Mahasiswa\KhsController::class, 'preview'])->name('khs.download');
    Route::get('/khs/file/{khs}', [\App\Http\Controllers\Mahasiswa\KhsController::class, 'file'])->name('khs.file');
    
    // E-Learning Routes
    Route::get('/elearning', [\App\Http\Controllers\Mahasiswa\ElearningController::class, 'index'])->name('elearning.index');
    Route::get('/elearning/jadwal/{jadwal}', [\App\Http\Controllers\Mahasiswa\ElearningController::class, 'showJadwal'])->name('elearning.jadwal');
    Route::get('/elearning/pertemuan/{pertemuan}', [\App\Http\Controllers\Mahasiswa\ElearningController::class, 'showPertemuan'])->name('elearning.pertemuan');
    Route::post('/elearning/pertemuan/{pertemuan}/log', [\App\Http\Controllers\Mahasiswa\ElearningController::class, 'updateLogTontonan'])->name('elearning.log');
    Route::post('/elearning/pertemuan/{pertemuan}/evaluasi', [\App\Http\Controllers\Mahasiswa\ElearningController::class, 'submitEvaluasi'])->name('elearning.evaluasi');
    
    // Tugas MHS
    Route::get('/tugas', [\App\Http\Controllers\Mahasiswa\AssignmentController::class, 'index'])->name('assignments.index');
    Route::get('/tugas/{assignment}', [\App\Http\Controllers\Mahasiswa\AssignmentController::class, 'show'])->name('assignments.show');
    Route::post('/tugas/{assignment}/submit', [\App\Http\Controllers\Mahasiswa\AssignmentController::class, 'submit'])->name('assignments.submit');
    Route::post('/tugas/{assignment}/auto-submit', [\App\Http\Controllers\Mahasiswa\AssignmentController::class, 'autoSubmit'])->name('assignments.auto-submit');
});

// Backend Routes
Route::prefix('backend')->name('backend.')->middleware('auth')->group(function () {
    
    // Admin & Super Admin Area
    Route::middleware(['role:super_admin,admin'])->group(function () {
        Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');

        Route::get('/admin/maintenance', [\App\Http\Controllers\Backend\MaintenanceController::class, 'index'])
            ->middleware('throttle:30,1')
            ->name('admin.maintenance');
        
        // User Management
        Route::get('/admin/users', [\App\Http\Controllers\Backend\UserController::class, 'index'])->name('admin.users.index');
        Route::get('/admin/users/create', [\App\Http\Controllers\Backend\UserController::class, 'create'])->name('admin.users.create');
        Route::post('/admin/users', [\App\Http\Controllers\Backend\UserController::class, 'store'])->name('admin.users.store');
        Route::post('/admin/users/bulk-delete', [\App\Http\Controllers\Backend\UserController::class, 'bulkDelete'])->name('admin.users.bulk_delete');
        Route::get('/admin/users/{user}', [\App\Http\Controllers\Backend\UserController::class, 'show'])->name('admin.users.show');
        
        // Admin KTM View Route
        Route::get('/admin/users/{user}/ktm', function (\App\Models\User $user) {
            if ($user->role !== 'mahasiswa') abort(404);
            $user->load(['profil', 'skills', 'portofolio']);
            return view('mahasiswa.ktm.show', compact('user'));
        })->name('admin.users.ktm');

        Route::get('/admin/users/{user}/edit', [\App\Http\Controllers\Backend\UserController::class, 'edit'])->name('admin.users.edit');
        Route::put('/admin/users/{user}', [\App\Http\Controllers\Backend\UserController::class, 'update'])->name('admin.users.update');
        Route::delete('/admin/users/{user}', [\App\Http\Controllers\Backend\UserController::class, 'destroy'])->name('admin.users.destroy');

        // KHS Management
        Route::get('/admin/khs', [\App\Http\Controllers\Backend\Admin\KhsController::class, 'index'])->name('admin.khs.index');
        Route::get('/admin/khs/{prodi}', [\App\Http\Controllers\Backend\Admin\KhsController::class, 'showProdi'])->name('admin.khs.prodi');
        Route::get('/admin/khs/{prodi}/angkatan/{angkatan}', [\App\Http\Controllers\Backend\Admin\KhsController::class, 'showAngkatan'])->name('admin.khs.angkatan');
        Route::get('/admin/khs/{prodi}/angkatan/{angkatan}/semester/{semester}', [\App\Http\Controllers\Backend\Admin\KhsController::class, 'showSemester'])->name('admin.khs.semester');
        Route::post('/admin/khs/upload/{mahasiswa}', [\App\Http\Controllers\Backend\Admin\KhsController::class, 'store'])->name('admin.khs.store');
        Route::get('/admin/khs/download/{khs}', [\App\Http\Controllers\Backend\Admin\KhsController::class, 'preview'])->name('admin.khs.download');
        Route::get('/admin/khs/file/{khs}', [\App\Http\Controllers\Backend\Admin\KhsController::class, 'file'])->name('admin.khs.file');
        Route::delete('/admin/khs/{khs}', [\App\Http\Controllers\Backend\Admin\KhsController::class, 'destroy'])->name('admin.khs.destroy');

        // Manajemen Informasi Instagram
        Route::resource('/admin/instagram-posts', \App\Http\Controllers\Backend\InstagramPostController::class, [
            'names' => 'admin.instagram-posts'
        ])->except(['show']);

        // Akademik Management
        Route::get('/admin/mahasiswa', [DashboardController::class, 'mahasiswaAktif'])->name('admin.mahasiswa');
        Route::get('/admin/dosen', [DashboardController::class, 'dataDosen'])->name('admin.dosen');
        Route::get('/admin/mata-kuliah', [\App\Http\Controllers\Backend\MataKuliahController::class, 'index'])->name('admin.mata-kuliah.index');
        Route::get('/admin/mata-kuliah/export-excel', [\App\Http\Controllers\Backend\MataKuliahController::class, 'exportExcel'])->name('admin.mata-kuliah.export-excel');
        Route::get('/admin/mata-kuliah/create', [\App\Http\Controllers\Backend\MataKuliahController::class, 'create'])->name('admin.mata-kuliah.create');
        Route::post('/admin/mata-kuliah', [\App\Http\Controllers\Backend\MataKuliahController::class, 'store'])->name('admin.mata-kuliah.store');
        Route::get('/admin/mata-kuliah/{mata_kuliah}/edit', [\App\Http\Controllers\Backend\MataKuliahController::class, 'edit'])->name('admin.mata-kuliah.edit');
        Route::put('/admin/mata-kuliah/{mata_kuliah}', [\App\Http\Controllers\Backend\MataKuliahController::class, 'update'])->name('admin.mata-kuliah.update');
        Route::delete('/admin/mata-kuliah/{mata_kuliah}', [\App\Http\Controllers\Backend\MataKuliahController::class, 'destroy'])->name('admin.mata-kuliah.destroy');

        // API Local for dependent dropdowns
        Route::get('/api/mata-kuliah-by-prodi', function(Request $request) {
            return \App\Models\MataKuliah::where('program_studi_id', $request->prodi_id)->get();
        })->name('api.mata-kuliah.by-prodi');

        // Kelompok Kelas Management
        Route::get('/admin/kelompok-kelas', [ClassGroupController::class, 'index'])->name('admin.kelompok-kelas.index');
        Route::post('/admin/kelompok-kelas/sync', [ClassGroupController::class, 'sync'])->name('admin.kelompok-kelas.sync');
        Route::get('/admin/kelompok-kelas/{group}', [ClassGroupController::class, 'show'])->name('admin.kelompok-kelas.show');
        Route::post('/admin/kelompok-kelas/{group}/add-student', [ClassGroupController::class, 'addStudent'])->middleware('role:super_admin')->name('admin.kelompok-kelas.add-student');
        Route::post('/admin/kelompok-kelas/{group}/move-student', [ClassGroupController::class, 'moveStudent'])->middleware('role:super_admin')->name('admin.kelompok-kelas.move-student');

        // Program Studi Management
        Route::resource('/admin/program-studi', ProgramStudiController::class, [
            'names' => 'admin.program-studi',
        ]);

        // Mahasiswa Import & Export
        Route::get('/admin/mahasiswa/export/excel', [DashboardController::class, 'exportExcel'])->name('admin.mahasiswa.export.excel');
        Route::get('/admin/mahasiswa/export/pdf', [DashboardController::class, 'exportPdf'])->name('admin.mahasiswa.export.pdf');
        Route::post('/admin/mahasiswa/import', [DashboardController::class, 'importExcel'])->name('admin.mahasiswa.import');
        
        // PMB Settings Management
        Route::get('/admin/pmb/settings', [\App\Http\Controllers\Backend\PmbSettingController::class, 'index'])->name('admin.pmb.settings');
        Route::post('/admin/pmb/settings', [\App\Http\Controllers\Backend\PmbSettingController::class, 'update'])->name('admin.pmb.settings.update');

        // PMB Brochure Management
        Route::post('/admin/pmb/brosur/toggle-popup', [\App\Http\Controllers\Backend\BrosurPmbController::class, 'togglePopup'])->name('admin.pmb.brosur.toggle-popup');
        Route::resource('/admin/pmb/brosur', \App\Http\Controllers\Backend\BrosurPmbController::class, [
            'names' => 'admin.pmb.brosur',
        ]);

        // PMB Informasi Management
        Route::post('/admin/pmb/informasi/{informasi}/toggle-status', [\App\Http\Controllers\Backend\InformasiPmbController::class, 'toggleStatus'])->name('admin.pmb.informasi.toggle-status');
        Route::resource('/admin/pmb/informasi', \App\Http\Controllers\Backend\InformasiPmbController::class, [
            'names' => 'admin.pmb.informasi',
        ])->except(['show']);

        // Blog & Karya Management
        Route::get('/admin/blog/categories', [\App\Http\Controllers\Backend\BlogCategoryController::class, 'index'])->name('admin.blog.categories.index');
        Route::post('/admin/blog/categories', [\App\Http\Controllers\Backend\BlogCategoryController::class, 'store'])->name('admin.blog.categories.store');
        Route::put('/admin/blog/categories/{category}', [\App\Http\Controllers\Backend\BlogCategoryController::class, 'update'])->name('admin.blog.categories.update');
        Route::delete('/admin/blog/categories/{category}', [\App\Http\Controllers\Backend\BlogCategoryController::class, 'destroy'])->name('admin.blog.categories.destroy');
        Route::post('/admin/blog/{blog}/toggle-publish', [\App\Http\Controllers\Backend\BlogPostController::class, 'togglePublish'])->name('admin.blog.toggle-publish');
        Route::post('/admin/blog/{blog}/toggle-featured', [\App\Http\Controllers\Backend\BlogPostController::class, 'toggleFeatured'])->name('admin.blog.toggle-featured');
        Route::resource('/admin/blog', \App\Http\Controllers\Backend\BlogPostController::class, [
            'names' => 'admin.blog',
        ])->except(['show']);

        // Quiz Promosi Kampus Management
        Route::prefix('admin/quiz')->name('admin.promo-quiz.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Backend\AdminPromoQuizController::class, 'index'])->name('index');
            Route::get('/riwayat', [\App\Http\Controllers\Backend\AdminPromoQuizController::class, 'attempts'])->name('attempts');
            Route::get('/create', [\App\Http\Controllers\Backend\AdminPromoQuizController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Backend\AdminPromoQuizController::class, 'store'])->name('store');
            Route::get('/{quiz}/edit', [\App\Http\Controllers\Backend\AdminPromoQuizController::class, 'edit'])->name('edit');
            Route::put('/{quiz}', [\App\Http\Controllers\Backend\AdminPromoQuizController::class, 'update'])->name('update');
            Route::delete('/{quiz}', [\App\Http\Controllers\Backend\AdminPromoQuizController::class, 'destroy'])->name('destroy');
            Route::post('/{quiz}/toggle-active', [\App\Http\Controllers\Backend\AdminPromoQuizController::class, 'toggleActive'])->name('toggle-active');
            Route::post('/{quiz}/set-featured', [\App\Http\Controllers\Backend\AdminPromoQuizController::class, 'setFeatured'])->name('set-featured');

            // Questions CRUD per Quiz
            Route::get('/{quiz}/questions', [\App\Http\Controllers\Backend\AdminPromoQuizController::class, 'questions'])->name('questions');
            Route::post('/{quiz}/questions', [\App\Http\Controllers\Backend\AdminPromoQuizController::class, 'storeQuestion'])->name('questions.store');
            Route::put('/{quiz}/questions/{question}', [\App\Http\Controllers\Backend\AdminPromoQuizController::class, 'updateQuestion'])->name('questions.update');
            Route::delete('/{quiz}/questions/{question}', [\App\Http\Controllers\Backend\AdminPromoQuizController::class, 'destroyQuestion'])->name('questions.destroy');
        });

        // Quick Information Management
        Route::resource('/admin/quick-infos', \App\Http\Controllers\Backend\QuickInfoController::class, [
            'names' => 'admin.quick-infos',
        ]);
        Route::resource('/admin/announcements', \App\Http\Controllers\Backend\AnnouncementController::class, [
            'names' => 'admin.announcements',
        ]);

        // Email Pengumuman (Blast & Scheduled)
        Route::get('/admin/pengumuman/estimate-recipients', [\App\Http\Controllers\Backend\Admin\PengumumanController::class, 'estimateRecipients'])->name('admin.pengumuman.estimate-recipients');
        Route::post('/admin/pengumuman/{pengumuman}/send-now', [\App\Http\Controllers\Backend\Admin\PengumumanController::class, 'sendNow'])->name('admin.pengumuman.send-now');
        Route::resource('/admin/pengumuman', \App\Http\Controllers\Backend\Admin\PengumumanController::class, [
            'names' => 'admin.pengumuman',
        ])->except(['edit', 'update']);

        // PMB Registration Management
        Route::get('/admin/pmb/registrations', [\App\Http\Controllers\Backend\AdminPmbController::class, 'index'])->name('admin.pmb.registrations.index');
        Route::get('/admin/pmb/registrations/export/excel', [\App\Http\Controllers\Backend\AdminPmbController::class, 'exportExcel'])->name('admin.pmb.registrations.export.excel');
        Route::get('/admin/pmb/registrations/export/pdf', [\App\Http\Controllers\Backend\AdminPmbController::class, 'exportPdf'])->name('admin.pmb.registrations.export.pdf');
        Route::get('/admin/pmb/registrations/{registration}', [\App\Http\Controllers\Backend\AdminPmbController::class, 'show'])->name('admin.pmb.registrations.show');
        Route::put('/admin/pmb/registrations/{registration}/status', [\App\Http\Controllers\Backend\AdminPmbController::class, 'updateStatus'])->name('admin.pmb.registrations.updateStatus');
        Route::post('/admin/pmb/registrations/{registration}/generate-student', [\App\Http\Controllers\Backend\AdminPmbController::class, 'generateStudent'])->name('admin.pmb.registrations.generateStudent');
        Route::delete('/admin/pmb/registrations/{registration}', [\App\Http\Controllers\Backend\AdminPmbController::class, 'destroy'])->name('admin.pmb.registrations.destroy');
        
        // Trash Management
        Route::get('/admin/pmb/trash', [\App\Http\Controllers\Backend\AdminPmbController::class, 'trash'])->name('admin.pmb.registrations.trash');
        Route::post('/admin/pmb/registrations/{id}/restore', [\App\Http\Controllers\Backend\AdminPmbController::class, 'restore'])->name('admin.pmb.registrations.restore');
        Route::delete('/admin/pmb/registrations/{id}/force', [\App\Http\Controllers\Backend\AdminPmbController::class, 'forceDelete'])->name('admin.pmb.registrations.forceDelete');

        // PMB Affiliate Management
        Route::prefix('admin/pmb/affiliates')->name('admin.affiliates.')->group(function () {
            Route::get('/', [AffiliateController::class, 'index'])->name('index');
            Route::post('/', [AffiliateController::class, 'store'])->name('store');
            Route::get('/tiers', [App\Http\Controllers\Backend\AffiliateTierController::class, 'index'])->name('tiers');
            Route::put('/tiers', [App\Http\Controllers\Backend\AffiliateTierController::class, 'update'])->name('tiers.update');

            Route::patch('/{affiliate}/toggle', [App\Http\Controllers\Backend\AffiliateController::class, 'toggleStatus'])->name('toggle');
            Route::delete('/{affiliate}', [AffiliateController::class, 'destroy'])->name('destroy');
            
            // Commissions
            Route::get('/commissions', [App\Http\Controllers\Backend\AffiliateController::class, 'commissions'])->name('commissions');
            Route::post('/commissions/{affiliate}/pay-balance', [App\Http\Controllers\Backend\AffiliateController::class, 'payBalance'])->name('commissions.pay_balance');
        });
        
        // Pengajuan Cuti (Admin)
        Route::prefix('admin/cuti')->name('admin.cuti.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Backend\Admin\CutiRequestController::class, 'index'])->name('index');
            Route::get('/{id}', [\App\Http\Controllers\Backend\Admin\CutiRequestController::class, 'show'])->name('show');
            Route::put('/{id}', [\App\Http\Controllers\Backend\Admin\CutiRequestController::class, 'update'])->name('update');
            Route::delete('/{id}', [\App\Http\Controllers\Backend\Admin\CutiRequestController::class, 'destroy'])->name('destroy');
        });
    });

    // Dosen Area
    Route::middleware(['role:dosen'])->group(function () {
        Route::get('/dosen/dashboard', [DashboardController::class, 'dosen'])->name('dosen.dashboard');
        Route::get('/dosen/jadwal', [DashboardController::class, 'jadwalDosen'])->name('dosen.jadwal');

        // Tugas Mahasiswa (khusus Dosen)
        Route::resource('/dosen/assignments', \App\Http\Controllers\Backend\AssignmentController::class, [
            'names' => 'dosen.assignments',
        ]);
        Route::post('/dosen/submissions/{submission}/grade', [\App\Http\Controllers\Backend\AssignmentController::class, 'grade'])->name('dosen.assignments.grade');
        Route::get('/dosen/submissions/{submission}/quiz-answers', [\App\Http\Controllers\Backend\AssignmentController::class, 'quizAnswers'])->name('dosen.assignments.quiz-answers');

        // Absen Mengajar
        Route::get('/dosen/presensi', [\App\Http\Controllers\Backend\PresensiDosenController::class, 'index'])->name('dosen.presensi.index');
        Route::post('/dosen/presensi', [\App\Http\Controllers\Backend\PresensiDosenController::class, 'store'])->name('dosen.presensi.store');
        Route::delete('/dosen/presensi/{id}', [\App\Http\Controllers\Backend\PresensiDosenController::class, 'destroy'])->name('dosen.presensi.destroy');

        // Grading Routes
        Route::get('/dosen/nilai', [\App\Http\Controllers\Backend\NilaiController::class, 'index'])->name('dosen.nilai.index');
        Route::get('/dosen/nilai/{jadwal}/input', [\App\Http\Controllers\Backend\NilaiController::class, 'input'])->name('dosen.nilai.input');
        Route::post('/dosen/nilai/{jadwal}/store', [\App\Http\Controllers\Backend\NilaiController::class, 'store'])->name('dosen.nilai.store');
        Route::post('/dosen/nilai/{jadwal}/settings', [\App\Http\Controllers\Backend\NilaiController::class, 'updateSettings'])->name('dosen.nilai.settings');
        Route::post('/dosen/nilai/{jadwal}/lock', [\App\Http\Controllers\Backend\NilaiController::class, 'lock'])->name('dosen.nilai.lock');
        Route::get('/dosen/nilai/{jadwal}/history', [\App\Http\Controllers\Backend\NilaiController::class, 'history'])->name('dosen.nilai.history');
        Route::get('/dosen/nilai/{jadwal}/export', [\App\Http\Controllers\Backend\NilaiController::class, 'export'])->name('dosen.nilai.export');

        // Profile Routes
        Route::get('/dosen/profile', [\App\Http\Controllers\Backend\ProfileController::class, 'index'])->name('dosen.profile.index');
        Route::post('/dosen/profile', [\App\Http\Controllers\Backend\ProfileController::class, 'update'])->name('dosen.profile.update');
    });

    // Mahasiswa Area
    Route::middleware(['role:mahasiswa'])->group(function () {
        Route::get('/mahasiswa/dashboard', [DashboardController::class, 'mahasiswa'])->name('mahasiswa.dashboard');

        // Pembayaran
        Route::prefix('mahasiswa/pembayaran')->name('mahasiswa.pembayaran.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Mahasiswa\PembayaranController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Mahasiswa\PembayaranController::class, 'create'])->name('create');
            Route::get('/tagihan', [\App\Http\Controllers\Mahasiswa\PembayaranController::class, 'tagihan'])->name('tagihan');
            Route::get('/tagihan/{id}/konfirmasi', [\App\Http\Controllers\Mahasiswa\PembayaranController::class, 'konfirmasiForm'])->name('konfirmasi');
            Route::post('/tagihan/{id}/konfirmasi', [\App\Http\Controllers\Mahasiswa\PembayaranController::class, 'submitKonfirmasi'])->name('submitKonfirmasi');
            Route::get('/riwayat', [\App\Http\Controllers\Mahasiswa\PembayaranController::class, 'riwayat'])->name('riwayat');
            Route::get('/kwitansi/{id}', [\App\Http\Controllers\Mahasiswa\PembayaranController::class, 'kwitansi'])->name('kwitansi');
        });

        // Pengajuan Cuti (Mahasiswa)
        Route::prefix('mahasiswa/cuti')->name('mahasiswa.cuti.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Mahasiswa\CutiRequestController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Mahasiswa\CutiRequestController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Mahasiswa\CutiRequestController::class, 'store'])->name('store');
        });
    });

    // Keuangan Area
    Route::prefix('keuangan')->name('keuangan.')->middleware(['role:keuangan,super_admin,admin'])->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Backend\Keuangan\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/mahasiswa', [\App\Http\Controllers\Backend\Keuangan\MahasiswaController::class, 'index'])->name('mahasiswa.index');
        Route::get('/mahasiswa/export/excel', [\App\Http\Controllers\Backend\Keuangan\MahasiswaController::class, 'exportExcel'])->name('mahasiswa.export.excel');
        Route::get('/mahasiswa/export/pdf', [\App\Http\Controllers\Backend\Keuangan\MahasiswaController::class, 'exportPdf'])->name('mahasiswa.export.pdf');
        Route::get('/mahasiswa/export-pdf', [\App\Http\Controllers\Backend\Keuangan\MahasiswaController::class, 'exportPdf']);
        Route::put('/mahasiswa/{id}/nominal-spp', [\App\Http\Controllers\Backend\Keuangan\MahasiswaController::class, 'updateNominalSpp'])->name('mahasiswa.updateNominalSpp');
        Route::get('/verifikasi', [\App\Http\Controllers\Backend\Keuangan\VerifikasiPembayaranController::class, 'index'])->name('verifikasi.index');
        Route::redirect('/verifikasi-pembayaran', '/backend/keuangan/verifikasi');
        Route::post('/verifikasi/{id}/approve', [\App\Http\Controllers\Backend\Keuangan\VerifikasiPembayaranController::class, 'approve'])->name('verifikasi.approve');
        Route::post('/verifikasi/{id}/alokasi', [\App\Http\Controllers\Backend\Keuangan\VerifikasiPembayaranController::class, 'updateAlokasi'])->name('verifikasi.alokasi');
        Route::post('/verifikasi/{id}/reject', [\App\Http\Controllers\Backend\Keuangan\VerifikasiPembayaranController::class, 'reject'])->name('verifikasi.reject');
        Route::get('/verifikasi/{id}/kwitansi-drive', [\App\Http\Controllers\Backend\Keuangan\VerifikasiPembayaranController::class, 'kwitansiDrive'])->name('verifikasi.kwitansi-drive');
        Route::get('/verifikasi/{id}/bukti', [\App\Http\Controllers\Backend\Keuangan\VerifikasiPembayaranController::class, 'lihatBukti'])->name('verifikasi.bukti');
        
        // Notifikasi Keuangan
        Route::get('/notifikasi', [\App\Http\Controllers\Backend\Keuangan\NotificationController::class, 'index'])->name('notifikasi.index');
        Route::get('/notifikasi/unread-count', [\App\Http\Controllers\Backend\Keuangan\NotificationController::class, 'unreadCount'])->name('notifikasi.unreadCount');
        Route::post('/notifikasi/{id}/read', [\App\Http\Controllers\Backend\Keuangan\NotificationController::class, 'markAsRead'])->name('notifikasi.markAsRead');
        Route::post('/notifikasi/read-all', [\App\Http\Controllers\Backend\Keuangan\NotificationController::class, 'markAllAsRead'])->name('notifikasi.markAllAsRead');
        
        // Tagihan
        Route::get('/tagihan', [\App\Http\Controllers\Backend\Keuangan\TagihanController::class, 'index'])->name('tagihan.index');
        Route::post('/tagihan/mass', [\App\Http\Controllers\Backend\Keuangan\TagihanController::class, 'storeMass'])->name('tagihan.storeMass');
        Route::post('/tagihan/personal', [\App\Http\Controllers\Backend\Keuangan\TagihanController::class, 'storePersonal'])->name('tagihan.storePersonal');
        Route::put('/tagihan/personal/{id}', [\App\Http\Controllers\Backend\Keuangan\TagihanController::class, 'updatePersonal'])->name('tagihan.updatePersonal');
        Route::put('/tagihan/mass', [\App\Http\Controllers\Backend\Keuangan\TagihanController::class, 'updateMassal'])->name('tagihan.updateMassal');
        Route::delete('/tagihan/mass', [\App\Http\Controllers\Backend\Keuangan\TagihanController::class, 'destroyMassal'])->name('tagihan.destroyMassal');
        Route::post('/tagihan/mass/delete', [\App\Http\Controllers\Backend\Keuangan\TagihanController::class, 'destroyMassal'])->name('tagihan.destroyMassalPost');
        Route::delete('/tagihan/massal', [\App\Http\Controllers\Backend\Keuangan\TagihanController::class, 'destroyMassal']);
        Route::delete('/tagihan/bulk-delete', [\App\Http\Controllers\Backend\Keuangan\TagihanController::class, 'destroyBulk'])->name('tagihan.destroyBulk');
        Route::post('/tagihan/bulk-delete', [\App\Http\Controllers\Backend\Keuangan\TagihanController::class, 'destroyBulk'])->name('tagihan.destroyBulkPost');
        Route::get('/tagihan/spreadsheet', [\App\Http\Controllers\Backend\Keuangan\TagihanController::class, 'spreadsheet'])->name('tagihan.spreadsheet');
        Route::post('/tagihan/{id}/resend-reminder', [\App\Http\Controllers\Backend\Keuangan\TagihanController::class, 'resendReminder'])->name('tagihan.resendReminder');
        Route::delete('/tagihan/{id}', [\App\Http\Controllers\Backend\Keuangan\TagihanController::class, 'destroy'])->name('tagihan.destroy');
        Route::post('/tagihan/{id}/delete', [\App\Http\Controllers\Backend\Keuangan\TagihanController::class, 'destroy'])->name('tagihan.destroyPost');

        // Master Jenis Tagihan
        Route::post('/tagihan/master-jenis', [\App\Http\Controllers\Backend\Keuangan\TagihanController::class, 'storeJenis'])->name('tagihan.jenis.store');
        Route::put('/tagihan/master-jenis/{id}', [\App\Http\Controllers\Backend\Keuangan\TagihanController::class, 'updateJenis'])->name('tagihan.jenis.update');
        Route::delete('/tagihan/master-jenis/{id}', [\App\Http\Controllers\Backend\Keuangan\TagihanController::class, 'destroyJenis'])->name('tagihan.jenis.destroy');

        // Riwayat Transaksi (Buku Kas & Laporan Mutasi Kas)
        Route::get('/riwayat-transaksi', [\App\Http\Controllers\Backend\Keuangan\RiwayatTransaksiController::class, 'index'])->name('riwayat-transaksi.index');
        Route::post('/riwayat-transaksi', [\App\Http\Controllers\Backend\Keuangan\RiwayatTransaksiController::class, 'store'])->name('riwayat-transaksi.store');
        Route::get('/riwayat-transaksi/export/excel', [\App\Http\Controllers\Backend\Keuangan\RiwayatTransaksiController::class, 'exportExcel'])->name('riwayat-transaksi.export.excel');
        Route::get('/riwayat-transaksi/export/pdf', [\App\Http\Controllers\Backend\Keuangan\RiwayatTransaksiController::class, 'exportPdf'])->name('riwayat-transaksi.export.pdf');
        Route::get('/riwayat-transaksi/{id}/kwitansi', [\App\Http\Controllers\Backend\Keuangan\RiwayatTransaksiController::class, 'cetakKwitansi'])->name('riwayat-transaksi.kwitansi');
        Route::delete('/riwayat-transaksi/{id}', [\App\Http\Controllers\Backend\Keuangan\RiwayatTransaksiController::class, 'destroy'])->name('riwayat-transaksi.destroy');

        // Master Kategori Transaksi
        Route::post('/riwayat-transaksi/master-kategori', [\App\Http\Controllers\Backend\Keuangan\RiwayatTransaksiController::class, 'storeKategori'])->name('riwayat-transaksi.kategori.store');
        Route::put('/riwayat-transaksi/master-kategori/{id}', [\App\Http\Controllers\Backend\Keuangan\RiwayatTransaksiController::class, 'updateKategori'])->name('riwayat-transaksi.kategori.update');
        Route::delete('/riwayat-transaksi/master-kategori/{id}', [\App\Http\Controllers\Backend\Keuangan\RiwayatTransaksiController::class, 'destroyKategori'])->name('riwayat-transaksi.kategori.destroy');

        // Pemasukan & Pengeluaran (Form Pencatatan Kas Masuk & Keluar)
        Route::get('/pemasukan-pengeluaran', [\App\Http\Controllers\Backend\Keuangan\PemasukanPengeluaranController::class, 'index'])->name('pemasukan-pengeluaran.index');
        Route::post('/pemasukan-pengeluaran', [\App\Http\Controllers\Backend\Keuangan\PemasukanPengeluaranController::class, 'store'])->name('pemasukan-pengeluaran.store');
        Route::put('/pemasukan-pengeluaran/{id}', [\App\Http\Controllers\Backend\Keuangan\PemasukanPengeluaranController::class, 'update'])->name('pemasukan-pengeluaran.update');
        Route::delete('/pemasukan-pengeluaran/{id}', [\App\Http\Controllers\Backend\Keuangan\PemasukanPengeluaranController::class, 'destroy'])->name('pemasukan-pengeluaran.destroy');
        Route::get('/pemasukan-pengeluaran/{id}/kwitansi', [\App\Http\Controllers\Backend\Keuangan\PemasukanPengeluaranController::class, 'cetakKwitansi'])->name('pemasukan-pengeluaran.kwitansi');
        Route::post('/pemasukan-pengeluaran/master-kategori', [\App\Http\Controllers\Backend\Keuangan\PemasukanPengeluaranController::class, 'storeKategori'])->name('pemasukan-pengeluaran.kategori.store');
        Route::put('/pemasukan-pengeluaran/master-kategori/{id}', [\App\Http\Controllers\Backend\Keuangan\PemasukanPengeluaranController::class, 'updateKategori'])->name('pemasukan-pengeluaran.kategori.update');
        Route::delete('/pemasukan-pengeluaran/master-kategori/{id}', [\App\Http\Controllers\Backend\Keuangan\PemasukanPengeluaranController::class, 'destroyKategori'])->name('pemasukan-pengeluaran.kategori.destroy');

        // Rekap SPP per Semester
        Route::get('/rekap-spp', [\App\Http\Controllers\Backend\Keuangan\RekapSppController::class, 'index'])->name('rekap-spp.index');
        Route::post('/rekap-spp/toggle-historis', [\App\Http\Controllers\Backend\Keuangan\RekapSppController::class, 'toggleHistoris'])->name('rekap-spp.toggle-historis');
        Route::post('/rekap-spp/catatan', [\App\Http\Controllers\Backend\Keuangan\RekapSppController::class, 'saveCatatan'])->name('rekap-spp.catatan.save');
        Route::post('/rekap-spp/sync-tagihan', [\App\Http\Controllers\Backend\Keuangan\RekapSppController::class, 'syncTagihanTunggakan'])->name('rekap-spp.sync-tagihan');
        Route::get('/rekap-spp/export/excel', [\App\Http\Controllers\Backend\Keuangan\RekapSppController::class, 'exportExcel'])->name('rekap-spp.export.excel');
        Route::get('/rekap-spp/export/pdf', [\App\Http\Controllers\Backend\Keuangan\RekapSppController::class, 'exportPdf'])->name('rekap-spp.export.pdf');

        // Rekap Tagihan Lainnya (Non-SPP: Wisuda, Skripsi, Pengindukan, dll.)
        Route::get('/rekap-tagihan-lainnya', [\App\Http\Controllers\Backend\Keuangan\RekapTagihanLainnyaController::class, 'index'])->name('rekap-tagihan-lainnya.index');
        Route::get('/rekap-tagihan-lainnya/export/excel', [\App\Http\Controllers\Backend\Keuangan\RekapTagihanLainnyaController::class, 'exportExcel'])->name('rekap-tagihan-lainnya.export.excel');
        Route::get('/rekap-tagihan-lainnya/export/pdf', [\App\Http\Controllers\Backend\Keuangan\RekapTagihanLainnyaController::class, 'exportPdf'])->name('rekap-tagihan-lainnya.export.pdf');

        // Master Tahun Akademik & Semester
        Route::get('/master-tahun-akademik', [\App\Http\Controllers\Backend\Keuangan\MasterTahunAkademikController::class, 'index'])->name('master-tahun-akademik.index');
        Route::post('/master-tahun-akademik', [\App\Http\Controllers\Backend\Keuangan\MasterTahunAkademikController::class, 'store'])->name('master-tahun-akademik.store');
        Route::put('/master-tahun-akademik/{id}', [\App\Http\Controllers\Backend\Keuangan\MasterTahunAkademikController::class, 'update'])->name('master-tahun-akademik.update');
        Route::delete('/master-tahun-akademik/{id}', [\App\Http\Controllers\Backend\Keuangan\MasterTahunAkademikController::class, 'destroy'])->name('master-tahun-akademik.destroy');
        Route::post('/master-tahun-akademik/{id}/set-active', [\App\Http\Controllers\Backend\Keuangan\MasterTahunAkademikController::class, 'setActive'])->name('master-tahun-akademik.set-active');

        // Master Semester Sub-routes
        Route::post('/master-tahun-akademik/{tahunAkademikId}/semester', [\App\Http\Controllers\Backend\Keuangan\MasterTahunAkademikController::class, 'storeSemester'])->name('master-semester.store');
        Route::put('/master-semester/{id}', [\App\Http\Controllers\Backend\Keuangan\MasterTahunAkademikController::class, 'updateSemester'])->name('master-semester.update');
        Route::delete('/master-semester/{id}', [\App\Http\Controllers\Backend\Keuangan\MasterTahunAkademikController::class, 'destroySemester'])->name('master-semester.destroy');
        Route::post('/master-semester/{id}/set-active', [\App\Http\Controllers\Backend\Keuangan\MasterTahunAkademikController::class, 'setActiveSemester'])->name('master-semester.set-active');
    });

});

// Fallback direct alias for keuangan tagihan routes if requested without /backend prefix
Route::middleware(['auth', 'role:keuangan,super_admin,admin'])->group(function () {
    Route::delete('/keuangan/tagihan/{id}', [\App\Http\Controllers\Backend\Keuangan\TagihanController::class, 'destroy']);
    Route::post('/keuangan/tagihan/{id}/delete', [\App\Http\Controllers\Backend\Keuangan\TagihanController::class, 'destroy']);
    Route::delete('/keuangan/tagihan/bulk-delete', [\App\Http\Controllers\Backend\Keuangan\TagihanController::class, 'destroyBulk']);
    Route::post('/keuangan/tagihan/bulk-delete', [\App\Http\Controllers\Backend\Keuangan\TagihanController::class, 'destroyBulk']);
    Route::delete('/keuangan/tagihan/mass', [\App\Http\Controllers\Backend\Keuangan\TagihanController::class, 'destroyMassal']);
    Route::post('/keuangan/tagihan/mass/delete', [\App\Http\Controllers\Backend\Keuangan\TagihanController::class, 'destroyMassal']);
});

// Public Blog (Artikel, Karya Dosen, Karya Mahasiswa, Galeri)
Route::get('/blog', [\App\Http\Controllers\BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [\App\Http\Controllers\BlogController::class, 'show'])->name('blog.show');

// Isolated Sandbox: Uji Coba Pembayaran QRIS Dinamis + Kode Unik (tanpa login, terpisah dari PMB/Keuangan)
Route::prefix('test-qris')->name('qris_test.')->group(function () {
    Route::get('/', [\App\Http\Controllers\QrisTestController::class, 'index'])->name('index');
    Route::post('/', [\App\Http\Controllers\QrisTestController::class, 'store'])->middleware('throttle:20,1')->name('store');
    Route::get('/verifikasi', [\App\Http\Controllers\QrisTestController::class, 'verifyPanel'])->name('verify_panel');
    Route::get('/{referenceCode}', [\App\Http\Controllers\QrisTestController::class, 'show'])->name('show');
    Route::post('/{referenceCode}/upload', [\App\Http\Controllers\QrisTestController::class, 'uploadProof'])->middleware('throttle:15,1')->name('upload');
    Route::post('/{referenceCode}/verify', [\App\Http\Controllers\QrisTestController::class, 'verify'])->middleware('throttle:30,1')->name('verify');
    Route::post('/{referenceCode}/reject', [\App\Http\Controllers\QrisTestController::class, 'reject'])->middleware('throttle:30,1')->name('reject');
    Route::delete('/{referenceCode}', [\App\Http\Controllers\QrisTestController::class, 'destroy'])->middleware('throttle:30,1')->name('destroy');
});

Route::prefix('informasi')->name('informasi.')->group(function () {
    Route::get('/program-studi', [InformasiController::class, 'programStudi'])->name('prodi');
    Route::get('/karya-mahasiswa', [InformasiController::class, 'karyaMahasiswa'])->name('karya-mahasiswa');
    Route::get('/karya-dosen', [InformasiController::class, 'karyaDosen'])->name('karya-dosen');
    Route::get('/staf-pengajar', [InformasiController::class, 'stafPengajar'])->name('staf-pengajar');
    Route::get('/galeri', [InformasiController::class, 'galeri'])->name('galeri');
    Route::get('/duta-kampus', [InformasiController::class, 'leaderboard'])->name('leaderboard');
    Route::get('/struktur-organisasi', [InformasiController::class, 'strukturOrganisasi'])->name('struktur-organisasi');
});


// Deprecated (keamanan): jangan expose migrate via GET/public.
