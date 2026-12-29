@extends('layouts.backend')

@section('title', 'Dashboard Admin')
@section('breadcrumb', 'Ringkasan Operasional')

@section('content')
@php
    $totalAntrean = $pendaftarBaru + $cutiPending;
    $tanggalHariIni = \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y');

    $pmbRows = $recentActivities->map(function ($a) {
        $statusKey = match ($a->status) {
            'accepted' => 'accepted',
            'rejected' => 'rejected',
            'verified' => 'verified',
            default => 'pending',
        };
        $statusLabel = match ($statusKey) {
            'accepted' => 'Diterima',
            'rejected' => 'Ditolak',
            'verified' => 'Terverifikasi',
            default => 'Menunggu',
        };
        $initials = strtoupper(substr(trim((string) $a->full_name), 0, 1) ?: 'P');

        return [
            'id' => $a->id,
            'code' => (string) $a->registration_code,
            'name' => (string) $a->full_name,
            'initial' => $initials,
            'prodi' => (string) ($a->study_program ?: 'Belum dipilih'),
            'email' => (string) ($a->email ?: '-'),
            'whatsapp' => (string) ($a->whatsapp_number ?: '-'),
            'date_sort' => $a->created_at ? $a->created_at->format('Y-m-d H:i:s') : '',
            'date_display' => $a->created_at ? $a->created_at->locale('id')->translatedFormat('d M Y, H:i') : '-',
            'date_human' => $a->created_at ? $a->created_at->diffForHumans() : '-',
            'status' => $statusKey,
            'status_label' => $statusLabel,
            'notes' => (string) ($a->admin_notes ?: ''),
            'url' => route('backend.admin.pmb.registrations.show', $a->id),
        ];
    })->values();
@endphp

<div
    class="space-y-5"
    x-data="adminDashboardTable(@js($pmbRows))"
    @keydown.escape.window="if (drawerItem) drawerItem = null"
>
    {{-- Page Header --}}
    <section aria-labelledby="dashboard-heading" class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
        <div class="min-w-0">
            <h1 id="dashboard-heading" class="text-[22px] font-bold text-[#111915] tracking-[-0.02em] leading-tight">
                Ringkasan Operasional
            </h1>
            <p class="mt-1 text-[13px] text-[#5F7068] tabular-nums">
                {{ $tanggalHariIni }} &middot;
                @if($totalAntrean > 0)
                    <span class="font-semibold text-[#111915]">{{ $totalAntrean }} item</span> menunggu tindak lanjut.
                @else
                    Semua antrean operasional sudah tertangani.
                @endif
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <a href="{{ route('backend.admin.pmb.settings') }}"
               class="inline-flex items-center gap-2 h-9 px-3.5 rounded-[8px] border text-[12.5px] font-semibold transition-colors {{ $pmbIsOpen ? 'bg-[#ECF7F0] border-[#B7DEC6] text-[#0F5132] hover:bg-[#DFF1E6]' : 'bg-[#FEF2F2] border-[#F5C2C2] text-[#B42318] hover:bg-[#FDE4E4]' }}">
                <span class="w-1.5 h-1.5 rounded-full {{ $pmbIsOpen ? 'bg-[#0B4F30]' : 'bg-[#DC2626]' }}" aria-hidden="true"></span>
                <span>{{ $pmbIsOpen ? 'PMB Dibuka' : 'PMB Ditutup' }}</span>
            </a>

            <a href="{{ route('backend.admin.pmb.registrations.index') }}"
               class="inline-flex items-center justify-center gap-2 h-9 px-4 rounded-[8px] bg-[#0B4F30] hover:bg-[#157347] text-white text-[12.5px] font-semibold transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                <span>Kelola Pendaftar PMB</span>
            </a>
        </div>
    </section>

    {{-- 4 KPI Cards Row --}}
    <section aria-label="Metrik utama kampus" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        {{-- Card 1: PMB Pending --}}
        <a href="{{ route('backend.admin.pmb.registrations.index') }}"
           class="group bg-[#FFFFFF] border border-[#E5EAE7] hover:border-[#B7DEC6] rounded-[12px] p-5 transition-colors flex flex-col justify-between">
            <div class="flex items-start justify-between gap-3">
                <span class="text-[11.5px] font-semibold text-[#5F7068] uppercase tracking-[0.03em] pt-0.5">PMB Pending</span>
                <span class="w-9 h-9 rounded-[10px] bg-[#FEF7E6] border border-[#F5E0B0] text-[#B45309] inline-flex items-center justify-center shrink-0" aria-hidden="true">
                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                </span>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-[28px] font-bold text-[#111915] tabular-nums leading-none">{{ number_format($pendaftarBaru) }}</span>
                <span class="text-[12.5px] text-[#5F7068] tabular-nums">dari {{ number_format($totalPendaftar) }} pendaftar</span>
            </div>
            <span class="mt-3.5 inline-flex items-center gap-1.5 text-[12.5px] font-semibold text-[#0B4F30] group-hover:underline">
                <span>Buka verifikasi PMB</span>
                <span aria-hidden="true">&rarr;</span>
            </span>
        </a>

        {{-- Card 2: Mahasiswa Aktif --}}
        <a href="{{ route('backend.admin.mahasiswa') }}"
           class="group bg-[#FFFFFF] border border-[#E5EAE7] hover:border-[#B7DEC6] rounded-[12px] p-5 transition-colors flex flex-col justify-between">
            <div class="flex items-start justify-between gap-3">
                <span class="text-[11.5px] font-semibold text-[#5F7068] uppercase tracking-[0.03em] pt-0.5">Mahasiswa Aktif</span>
                <span class="w-9 h-9 rounded-[10px] bg-[#ECF7F0] border border-[#C3DFCE] text-[#0F5132] inline-flex items-center justify-center shrink-0" aria-hidden="true">
                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                    </svg>
                </span>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-[28px] font-bold text-[#111915] tabular-nums leading-none">{{ number_format($totalMahasiswa) }}</span>
                <span class="text-[12.5px] text-[#5F7068]">akun terdaftar</span>
            </div>
            <span class="mt-3.5 inline-flex items-center gap-1.5 text-[12.5px] font-semibold text-[#0B4F30] group-hover:underline">
                <span>Lihat direktori</span>
                <span aria-hidden="true">&rarr;</span>
            </span>
        </a>

        {{-- Card 3: Dosen Pengajar --}}
        <a href="{{ route('backend.admin.dosen') }}"
           class="group bg-[#FFFFFF] border border-[#E5EAE7] hover:border-[#B7DEC6] rounded-[12px] p-5 transition-colors flex flex-col justify-between">
            <div class="flex items-start justify-between gap-3">
                <span class="text-[11.5px] font-semibold text-[#5F7068] uppercase tracking-[0.03em] pt-0.5">Dosen Pengajar</span>
                <span class="w-9 h-9 rounded-[10px] bg-[#EEF4FB] border border-[#C2D6EE] text-[#1D4678] inline-flex items-center justify-center shrink-0" aria-hidden="true">
                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                    </svg>
                </span>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-[28px] font-bold text-[#111915] tabular-nums leading-none">{{ number_format($totalDosen) }}</span>
                <span class="text-[12.5px] text-[#5F7068]">tenaga pendidik</span>
            </div>
            <span class="mt-3.5 inline-flex items-center gap-1.5 text-[12.5px] font-semibold text-[#0B4F30] group-hover:underline">
                <span>Kelola pengajar</span>
                <span aria-hidden="true">&rarr;</span>
            </span>
        </a>

        {{-- Card 4: Admin Portal --}}
        <a href="{{ route('backend.admin.users.index') }}"
           class="group bg-[#FFFFFF] border border-[#E5EAE7] hover:border-[#B7DEC6] rounded-[12px] p-5 transition-colors flex flex-col justify-between">
            <div class="flex items-start justify-between gap-3">
                <span class="text-[11.5px] font-semibold text-[#5F7068] uppercase tracking-[0.03em] pt-0.5">Admin Portal</span>
                <span class="w-9 h-9 rounded-[10px] bg-[#F3F1FA] border border-[#D2C9EC] text-[#4C2F85] inline-flex items-center justify-center shrink-0" aria-hidden="true">
                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </span>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-[28px] font-bold text-[#111915] tabular-nums leading-none">{{ number_format($totalAdmin ?? 0) }}</span>
                <span class="text-[12.5px] text-[#5F7068]">pengelola sistem</span>
            </div>
            <span class="mt-3.5 inline-flex items-center gap-1.5 text-[12.5px] font-semibold text-[#0B4F30] group-hover:underline">
                <span>Manajemen akun</span>
                <span aria-hidden="true">&rarr;</span>
            </span>
        </a>
    </section>

    {{-- Main Workspace: Left PMB Table + Right Operational Panels --}}
    <div class="grid grid-cols-1 xl:grid-cols-[minmax(0,1fr)_316px] gap-5 items-start">

        {{-- Left Panel: Pendaftar PMB Terbaru --}}
        <section aria-labelledby="recent-pmb-heading" class="min-w-0 bg-[#FFFFFF] border border-[#E5EAE7] rounded-[12px] overflow-hidden">
            {{-- Panel Header + Search --}}
            <div class="px-5 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2.5 min-w-0">
                    <h2 id="recent-pmb-heading" class="text-[15px] font-semibold text-[#111915] tracking-[-0.01em]">
                        Pendaftar PMB Terbaru
                    </h2>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-[#ECF7F0] text-[#0F5132] text-[11.5px] font-semibold">
                        {{ $pmbGelombang }}
                    </span>
                </div>

                <div class="relative w-full sm:w-60 shrink-0">
                    <svg class="w-3.5 h-3.5 text-[#5F7068] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z" />
                    </svg>
                    <input type="search"
                           x-model="search"
                           placeholder="Cari nama, kode, prodi..."
                           aria-label="Cari pendaftar PMB"
                           class="w-full h-8 pl-8 pr-3 rounded-[8px] bg-[#FAFBFB] border border-[#DCE2DF] text-[12.5px] text-[#111915] placeholder:text-[#5F7068] focus:bg-[#FFFFFF] focus:border-[#157347]">
                </div>
            </div>

            {{-- Flush Bottom-Border Status Filter Tabs --}}
            <div role="tablist" aria-label="Filter status pendaftar" class="px-5 border-b border-[#EEF2F0] flex items-center gap-5 overflow-x-auto overflow-y-hidden">
                <template x-for="tab in tabs" :key="tab.key">
                    <button type="button"
                            role="tab"
                            :aria-selected="statusFilter === tab.key"
                            @click="statusFilter = tab.key"
                            class="pb-2.5 text-[12.5px] font-medium whitespace-nowrap border-b-2 transition-colors cursor-pointer"
                            :class="statusFilter === tab.key ? 'border-[#0B4F30] text-[#0B4F30] font-semibold' : 'border-transparent text-[#43524B] hover:text-[#111915]'">
                        <span x-text="tab.label"></span>
                        <span class="ml-1 text-[11.5px] tabular-nums text-[#5F7068]" x-text="'(' + countByStatus(tab.key) + ')'"></span>
                    </button>
                </template>
            </div>

            {{-- Clean Horizontal-Row Table --}}
            <div class="overflow-x-auto">
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th @click="sortBy('name')" class="cursor-pointer select-none hover:text-[#111915]">
                                Pendaftar <span class="ml-1 text-[10px]" x-text="sortIndicator('name')"></span>
                            </th>
                            <th @click="sortBy('prodi')" class="cursor-pointer select-none hover:text-[#111915]">
                                Program Studi <span class="ml-1 text-[10px]" x-text="sortIndicator('prodi')"></span>
                            </th>
                            <th @click="sortBy('date_sort')" class="cursor-pointer select-none hover:text-[#111915]">
                                Waktu Daftar <span class="ml-1 text-[10px]" x-text="sortIndicator('date_sort')"></span>
                            </th>
                            <th @click="sortBy('status')" class="cursor-pointer select-none hover:text-[#111915]">
                                Status <span class="ml-1 text-[10px]" x-text="sortIndicator('status')"></span>
                            </th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="row in filteredRows" :key="row.id">
                            <tr>
                                <td>
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <span class="w-8 h-8 rounded-[8px] bg-[#ECF7F0] text-[#0F5132] text-[12px] font-bold inline-flex items-center justify-center shrink-0" x-text="row.initial" aria-hidden="true"></span>
                                        <div class="min-w-0">
                                            <div class="font-semibold text-[#111915] text-[13px] truncate" x-text="row.name"></div>
                                            <div class="font-mono text-[11.5px] text-[#5F7068] whitespace-nowrap" x-text="row.code"></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-[#43524B] max-w-[190px] truncate" :title="row.prodi" x-text="row.prodi"></td>
                                <td class="text-[#5F7068] tabular-nums whitespace-nowrap text-[12.5px]" :title="row.date_human" x-text="row.date_display"></td>
                                <td class="whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[12px] font-semibold"
                                          :class="{
                                              'bg-[#ECF7F0] text-[#0F5132]': row.status === 'accepted' || row.status === 'verified',
                                              'bg-[#FEF7E6] text-[#854D0E]': row.status === 'pending',
                                              'bg-[#FEF2F2] text-[#B42318]': row.status === 'rejected'
                                          }">
                                        <span class="w-1.5 h-1.5 rounded-full"
                                              :class="{
                                                  'bg-[#157347]': row.status === 'accepted' || row.status === 'verified',
                                                  'bg-[#D97706]': row.status === 'pending',
                                                  'bg-[#DC2626]': row.status === 'rejected'
                                              }"
                                              aria-hidden="true"></span>
                                        <span x-text="row.status_label"></span>
                                    </span>
                                </td>
                                <td class="text-right whitespace-nowrap">
                                    <button type="button"
                                            @click="drawerItem = row"
                                            class="h-7 px-3 rounded-[6px] border border-[#DCE2DF] bg-[#FFFFFF] text-[12px] font-medium text-[#111915] hover:bg-[#157347] hover:border-[#157347] hover:text-white transition-colors cursor-pointer">
                                        Detail
                                    </button>
                                </td>
                            </tr>
                        </template>

                        <tr x-show="filteredRows.length === 0" x-cloak>
                            <td colspan="5" class="py-10 text-center text-[13px] text-[#5F7068]">
                                <span x-show="rows.length === 0">Belum ada pendaftar PMB masuk pada periode ini.</span>
                                <span x-show="rows.length > 0">Tidak ada data pendaftar yang cocok dengan filter atau pencarian.</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- Table Footer Summary --}}
            <div class="px-5 py-3 bg-[#FAFBFB] border-t border-[#EEF2F0] flex flex-wrap items-center justify-between gap-2 text-[12px] text-[#5F7068] tabular-nums">
                <div>
                    <span class="font-medium text-[#111915]" x-text="'Menampilkan ' + filteredRows.length + ' pendaftar terbaru'"></span>
                    <span class="mx-1.5 text-[#C6D0CA]" aria-hidden="true">&middot;</span>
                    <span>Total: {{ number_format($totalPendaftar) }} (Menunggu {{ number_format($pendaftarBaru) }}, Diterima {{ number_format($pmbAcceptedCount) }}, Ditolak {{ number_format($pmbRejectedCount) }})</span>
                </div>
                <a href="{{ route('backend.admin.pmb.registrations.index') }}"
                   class="font-semibold text-[#0B4F30] hover:text-[#157347] hover:underline whitespace-nowrap">
                    Lihat semua pendaftar &rarr;
                </a>
            </div>
        </section>

        {{-- Right Side Panels: Perlu Ditindaklanjuti & Akses Cepat --}}
        <div class="min-w-0 space-y-5">

            {{-- Panel 1: Perlu Ditindaklanjuti --}}
            <section aria-labelledby="queue-heading" class="bg-[#FFFFFF] border border-[#E5EAE7] rounded-[12px] overflow-hidden">
                <div class="px-4 py-3.5 border-b border-[#EEF2F0]">
                    <h2 id="queue-heading" class="text-[14.5px] font-semibold text-[#111915]">
                        Perlu Ditindaklanjuti
                    </h2>
                </div>

                <div class="divide-y divide-[#EEF2F0]">
                    <a href="{{ route('backend.admin.pmb.registrations.index') }}"
                       class="flex items-center justify-between gap-3 px-4 py-3.5 hover:bg-[#EDF7F1] transition-colors">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="w-8 h-8 rounded-full bg-[#FEF7E6] text-[#B45309] inline-flex items-center justify-center shrink-0" aria-hidden="true">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <p class="text-[13px] font-semibold text-[#111915] truncate">Verifikasi pendaftar PMB</p>
                                <p class="text-[11.5px] text-[#5F7068] truncate">Cek data &amp; bukti bayar masuk</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <span class="inline-flex items-center justify-center min-w-[26px] px-2 py-0.5 rounded-full text-[11.5px] font-semibold tabular-nums {{ $pendaftarBaru > 0 ? 'bg-[#FEF7E6] text-[#854D0E]' : 'bg-[#F2F5F3] text-[#43524B]' }}">{{ $pendaftarBaru }}</span>
                            <svg class="w-3.5 h-3.5 text-[#5F7068]" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                        </div>
                    </a>

                    <a href="{{ route('backend.admin.cuti.index') }}"
                       class="flex items-center justify-between gap-3 px-4 py-3.5 hover:bg-[#EDF7F1] transition-colors">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="w-8 h-8 rounded-full bg-[#EEF4FB] text-[#1D4678] inline-flex items-center justify-center shrink-0" aria-hidden="true">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <p class="text-[13px] font-semibold text-[#111915] truncate">Pengajuan cuti mahasiswa</p>
                                <p class="text-[11.5px] text-[#5F7068] truncate">Permohonan menunggu persetujuan</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <span class="inline-flex items-center justify-center min-w-[26px] px-2 py-0.5 rounded-full text-[11.5px] font-semibold tabular-nums {{ $cutiPending > 0 ? 'bg-[#FEF7E6] text-[#854D0E]' : 'bg-[#F2F5F3] text-[#43524B]' }}">{{ $cutiPending }}</span>
                            <svg class="w-3.5 h-3.5 text-[#5F7068]" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                        </div>
                    </a>

                    <a href="{{ route('backend.admin.pmb.settings') }}"
                       class="flex items-center justify-between gap-3 px-4 py-3.5 hover:bg-[#EDF7F1] transition-colors">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="w-8 h-8 rounded-full inline-flex items-center justify-center shrink-0 {{ $pmbIsOpen ? 'bg-[#ECF7F0] text-[#0F5132]' : 'bg-[#FEF2F2] text-[#B42318]' }}" aria-hidden="true">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <p class="text-[13px] font-semibold text-[#111915] truncate">Status pendaftaran PMB</p>
                                <p class="text-[11.5px] text-[#5F7068] truncate">{{ $pmbGelombang }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11.5px] font-semibold {{ $pmbIsOpen ? 'bg-[#ECF7F0] text-[#0F5132]' : 'bg-[#FEF2F2] text-[#B42318]' }}">{{ $pmbIsOpen ? 'Aktif' : 'Tutup' }}</span>
                            <svg class="w-3.5 h-3.5 text-[#5F7068]" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                        </div>
                    </a>
                </div>
            </section>

            {{-- Panel 2: Akses Cepat --}}
            <section aria-labelledby="quick-actions-heading" class="bg-[#FFFFFF] border border-[#E5EAE7] rounded-[12px] p-4">
                <h2 id="quick-actions-heading" class="text-[14.5px] font-semibold text-[#111915] mb-3">
                    Akses Cepat
                </h2>

                <div class="grid grid-cols-2 gap-2.5">
                    <a href="{{ route('backend.admin.users.create') }}"
                       class="bg-[#FAFBFB] border border-[#E5EAE7] rounded-[8px] px-3 py-2.5 flex items-center gap-2 text-[12.5px] font-semibold text-[#111915] hover:bg-[#157347] hover:border-[#157347] hover:text-white transition-colors group">
                        <svg class="w-4 h-4 text-[#55665E] group-hover:text-white shrink-0 transition-colors" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                        <span class="truncate">Tambah User</span>
                    </a>

                    <a href="{{ route('backend.admin.announcements.create') }}"
                       class="bg-[#FAFBFB] border border-[#E5EAE7] rounded-[8px] px-3 py-2.5 flex items-center gap-2 text-[12.5px] font-semibold text-[#111915] hover:bg-[#157347] hover:border-[#157347] hover:text-white transition-colors group">
                        <svg class="w-4 h-4 text-[#55665E] group-hover:text-white shrink-0 transition-colors" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span class="truncate">Buat Berita</span>
                    </a>

                    <a href="{{ route('backend.admin.pmb.registrations.index') }}"
                       class="bg-[#FAFBFB] border border-[#E5EAE7] rounded-[8px] px-3 py-2.5 flex items-center gap-2 text-[12.5px] font-semibold text-[#111915] hover:bg-[#157347] hover:border-[#157347] hover:text-white transition-colors group">
                        <svg class="w-4 h-4 text-[#55665E] group-hover:text-white shrink-0 transition-colors" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                        <span class="truncate">Verifikasi PMB</span>
                    </a>

                    <a href="{{ route('backend.admin.pmb.settings') }}"
                       class="bg-[#FAFBFB] border border-[#E5EAE7] rounded-[8px] px-3 py-2.5 flex items-center gap-2 text-[12.5px] font-semibold text-[#111915] hover:bg-[#157347] hover:border-[#157347] hover:text-white transition-colors group">
                        <svg class="w-4 h-4 text-[#55665E] group-hover:text-white shrink-0 transition-colors" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span class="truncate">Pengaturan</span>
                    </a>
                </div>
            </section>
        </div>
    </div>

    {{-- Slide-Over Detail Drawer --}}
    <div x-show="drawerItem !== null"
         x-cloak
         role="dialog"
         aria-modal="true"
         aria-label="Detail cepat pendaftar PMB"
         class="fixed inset-0 z-50 flex justify-end">
        <div class="fixed inset-0 bg-[#111915]/30" @click="drawerItem = null"></div>

        <div class="relative z-10 w-full max-w-[400px] h-full bg-[#FFFFFF] border-l border-[#DCE2DF] flex flex-col">
            <div class="h-14 px-5 border-b border-[#EAEFED] flex items-center justify-between shrink-0">
                <h3 class="text-[15px] font-semibold text-[#111915] truncate">Detail Pendaftar PMB</h3>
                <button type="button" @click="drawerItem = null" class="p-1.5 rounded-[6px] text-[#5F7068] hover:bg-[#F2F5F3] hover:text-[#111915] cursor-pointer" aria-label="Tutup panel">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <template x-if="drawerItem">
                <div class="flex-1 overflow-y-auto p-5 space-y-4">
                    <div class="flex items-center justify-between gap-2 pb-3 border-b border-[#EAEFED]">
                        <span class="font-mono text-[13px] font-bold text-[#0B4F30]" x-text="drawerItem.code"></span>
                        <span class="ui-badge"
                              :class="{
                                  'ui-badge-success': drawerItem.status === 'accepted' || drawerItem.status === 'verified',
                                  'ui-badge-warning': drawerItem.status === 'pending',
                                  'ui-badge-danger': drawerItem.status === 'rejected'
                              }"
                              x-text="drawerItem.status_label">
                        </span>
                    </div>

                    <dl class="divide-y divide-[#EAEFED] text-[13px]">
                        <div class="py-2.5">
                            <dt class="text-[12px] font-medium text-[#5F7068]">Nama Lengkap</dt>
                            <dd class="mt-0.5 font-semibold text-[#111915]" x-text="drawerItem.name"></dd>
                        </div>
                        <div class="py-2.5">
                            <dt class="text-[12px] font-medium text-[#5F7068]">Program Studi</dt>
                            <dd class="mt-0.5 font-medium text-[#111915]" x-text="drawerItem.prodi"></dd>
                        </div>
                        <div class="py-2.5">
                            <dt class="text-[12px] font-medium text-[#5F7068]">Email</dt>
                            <dd class="mt-0.5 font-medium text-[#43524B] break-all" x-text="drawerItem.email"></dd>
                        </div>
                        <div class="py-2.5">
                            <dt class="text-[12px] font-medium text-[#5F7068]">WhatsApp</dt>
                            <dd class="mt-0.5 font-mono text-[12.5px] text-[#111915]" x-text="drawerItem.whatsapp"></dd>
                        </div>
                        <div class="py-2.5">
                            <dt class="text-[12px] font-medium text-[#5F7068]">Waktu Pendaftaran</dt>
                            <dd class="mt-0.5 tabular-nums text-[#43524B]" x-text="drawerItem.date_display + ' (' + drawerItem.date_human + ')'"></dd>
                        </div>
                        <template x-if="drawerItem.notes">
                            <div class="py-2.5">
                                <dt class="text-[12px] font-medium text-[#5F7068]">Catatan Admin</dt>
                                <dd class="mt-0.5 text-[#43524B]" x-text="drawerItem.notes"></dd>
                            </div>
                        </template>
                    </dl>
                </div>
            </template>

            <div class="px-5 py-3.5 border-t border-[#EAEFED] bg-[#FAFBFB] flex items-center justify-end gap-2 shrink-0">
                <button type="button"
                        @click="drawerItem = null"
                        class="h-9 px-3.5 rounded-[6px] bg-[#FFFFFF] border border-[#CFD7D2] text-[12.5px] font-medium text-[#43524B] hover:bg-[#F2F5F3] cursor-pointer">
                    Tutup
                </button>
                <a x-show="drawerItem"
                   :href="drawerItem?.url"
                   class="inline-flex items-center justify-center h-9 px-4 rounded-[6px] bg-[#0B4F30] hover:bg-[#157347] text-white text-[12.5px] font-semibold transition-colors">
                    Buka Halaman Verifikasi
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function adminDashboardTable(initialRows) {
    return {
        rows: initialRows || [],
        search: '',
        statusFilter: 'all',
        sortKey: 'date_sort',
        sortDir: 'desc',
        drawerItem: null,
        tabs: [
            { key: 'all', label: 'Semua' },
            { key: 'pending', label: 'Menunggu' },
            { key: 'accepted', label: 'Diterima' },
            { key: 'rejected', label: 'Ditolak' },
        ],

        get filteredRows() {
            const q = this.search.trim().toLowerCase();
            let list = this.rows.filter((r) => {
                if (this.statusFilter !== 'all' && r.status !== this.statusFilter) return false;
                if (!q) return true;
                return (
                    r.name.toLowerCase().includes(q) ||
                    r.code.toLowerCase().includes(q) ||
                    r.prodi.toLowerCase().includes(q) ||
                    r.status_label.toLowerCase().includes(q)
                );
            });

            const key = this.sortKey;
            const dir = this.sortDir === 'asc' ? 1 : -1;
            return list.slice().sort((a, b) => {
                const av = String(a[key] || '').toLowerCase();
                const bv = String(b[key] || '').toLowerCase();
                return av.localeCompare(bv) * dir;
            });
        },

        countByStatus(key) {
            if (key === 'all') return this.rows.length;
            return this.rows.filter((r) => r.status === key).length;
        },

        sortBy(key) {
            if (this.sortKey === key) {
                this.sortDir = this.sortDir === 'asc' ? 'desc' : 'asc';
            } else {
                this.sortKey = key;
                this.sortDir = 'asc';
            }
        },

        sortIndicator(key) {
            if (this.sortKey !== key) return '';
            return this.sortDir === 'asc' ? '▲' : '▼';
        },
    };
}
</script>
@endpush
@endsection
