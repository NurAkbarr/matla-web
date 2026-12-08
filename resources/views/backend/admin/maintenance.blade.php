@extends('layouts.backend')

@section('title', 'Maintenance')
@section('breadcrumb', 'Maintenance')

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
@endphp

<div class="max-w-4xl space-y-6">
    <div class="bg-white p-6 md:p-8 rounded-[2rem] shadow-sm border border-gray-100">
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
            <div>
                <h3 class="text-xl md:text-2xl font-extrabold text-gray-900">Maintenance Tools</h3>
                <p class="text-sm text-gray-500 mt-1 font-semibold">
                    Menu ini hanya untuk <span class="font-black">super admin</span>. Pastikan situs sudah menggunakan HTTPS.
                </p>
            </div>

            <!-- Environment & APP_DEBUG Status Pills -->
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <span class="px-3 py-1.5 rounded-xl text-[11px] font-black uppercase tracking-wider bg-gray-100 text-gray-700 border border-gray-200">
                    ENV: {{ $logMeta['app_env'] }}
                </span>
                @if($logMeta['app_debug'])
                    <span class="px-3 py-1.5 rounded-xl text-[11px] font-black uppercase tracking-wider bg-red-50 text-red-700 border border-red-200">
                        APP_DEBUG: ON (Matikan di Production)
                    </span>
                @else
                    <span class="px-3 py-1.5 rounded-xl text-[11px] font-black uppercase tracking-wider bg-emerald-50 text-emerald-800 border border-emerald-200">
                        APP_DEBUG: OFF (Aman)
                    </span>
                @endif
            </div>
        </div>

        <div class="mt-6 space-y-6">
            {{-- 1. MIGRATE --}}
            <div class="p-5 rounded-2xl border border-gray-100 bg-gray-50">
                <h4 class="text-sm font-black text-gray-900 uppercase tracking-widest">Jalankan Migration</h4>
                <p class="text-xs text-gray-500 mt-2 font-semibold">
                    Menjalankan <code class="px-1 py-0.5 bg-white rounded border">php artisan migrate --force</code>.
                </p>

                <form method="POST" action="{{ route('maintenance.migrate') }}" id="form-migrate" class="mt-4 flex flex-col sm:flex-row gap-3 sm:items-end">
                    @csrf
                    <div class="flex-1">
                        <label class="block text-[10px] font-black text-gray-500 uppercase tracking-widest mb-2">Maintenance Token</label>
                        <input
                            type="password"
                            name="token"
                            autocomplete="off"
                            required
                            placeholder="Isi MAINTENANCE_TOKEN"
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"
                        />
                    </div>
                    <button
                        type="button"
                        onclick="handleMaintenance('form-migrate', 'Jalankan migration sekarang?')"
                        class="px-5 py-3 rounded-xl bg-primary text-white font-black uppercase tracking-widest text-[10px] hover:bg-primary-dark transition-all shadow-lg shadow-primary/15 cursor-pointer"
                    >
                        Migrate
                    </button>
                </form>
            </div>

            {{-- 2. CLEAR CACHE --}}
            <div class="p-5 rounded-2xl border border-gray-100 bg-gray-50">
                <h4 class="text-sm font-black text-gray-900 uppercase tracking-widest">Clear Cache</h4>
                <p class="text-xs text-gray-500 mt-2 font-semibold">
                    Menjalankan <code class="px-1 py-0.5 bg-white rounded border">php artisan optimize:clear</code>.
                </p>

                <form method="POST" action="{{ route('maintenance.clear_cache') }}" id="form-cache" class="mt-4 flex flex-col sm:flex-row gap-3 sm:items-end">
                    @csrf
                    <div class="flex-1">
                        <label class="block text-[10px] font-black text-gray-500 uppercase tracking-widest mb-2">Maintenance Token</label>
                        <input
                            type="password"
                            name="token"
                            autocomplete="off"
                            required
                            placeholder="Isi MAINTENANCE_TOKEN"
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"
                        />
                    </div>
                    <button
                        type="button"
                        onclick="handleMaintenance('form-cache', 'Bersihkan cache sekarang?')"
                        class="px-5 py-3 rounded-xl bg-gray-900 text-white font-black uppercase tracking-widest text-[10px] hover:bg-black transition-all shadow-lg shadow-gray-900/15 cursor-pointer"
                    >
                        Clear Cache
                    </button>
                </form>
            </div>

            {{-- 3. ERROR LOG VIEWER (KHUSUS SUPER ADMIN) --}}
            <div class="p-5 rounded-2xl border border-emerald-200/80 bg-emerald-50/40" id="error-log-panel">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div>
                        <h4 class="text-sm font-black text-gray-900 uppercase tracking-widest">Error Log Terbaru (laravel.log)</h4>
                        <p class="text-xs text-gray-600 mt-1.5 font-semibold">
                            Membaca maksimal 20 catatan terbaru dari <code class="px-1 py-0.5 bg-white rounded border">storage/logs/laravel.log</code> agar error tetap bisa dipantau meski <code class="px-1 py-0.5 bg-white rounded border">APP_DEBUG=false</code>.
                        </p>
                    </div>
                    <div class="text-xs font-bold text-gray-600 bg-white px-3 py-1.5 rounded-xl border border-gray-200 shrink-0 tabular-nums">
                        Ukuran: <span class="text-gray-900">{{ $logMeta['size_human'] }}</span>
                        @if($logMeta['updated_at'])
                            <span class="mx-1 text-gray-300">&middot;</span>
                            <span>{{ $logMeta['updated_at'] }}</span>
                        @endif
                    </div>
                </div>

                <!-- Read Log Form -->
                <form method="POST" action="{{ route('maintenance.read_logs') }}#error-log-panel" class="mt-4 grid grid-cols-1 sm:grid-cols-12 gap-3 sm:items-end">
                    @csrf
                    <div class="sm:col-span-6">
                        <label for="log-read-token" class="block text-[10px] font-black text-gray-500 uppercase tracking-widest mb-2">Maintenance Token</label>
                        <input
                            id="log-read-token"
                            type="password"
                            name="token"
                            autocomplete="off"
                            required
                            placeholder="Isi MAINTENANCE_TOKEN"
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"
                        />
                    </div>
                    <div class="sm:col-span-3">
                        <label for="log-level-filter" class="block text-[10px] font-black text-gray-500 uppercase tracking-widest mb-2">Filter Level</label>
                        <select
                            id="log-level-filter"
                            name="level"
                            class="w-full px-3.5 py-3 rounded-xl border border-gray-200 bg-white text-sm font-semibold text-gray-800 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"
                        >
                            <option value="all" {{ $logFilter === 'all' ? 'selected' : '' }}>Semua Level</option>
                            <option value="error" {{ $logFilter === 'error' ? 'selected' : '' }}>Error Saja</option>
                        </select>
                    </div>
                    <div class="sm:col-span-3">
                        <button
                            type="submit"
                            class="w-full px-5 py-3 rounded-xl bg-primary text-white font-black uppercase tracking-widest text-[10px] hover:bg-primary-dark transition-all shadow-lg shadow-primary/15 cursor-pointer"
                        >
                            Baca Error Log
                        </button>
                    </div>
                </form>

                <!-- Rendered Log Entries -->
                @if($logEntries !== null)
                    <div class="mt-5 pt-5 border-t border-emerald-200/70">
                        @if(empty($logEntries))
                            <div class="p-5 rounded-xl bg-white border border-gray-200 text-center">
                                <p class="text-sm font-extrabold text-gray-900">Tidak ada catatan error</p>
                                <p class="text-xs text-gray-500 mt-1 font-medium">
                                    File <code class="px-1 py-0.5 bg-gray-100 rounded">laravel.log</code> kosong atau tidak ada entri yang cocok dengan filter.
                                </p>
                            </div>
                        @else
                            <div class="flex items-center justify-between mb-3">
                                <p class="text-xs font-extrabold uppercase tracking-wider text-gray-700">
                                    Menampilkan {{ count($logEntries) }} log terbaru (urutan paling baru di atas)
                                </p>
                            </div>

                            <div class="space-y-3">
                                @foreach($logEntries as $idx => $entry)
                                    @php
                                        $levelStyle = match($entry['level']) {
                                            'ERROR', 'CRITICAL', 'ALERT', 'EMERGENCY' => 'bg-red-100 text-red-800 border-red-200',
                                            'WARNING' => 'bg-amber-100 text-amber-900 border-amber-200',
                                            default => 'bg-slate-100 text-slate-700 border-slate-200',
                                        };
                                    @endphp
                                    <div
                                        class="rounded-xl bg-white border border-gray-200 overflow-hidden"
                                        x-data="{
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
                                        }"
                                    >
                                        <div class="p-3.5 sm:p-4 flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                                            <div class="min-w-0 flex-1">
                                                <div class="flex flex-wrap items-center gap-2 mb-1.5">
                                                    <span class="px-2 py-0.5 rounded-md border text-[10px] font-black uppercase tracking-wider {{ $levelStyle }}">
                                                        {{ $entry['level'] }}
                                                    </span>
                                                    <span class="font-mono text-[11px] font-bold text-gray-500">
                                                        {{ $entry['timestamp'] }}
                                                    </span>
                                                    <span class="text-[11px] font-semibold text-gray-400">
                                                        {{ $entry['env'] }}
                                                    </span>
                                                </div>
                                                <p class="text-xs sm:text-sm font-bold text-gray-900 break-words leading-snug">
                                                    {{ $entry['message'] }}
                                                </p>
                                            </div>

                                            <div class="flex items-center gap-2 shrink-0">
                                                <button
                                                    type="button"
                                                    @click="copyRaw()"
                                                    class="px-3 py-1.5 rounded-lg border border-gray-200 bg-gray-50 hover:bg-gray-100 text-[11px] font-bold text-gray-700 cursor-pointer"
                                                    x-text="copied ? 'Tersalin!' : 'Salin'"
                                                ></button>
                                                @if($entry['trace'] !== '')
                                                    <button
                                                        type="button"
                                                        @click="open = !open"
                                                        class="px-3 py-1.5 rounded-lg bg-gray-900 hover:bg-black text-[11px] font-bold text-white cursor-pointer"
                                                        x-text="open ? 'Tutup Detail' : 'Lihat Detail'"
                                                    ></button>
                                                @endif
                                            </div>
                                        </div>

                                        @if($entry['trace'] !== '')
                                            <div x-show="open" x-cloak class="border-t border-gray-200 bg-[#0F172A] text-[#E2E8F0] p-4 overflow-x-auto">
                                                <pre class="text-[11px] leading-relaxed font-mono whitespace-pre-wrap break-words">{{ $entry['trace'] }}</pre>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endif

                <!-- Optional Clear Log Action -->
                <details class="mt-4 pt-4 border-t border-emerald-200/60">
                    <summary class="text-xs font-extrabold text-gray-600 hover:text-gray-900 cursor-pointer select-none">
                        Kosongkan file laravel.log (jika ukuran sudah besar)
                    </summary>
                    <form method="POST" action="{{ route('maintenance.clear_logs') }}" id="form-clear-logs" class="mt-3 flex flex-col sm:flex-row gap-3 sm:items-end">
                        @csrf
                        <div class="flex-1">
                            <label class="block text-[10px] font-black text-gray-500 uppercase tracking-widest mb-2">Maintenance Token</label>
                            <input
                                type="password"
                                name="token"
                                autocomplete="off"
                                required
                                placeholder="Isi MAINTENANCE_TOKEN"
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-white focus:outline-none focus:ring-2 focus:ring-red-200 focus:border-red-500"
                            />
                        </div>
                        <button
                            type="button"
                            onclick="handleMaintenance('form-clear-logs', 'Kosongkan seluruh isi storage/logs/laravel.log sekarang?')"
                            class="px-5 py-2.5 rounded-xl bg-red-600 text-white font-black uppercase tracking-widest text-[10px] hover:bg-red-700 transition-all cursor-pointer"
                        >
                            Kosongkan Log
                        </button>
                    </form>
                </details>
            </div>

            {{-- 4. GIT REPAIR --}}
            <div class="p-5 rounded-2xl border border-slate-200 bg-slate-100">
                <h4 class="text-sm font-black text-slate-900 uppercase tracking-widest">Git Repair (Discard Server Changes)</h4>
                <p class="text-xs text-slate-500 mt-2 font-semibold">
                    Gunakan ini jika muncul error <span class="text-red-500 italic">"local changes would be overwritten by merge"</span> saat deploy.
                    Semua perubahan manual di File Manager server akan <span class="text-red-600 font-black">DIHAPUS</span>.
                </p>

                <form method="POST" action="{{ route('maintenance.git_reset') }}" id="form-git-reset" class="mt-4 flex flex-col sm:flex-row gap-3 sm:items-end">
                    @csrf
                    <div class="flex-1">
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Maintenance Token</label>
                        <input
                            type="password"
                            name="token"
                            autocomplete="off"
                            required
                            placeholder="Isi MAINTENANCE_TOKEN"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white focus:outline-none focus:ring-2 focus:ring-slate-500/20 focus:border-slate-500"
                        />
                    </div>
                    <button
                        type="button"
                        onclick="handleMaintenance('form-git-reset', 'Anda akan membuang semua perubahan manual di server agar bisa Deploy ulang. Lanjutkan?')"
                        class="px-5 py-3 rounded-xl bg-slate-800 text-white font-black uppercase tracking-widest text-[10px] hover:bg-black transition-all shadow-lg shadow-slate-800/15 cursor-pointer"
                    >
                        Reset Git Server
                    </button>
                </form>
            </div>

            {{-- 5. SECURITY NOTES --}}
            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5">
                <h4 class="text-sm font-black text-amber-900 uppercase tracking-widest">Catatan Keamanan</h4>
                <ul class="mt-3 text-xs text-amber-900/80 font-semibold space-y-2 list-disc pl-5">
                    <li>Jangan bagikan token. Simpan hanya di <code class="px-1 py-0.5 bg-white rounded border">.env</code> production.</li>
                    <li>Pastikan <code class="px-1 py-0.5 bg-white rounded border">APP_DEBUG=false</code> di production, lalu pantau error lewat panel Error Log di atas.</li>
                    <li>Jika token bocor, segera ganti nilainya di <code class="px-1 py-0.5 bg-white rounded border">.env</code> lalu klik Clear Cache.</li>
                </ul>
            </div>
        </div>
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
            confirmButtonColor: '#10b981',
            cancelButtonColor: '#374151',
            confirmButtonText: 'Ya, Jalankan!',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            customClass: {
                popup: 'rounded-[2rem]'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Memproses...',
                    text: 'Mohon tunggu sebentar',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    },
                    customClass: {
                        popup: 'rounded-[2rem]'
                    }
                });
                document.getElementById(formId).submit();
            }
        });
    }
</script>
@endsection
