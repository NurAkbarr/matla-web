@extends('layouts.backend')

@section('title', 'Maintenance Tools')
@section('breadcrumb', 'System / Maintenance')

@section('content')
@php
    $logMeta = $logMeta ?? [
        'exists' => is_file(storage_path('logs/laravel.log')),
        'size_human' => is_file(storage_path('logs/laravel.log')) ? number_format(filesize(storage_path('logs/laravel.log')) / 1024, 1, ',', '.') . ' KB' : '0 B',
        'updated_at' => is_file(storage_path('logs/laravel.log')) ? date('d M Y, H:i:s', (int) filemtime(storage_path('logs/laravel.log'))) : null,
        'app_env' => (string) config('app.env', 'production'),
        'app_debug' => (bool) config('app.debug', false),
    ];
    $logEntries = $logEntries ?? null;
    $logFilter = $logFilter ?? 'all';
    $cacheStatus = $cacheStatus ?? [
        'config_cached' => app()->configurationIsCached(),
        'routes_cached' => app()->routesAreCached(),
        'views_cached_count' => count(glob(storage_path('framework/views/*.php')) ?: []),
    ];
@endphp

<div class="max-w-4xl space-y-5">
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="min-w-0">
            <h1 class="text-[22px] font-bold text-[#111915] tracking-[-0.02em] leading-tight">Maintenance Tools</h1>
            <p class="mt-1 text-[13px] text-[#5F7068]">Khusus <strong>super admin</strong>. Pastikan akses dilakukan melalui HTTPS.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <span class="ui-badge ui-badge-neutral uppercase">ENV: {{ $logMeta['app_env'] }}</span>
            @if($logMeta['app_debug'])
                <span class="ui-badge ui-badge-danger">APP_DEBUG: ON</span>
            @else
                <span class="ui-badge ui-badge-success">APP_DEBUG: OFF (Aman)</span>
            @endif
        </div>
    </div>

    {{-- Operational Commands Panel (No Nested Cards, Clean Hairline Dividers) --}}
    <div class="admin-panel divide-y divide-[#EAEFED] overflow-hidden">
        {{-- 1. MIGRATE --}}
        <div class="p-5">
            <h2 class="text-[14px] font-semibold text-[#111915]">Jalankan Migration</h2>
            <p class="text-[12.5px] text-[#5F7068] mt-1">
                Menjalankan <code class="px-1.5 py-0.5 bg-[#F2F5F3] border border-[#DCE2DF] rounded text-[11.5px] font-mono text-[#111915]">php artisan migrate --force</code>.
            </p>
            <form method="POST" action="{{ route('maintenance.migrate') }}" id="form-migrate" class="mt-3.5 flex flex-col sm:flex-row gap-2.5 sm:items-end">
                @csrf
                <div class="flex-1">
                    <label class="block text-[11.5px] font-semibold text-[#43524B] mb-1">Maintenance Token</label>
                    <input type="password" name="token" autocomplete="off" required placeholder="Isi MAINTENANCE_TOKEN" class="admin-input w-full px-3">
                </div>
                <button type="button" onclick="handleMaintenance('form-migrate', 'Jalankan migration sekarang?')" class="admin-btn-primary h-[34px]">
                    Jalankan Migrate
                </button>
            </form>
        </div>

        {{-- 2. OPTIMIZE CACHE --}}
        <div class="p-5">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h2 class="text-[14px] font-semibold text-[#111915]">Optimize Cache (Produksi)</h2>
                    <p class="text-[12.5px] text-[#5F7068] mt-1">
                        Menjalankan <code class="px-1.5 py-0.5 bg-[#F2F5F3] border border-[#DCE2DF] rounded text-[11.5px] font-mono text-[#111915]">config:cache</code>,
                        <code class="px-1.5 py-0.5 bg-[#F2F5F3] border border-[#DCE2DF] rounded text-[11.5px] font-mono text-[#111915]">route:cache</code>, dan
                        <code class="px-1.5 py-0.5 bg-[#F2F5F3] border border-[#DCE2DF] rounded text-[11.5px] font-mono text-[#111915]">view:cache</code>
                        agar Laravel tidak membaca ulang file konfigurasi, route, dan Blade di setiap request.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-1.5 shrink-0">
                    <span class="ui-badge {{ $cacheStatus['config_cached'] ? 'ui-badge-success' : 'ui-badge-neutral' }}">
                        Config: {{ $cacheStatus['config_cached'] ? 'Cached' : 'Off' }}
                    </span>
                    <span class="ui-badge {{ $cacheStatus['routes_cached'] ? 'ui-badge-success' : 'ui-badge-neutral' }}">
                        Route: {{ $cacheStatus['routes_cached'] ? 'Cached' : 'Off' }}
                    </span>
                    <span class="ui-badge {{ $cacheStatus['views_cached_count'] > 0 ? 'ui-badge-success' : 'ui-badge-neutral' }} tabular-nums">
                        View: {{ $cacheStatus['views_cached_count'] }} file
                    </span>
                </div>
            </div>
            <form method="POST" action="{{ route('maintenance.optimize') }}" id="form-optimize" class="mt-3.5 flex flex-col sm:flex-row gap-2.5 sm:items-end">
                @csrf
                <div class="flex-1">
                    <label class="block text-[11.5px] font-semibold text-[#43524B] mb-1">Maintenance Token</label>
                    <input type="password" name="token" autocomplete="off" required placeholder="Isi MAINTENANCE_TOKEN" class="admin-input w-full px-3">
                </div>
                <button type="button" onclick="handleMaintenance('form-optimize', 'Aktifkan cache produksi (Config, Route, View) sekarang?')" class="admin-btn-primary h-[34px]">
                    Jalankan Optimize Cache
                </button>
            </form>
        </div>

        {{-- 3. CLEAR CACHE --}}
        <div class="p-5">
            <h2 class="text-[14px] font-semibold text-[#111915]">Clear Cache</h2>
            <p class="text-[12.5px] text-[#5F7068] mt-1">
                Menjalankan <code class="px-1.5 py-0.5 bg-[#F2F5F3] border border-[#DCE2DF] rounded text-[11.5px] font-mono text-[#111915]">php artisan optimize:clear</code>.
            </p>
            <form method="POST" action="{{ route('maintenance.clear_cache') }}" id="form-cache" class="mt-3.5 flex flex-col sm:flex-row gap-2.5 sm:items-end">
                @csrf
                <div class="flex-1">
                    <label class="block text-[11.5px] font-semibold text-[#43524B] mb-1">Maintenance Token</label>
                    <input type="password" name="token" autocomplete="off" required placeholder="Isi MAINTENANCE_TOKEN" class="admin-input w-full px-3">
                </div>
                <button type="button" onclick="handleMaintenance('form-cache', 'Bersihkan cache sekarang?')" class="admin-btn-secondary h-[34px] font-semibold text-[#111915]">
                    Clear Cache
                </button>
            </form>
        </div>

        {{-- 4. GIT REPAIR --}}
        <div class="p-5">
            <h2 class="text-[14px] font-semibold text-[#111915]">Git Repair (Discard Server Changes)</h2>
            <p class="text-[12.5px] text-[#5F7068] mt-1">
                Gunakan jika muncul error <span class="text-[#B42318]">"local changes would be overwritten by merge"</span> saat deploy. Perubahan manual di server akan dihapus.
            </p>
            <form method="POST" action="{{ route('maintenance.git_reset') }}" id="form-git-reset" class="mt-3.5 flex flex-col sm:flex-row gap-2.5 sm:items-end">
                @csrf
                <div class="flex-1">
                    <label class="block text-[11.5px] font-semibold text-[#43524B] mb-1">Maintenance Token</label>
                    <input type="password" name="token" autocomplete="off" required placeholder="Isi MAINTENANCE_TOKEN" class="admin-input w-full px-3">
                </div>
                <button type="button" onclick="handleMaintenance('form-git-reset', 'Anda akan membuang semua perubahan manual di server agar bisa Deploy ulang. Lanjutkan?')" class="admin-btn-danger h-[34px]">
                    Reset Git Server
                </button>
            </form>
        </div>
    </div>

    {{-- Error Log Viewer Panel --}}
    <div class="admin-panel overflow-hidden" id="error-log-panel">
        <div class="px-5 py-3.5 border-b border-[#EAEFED] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="text-[14px] font-semibold text-[#111915]">Error Log Terbaru (laravel.log)</h2>
                <p class="text-[12px] text-[#5F7068] mt-0.5">Maksimal 20 entri terbaru dari <code class="font-mono text-[11px]">storage/logs/laravel.log</code>.</p>
            </div>
            <div class="text-[12px] text-[#5F7068] tabular-nums shrink-0">
                Ukuran: <strong class="text-[#111915]">{{ $logMeta['size_human'] }}</strong>
                @if($logMeta['updated_at'])
                    <span class="mx-1 text-[#C6D0CA]">&middot;</span>{{ $logMeta['updated_at'] }}
                @endif
            </div>
        </div>

        <div class="p-5">
            <form method="POST" action="{{ route('maintenance.read_logs') }}#error-log-panel" class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 sm:items-end">
                @csrf
                <div class="sm:col-span-6">
                    <label for="log-read-token" class="block text-[11.5px] font-semibold text-[#43524B] mb-1">Maintenance Token</label>
                    <input id="log-read-token" type="password" name="token" autocomplete="off" required placeholder="Isi MAINTENANCE_TOKEN" class="admin-input w-full px-3">
                </div>
                <div class="sm:col-span-3">
                    <label for="log-level-filter" class="block text-[11.5px] font-semibold text-[#43524B] mb-1">Filter Level</label>
                    <select id="log-level-filter" name="level" class="admin-select w-full px-3">
                        <option value="all" {{ $logFilter === 'all' ? 'selected' : '' }}>Semua Level</option>
                        <option value="error" {{ $logFilter === 'error' ? 'selected' : '' }}>Error Saja</option>
                    </select>
                </div>
                <div class="sm:col-span-3">
                    <button type="submit" class="admin-btn-primary w-full h-[34px]">Baca Error Log</button>
                </div>
            </form>

            @if($logEntries !== null)
                <div class="mt-5 pt-4 border-t border-[#EAEFED]">
                    @if(empty($logEntries))
                        <p class="py-6 text-center text-[13px] text-[#5F7068]">Tidak ada catatan error di laravel.log.</p>
                    @else
                        <p class="text-[12px] font-semibold text-[#5F7068] mb-3 tabular-nums">
                            Menampilkan {{ count($logEntries) }} log terbaru (paling baru di atas)
                        </p>
                        <div class="border border-[#DCE2DF] rounded-[6px] divide-y divide-[#EAEFED] overflow-hidden">
                            @foreach($logEntries as $idx => $entry)
                                @php
                                    $levelStyle = match($entry['level']) {
                                        'ERROR', 'CRITICAL', 'ALERT', 'EMERGENCY' => 'ui-badge-danger',
                                        'WARNING' => 'ui-badge-warning',
                                        default => 'ui-badge-neutral',
                                    };
                                @endphp
                                <div x-data="{
                                        open: {{ $idx === 0 ? 'true' : 'false' }},
                                        copied: false,
                                        copyRaw() {
                                            const text = @js($entry['raw']);
                                            if (navigator.clipboard && navigator.clipboard.writeText) {
                                                navigator.clipboard.writeText(text);
                                            }
                                            this.copied = true;
                                            setTimeout(() => { this.copied = false; }, 2000);
                                        }
                                    }">
                                    <div class="p-3.5 flex flex-col sm:flex-row sm:items-start justify-between gap-3 bg-[#FFFFFF]">
                                        <div class="min-w-0 flex-1">
                                            <div class="flex flex-wrap items-center gap-2 mb-1">
                                                <span class="ui-badge {{ $levelStyle }}">{{ $entry['level'] }}</span>
                                                <span class="font-mono text-[11.5px] text-[#5F7068]">{{ $entry['timestamp'] }}</span>
                                                <span class="text-[11px] text-[#5F7068]">{{ $entry['env'] }}</span>
                                            </div>
                                            <p class="text-[13px] font-medium text-[#111915] break-words leading-snug">{{ $entry['message'] }}</p>
                                        </div>

                                        <div class="flex items-center gap-1.5 shrink-0">
                                            <button type="button" @click="copyRaw()" class="admin-btn-secondary h-7 px-2.5 text-[11.5px]" x-text="copied ? 'Tersalin' : 'Salin'"></button>
                                            @if($entry['trace'] !== '')
                                                <button type="button" @click="open = !open" class="admin-btn-primary h-7 px-2.5 text-[11.5px]" x-text="open ? 'Tutup' : 'Detail'"></button>
                                            @endif
                                        </div>
                                    </div>

                                    @if($entry['trace'] !== '')
                                        <div x-show="open" x-cloak class="border-t border-[#DCE2DF] bg-[#111915] text-[#E2E7E4] p-3.5 overflow-x-auto">
                                            <pre class="text-[11px] leading-relaxed font-mono whitespace-pre-wrap break-words">{{ $entry['trace'] }}</pre>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif

            <details class="mt-4 pt-4 border-t border-[#EAEFED]">
                <summary class="text-[12.5px] font-semibold text-[#5F7068] hover:text-[#111915] cursor-pointer select-none">
                    Kosongkan file laravel.log
                </summary>
                <form method="POST" action="{{ route('maintenance.clear_logs') }}" id="form-clear-logs" class="mt-3 flex flex-col sm:flex-row gap-2.5 sm:items-end">
                    @csrf
                    <div class="flex-1">
                        <label class="block text-[11.5px] font-semibold text-[#43524B] mb-1">Maintenance Token</label>
                        <input type="password" name="token" autocomplete="off" required placeholder="Isi MAINTENANCE_TOKEN" class="admin-input w-full px-3">
                    </div>
                    <button type="button" onclick="handleMaintenance('form-clear-logs', 'Kosongkan seluruh isi storage/logs/laravel.log sekarang?')" class="admin-btn-danger h-[34px]">
                        Kosongkan Log
                    </button>
                </form>
            </details>
        </div>
    </div>

    {{-- Security Notes --}}
    <div class="px-5 py-4 rounded-[8px] border border-[#F2D694] bg-[#FEF7E6] text-[#854D0E]">
        <h3 class="text-[13px] font-semibold">Catatan Keamanan</h3>
        <ul class="mt-2 text-[12.5px] space-y-1 list-disc pl-5">
            <li>Jangan bagikan token. Simpan hanya di file <code class="font-mono text-[11.5px]">.env</code> production.</li>
            <li>Pastikan <code class="font-mono text-[11.5px]">APP_DEBUG=false</code> di production, lalu pantau error lewat panel Error Log di atas.</li>
            <li>Jika token bocor, segera ganti di <code class="font-mono text-[11.5px]">.env</code> lalu jalankan Clear Cache.</li>
        </ul>
    </div>
</div>

<script>
    function handleMaintenance(formId, message) {
        if (typeof Swal === 'undefined') {
            if (confirm(message)) {
                document.getElementById(formId).submit();
            }
            return;
        }

        Swal.fire({
            title: 'Konfirmasi Maintenance',
            text: message,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#0B4F30',
            cancelButtonColor: '#5F7068',
            confirmButtonText: 'Ya, Jalankan',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Memproses...',
                    text: 'Mohon tunggu sebentar',
                    allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading(); }
                });
                document.getElementById(formId).submit();
            }
        });
    }
</script>
@endsection
