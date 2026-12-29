@extends('layouts.backend')

@section('title', 'Email Pengumuman')
@section('breadcrumb', 'Konten / Email Pengumuman')

@section('content')
<div class="space-y-5">
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="min-w-0">
            <h1 class="text-[22px] font-bold text-[#111915] tracking-[-0.02em] leading-tight">Email Pengumuman</h1>
            <p class="mt-1 text-[13px] text-[#5F7068]">Kirim informasi dan pengumuman resmi via email secara massal atau terjadwal.</p>
        </div>
        <a href="{{ route('backend.admin.pengumuman.create') }}" class="admin-btn-primary shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
            <span>Buat Pengumuman</span>
        </a>
    </div>

    @if(session('success'))
        <div class="admin-alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="admin-alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Unified KPI Strip --}}
    <div class="admin-panel overflow-hidden">
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 divide-y sm:divide-y-0 sm:divide-x divide-[#EAEFED]">
            <div class="px-5 py-3.5">
                <span class="block text-[11.5px] font-semibold text-[#5F7068] uppercase tracking-[0.02em]">Total Blast</span>
                <span class="mt-1.5 block text-[24px] font-bold text-[#111915] tabular-nums leading-none">{{ $metrics['total'] }}</span>
            </div>
            <div class="px-5 py-3.5">
                <span class="block text-[11.5px] font-semibold text-[#5F7068] uppercase tracking-[0.02em]">Selesai</span>
                <span class="mt-1.5 block text-[24px] font-bold text-[#0B4F30] tabular-nums leading-none">{{ $metrics['completed'] }}</span>
            </div>
            <div class="px-5 py-3.5">
                <span class="block text-[11.5px] font-semibold text-[#5F7068] uppercase tracking-[0.02em]">Dijadwalkan</span>
                <span class="mt-1.5 block text-[24px] font-bold text-[#854D0E] tabular-nums leading-none">{{ $metrics['scheduled'] }}</span>
            </div>
            <div class="px-5 py-3.5">
                <span class="block text-[11.5px] font-semibold text-[#5F7068] uppercase tracking-[0.02em]">Draft</span>
                <span class="mt-1.5 block text-[24px] font-bold text-[#43524B] tabular-nums leading-none">{{ $metrics['draft'] }}</span>
            </div>
            <div class="px-5 py-3.5 col-span-2 sm:col-span-1 bg-[#FAFBFB]">
                <span class="block text-[11.5px] font-semibold text-[#5F7068] uppercase tracking-[0.02em]">Email Terkirim</span>
                <div class="mt-1.5 flex items-baseline gap-1.5">
                    <span class="text-[24px] font-bold text-[#0B4F30] tabular-nums leading-none">{{ number_format($metrics['total_sent'], 0, ',', '.') }}</span>
                    <span class="text-[12px] text-[#5F7068]">pesan</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Table Panel --}}
    <div class="admin-panel overflow-hidden">
        {{-- Filter Bar --}}
        <div class="px-5 py-3.5 border-b border-[#EAEFED] bg-[#FAFBFB]">
            <form method="GET" action="{{ route('backend.admin.pengumuman.index') }}" class="flex flex-col md:flex-row md:items-center gap-2.5">
                <div class="relative flex-1">
                    <svg class="w-3.5 h-3.5 text-[#5F7068] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z" /></svg>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul atau isi pengumuman..." class="admin-input w-full pl-8 pr-3">
                </div>

                <select name="status" class="admin-select px-3 min-w-[155px] cursor-pointer">
                    <option value="all">Semua Status</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai Terkirim</option>
                    <option value="scheduled" {{ request('status') === 'scheduled' ? 'selected' : '' }}>Dijadwalkan</option>
                    <option value="sending" {{ request('status') === 'sending' ? 'selected' : '' }}>Sedang Mengirim</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Gagal</option>
                </select>

                <select name="target" class="admin-select px-3 min-w-[155px] cursor-pointer">
                    <option value="all">Semua Target</option>
                    <option value="semua" {{ request('target') === 'semua' ? 'selected' : '' }}>Semua Pengguna</option>
                    <option value="mahasiswa" {{ request('target') === 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                    <option value="dosen" {{ request('target') === 'dosen' ? 'selected' : '' }}>Dosen</option>
                    <option value="admin" {{ request('target') === 'admin' ? 'selected' : '' }}>Admin &amp; Staff</option>
                    <option value="custom_email" {{ request('target') === 'custom_email' ? 'selected' : '' }}>Email Kustom</option>
                </select>

                <button type="submit" class="admin-btn-primary h-[34px]">Filter</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>Judul &amp; Ringkasan</th>
                        <th>Target</th>
                        <th>Waktu Kirim</th>
                        <th class="text-center">Statistik</th>
                        <th class="text-center">Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengumumans as $item)
                    @php
                        $targetLabel = match ($item->target_role) {
                            'semua' => ['Semua Civitas', 'ui-badge-dsn'],
                            'mahasiswa' => ['Mahasiswa', 'ui-badge-mhs'],
                            'dosen' => ['Dosen', 'ui-badge-adm'],
                            'admin' => ['Admin & Staff', 'ui-badge-warning'],
                            default => ['Email Kustom', 'ui-badge-neutral'],
                        };
                        $statusMeta = match ($item->status) {
                            'completed' => ['Selesai', 'ui-badge-success'],
                            'scheduled' => ['Terjadwal', 'ui-badge-warning'],
                            'sending' => ['Mengirim', 'ui-badge-dsn'],
                            'failed' => ['Gagal', 'ui-badge-danger'],
                            default => ['Draft', 'ui-badge-neutral'],
                        };
                    @endphp
                    <tr>
                        <td class="max-w-sm">
                            <a href="{{ route('backend.admin.pengumuman.show', $item) }}" class="font-semibold text-[#111915] hover:text-[#0B4F30] text-[13px] line-clamp-1">
                                {{ $item->judul }}
                            </a>
                            <p class="text-[12px] text-[#5F7068] line-clamp-1 mt-0.5">{{ Str::limit(strip_tags($item->konten), 85) }}</p>
                            <span class="text-[11px] text-[#5F7068]">Oleh {{ $item->creator->name ?? 'Admin' }} &middot; {{ $item->created_at->diffForHumans() }}</span>
                        </td>
                        <td class="whitespace-nowrap">
                            <span class="ui-badge {{ $targetLabel[1] }}">{{ $targetLabel[0] }}</span>
                        </td>
                        <td class="whitespace-nowrap text-[12px] tabular-nums">
                            @if($item->sent_at)
                                <div class="font-semibold text-[#0B4F30]">{{ $item->sent_at->format('d M Y, H:i') }} WIB</div>
                                <div class="text-[11px] text-[#5F7068]">Terkirim</div>
                            @elseif($item->scheduled_at)
                                <div class="font-semibold text-[#854D0E]">{{ $item->scheduled_at->format('d M Y, H:i') }} WIB</div>
                                <div class="text-[11px] text-[#5F7068]">Terjadwal</div>
                            @else
                                <span class="text-[#5F7068]">Belum dikirim</span>
                            @endif
                        </td>
                        <td class="text-center whitespace-nowrap tabular-nums text-[12px]">
                            <span class="font-semibold text-[#111915]" title="Total Target">{{ $item->total_penerima }}</span>
                            @if($item->total_berhasil > 0)
                                <span class="ml-1.5 text-[#0F5132] font-semibold" title="Berhasil">{{ $item->total_berhasil }} ok</span>
                            @endif
                            @if($item->total_gagal > 0)
                                <span class="ml-1.5 text-[#B42318] font-semibold" title="Gagal">{{ $item->total_gagal }} gagal</span>
                            @endif
                        </td>
                        <td class="text-center whitespace-nowrap">
                            <span class="ui-badge {{ $statusMeta[1] }}">{{ $statusMeta[0] }}</span>
                        </td>
                        <td class="text-right whitespace-nowrap">
                            <div class="inline-flex items-center justify-end gap-1.5">
                                <a href="{{ route('backend.admin.pengumuman.show', $item) }}" class="admin-icon-btn" title="Detail & Log Pengiriman">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                </a>

                                @if(in_array($item->status, ['draft', 'scheduled', 'failed']))
                                <form action="{{ route('backend.admin.pengumuman.send-now', $item) }}" method="POST" class="inline" onsubmit="return confirm('Kirim email pengumuman ini sekarang juga ke seluruh target penerima?')">
                                    @csrf
                                    <button type="submit" class="admin-icon-btn" title="Kirim Sekarang">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" /></svg>
                                    </button>
                                </form>
                                @endif

                                @if($item->status !== 'sending')
                                <form action="{{ route('backend.admin.pengumuman.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus data pengumuman ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="admin-icon-btn is-danger" title="Hapus">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-10 text-center text-[13px] text-[#5F7068]">
                            Belum ada email pengumuman. <a href="{{ route('backend.admin.pengumuman.create') }}" class="text-[#0B4F30] font-semibold hover:underline">Buat pengumuman baru</a>.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pengumumans->hasPages())
        <div class="px-5 py-3.5 border-t border-[#EAEFED] bg-[#FAFBFB]">
            {{ $pengumumans->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
