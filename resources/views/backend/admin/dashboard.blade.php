@extends('layouts.backend')

@section('title', 'Dashboard Admin')
@section('breadcrumb', 'Ringkasan Operasional')

@section('content')
@php
    $totalAntrean = $pendaftarBaru + $cutiPending + $pesanBelumDibaca;
    $tanggalHariIni = \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y');
@endphp

<div class="space-y-6 md:space-y-8">
    <!-- Operational Header -->
    <section aria-labelledby="dashboard-heading" class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 pb-5 border-b border-[var(--border)]">
        <div class="min-w-0">
            <h1 id="dashboard-heading" class="text-2xl sm:text-[28px] font-bold text-[var(--text-heading)] tracking-tight leading-tight">
                Ringkasan Kampus
            </h1>
            <p class="mt-1.5 text-sm text-[#52635B] dark:text-[#9AB3A6]">
                {{ $tanggalHariIni }} &middot;
                @if($totalAntrean > 0)
                    <span class="font-semibold text-[var(--text-heading)]">{{ $totalAntrean }} item</span> menunggu tindak lanjut.
                @else
                    Semua antrean operasional sudah tertangani.
                @endif
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 sm:gap-3">
            <a href="{{ route('backend.admin.pmb.settings') }}"
               class="inline-flex items-center gap-2 min-h-[44px] px-3.5 py-2 rounded-xl border text-xs sm:text-sm font-semibold transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--primary-500)] focus-visible:ring-offset-2 {{ $pmbIsOpen ? 'bg-[var(--primary-50)] border-[var(--primary-200)] text-[#004D28] dark:bg-[var(--primary-100)] dark:border-[var(--primary-700)] dark:text-[#A3CDB6] hover:bg-[var(--primary-100)]' : 'bg-[var(--surface)] border-[var(--border)] text-[#52635B] dark:text-[#9AB3A6] hover:border-[var(--primary-400)]' }}">
                <span class="w-2 h-2 rounded-full shrink-0 {{ $pmbIsOpen ? 'bg-[#006837] dark:bg-[#5FA680]' : 'bg-[#74827B]' }}" aria-hidden="true"></span>
                <span>{{ $pmbIsOpen ? 'PMB Dibuka' : 'PMB Ditutup' }}</span>
            </a>

            <a href="{{ route('backend.admin.pmb.registrations.index') }}"
               class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl bg-[var(--primary-500)] hover:bg-[var(--primary-600)] text-white text-xs sm:text-sm font-semibold transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--primary-500)] focus-visible:ring-offset-2">
                Kelola Pendaftar PMB
            </a>
        </div>
    </section>

    <!-- Primary Metrics (2 cols on mobile, 2 on sm, 4 on xl) -->
    <section aria-label="Metrik utama kampus">
        <div class="grid grid-cols-2 xl:grid-cols-4 gap-3 sm:gap-4 md:gap-5">
            <!-- Metric 1: Pendaftar Pending (Amber highlight only when > 0) -->
            <a href="{{ route('backend.admin.pmb.registrations.index') }}"
               class="group min-h-[112px] p-4 sm:p-5 rounded-2xl border transition-colors flex flex-col justify-between cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--primary-500)] focus-visible:ring-offset-2 {{ $pendaftarBaru > 0 ? 'bg-[#FFF8E6] border-[#E8C56E] dark:bg-[#241B06] dark:border-[#6B4A08] hover:border-[#B87A00]' : 'bg-[var(--surface)] border-[var(--border)] hover:border-[var(--primary-400)]' }}">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs sm:text-[13px] font-semibold {{ $pendaftarBaru > 0 ? 'text-[#734A00] dark:text-[#FED066]' : 'text-[#52635B] dark:text-[#9AB3A6]' }}">
                        PMB Pending
                    </span>
                    <svg class="w-4 h-4 shrink-0 {{ $pendaftarBaru > 0 ? 'text-[#8A5A00] dark:text-[#FDBC33]' : 'text-[#52635B] dark:text-[#9AB3A6]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                </div>
                <div class="mt-3">
                    <p class="text-2xl sm:text-[32px] font-bold tabular-nums leading-none {{ $pendaftarBaru > 0 ? 'text-[#4D3200] dark:text-[#FFF0CC]' : 'text-[var(--text-heading)]' }}">
                        {{ number_format($pendaftarBaru) }}
                    </p>
                    <p class="mt-1.5 text-xs {{ $pendaftarBaru > 0 ? 'text-[#734A00] dark:text-[#FED066]' : 'text-[#52635B] dark:text-[#9AB3A6]' }}">
                        dari {{ number_format($totalPendaftar) }} total pendaftar
                    </p>
                </div>
            </a>

            <!-- Metric 2: Mahasiswa Aktif -->
            <a href="{{ route('backend.admin.mahasiswa') }}"
               class="group min-h-[112px] p-4 sm:p-5 rounded-2xl bg-[var(--surface)] border border-[var(--border)] hover:border-[var(--primary-400)] transition-colors flex flex-col justify-between cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--primary-500)] focus-visible:ring-offset-2">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs sm:text-[13px] font-semibold text-[#52635B] dark:text-[#9AB3A6]">Mahasiswa</span>
                    <svg class="w-4 h-4 shrink-0 text-[var(--primary-500)] dark:text-[#5FA680]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                    </svg>
                </div>
                <div class="mt-3">
                    <p class="text-2xl sm:text-[32px] font-bold tabular-nums leading-none text-[var(--text-heading)]">
                        {{ number_format($totalMahasiswa) }}
                    </p>
                    <p class="mt-1.5 text-xs text-[#52635B] dark:text-[#9AB3A6] group-hover:text-[var(--primary-500)] dark:group-hover:text-[#5FA680] transition-colors">
                        Lihat direktori
                    </p>
                </div>
            </a>

            <!-- Metric 3: Dosen -->
            <a href="{{ route('backend.admin.dosen') }}"
               class="group min-h-[112px] p-4 sm:p-5 rounded-2xl bg-[var(--surface)] border border-[var(--border)] hover:border-[var(--primary-400)] transition-colors flex flex-col justify-between cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--primary-500)] focus-visible:ring-offset-2">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs sm:text-[13px] font-semibold text-[#52635B] dark:text-[#9AB3A6]">Dosen</span>
                    <svg class="w-4 h-4 shrink-0 text-[var(--primary-500)] dark:text-[#5FA680]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div class="mt-3">
                    <p class="text-2xl sm:text-[32px] font-bold tabular-nums leading-none text-[var(--text-heading)]">
                        {{ number_format($totalDosen) }}
                    </p>
                    <p class="mt-1.5 text-xs text-[#52635B] dark:text-[#9AB3A6] group-hover:text-[var(--primary-500)] dark:group-hover:text-[#5FA680] transition-colors">
                        Kelola pengajar
                    </p>
                </div>
            </a>

            <!-- Metric 4: Pengelola / Admin -->
            <a href="{{ route('backend.admin.users.index') }}"
               class="group min-h-[112px] p-4 sm:p-5 rounded-2xl bg-[var(--surface)] border border-[var(--border)] hover:border-[var(--primary-400)] transition-colors flex flex-col justify-between cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--primary-500)] focus-visible:ring-offset-2">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs sm:text-[13px] font-semibold text-[#52635B] dark:text-[#9AB3A6]">Admin Portal</span>
                    <svg class="w-4 h-4 shrink-0 text-[var(--primary-500)] dark:text-[#5FA680]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <div class="mt-3">
                    <p class="text-2xl sm:text-[32px] font-bold tabular-nums leading-none text-[var(--text-heading)]">
                        {{ number_format($totalAdmin ?? 0) }}
                    </p>
                    <p class="mt-1.5 text-xs text-[#52635B] dark:text-[#9AB3A6] group-hover:text-[var(--primary-500)] dark:group-hover:text-[#5FA680] transition-colors">
                        Manajemen akun
                    </p>
                </div>
            </a>
        </div>
    </section>

    <!-- Asymmetric Main Workspace: Recent PMB (8 cols) + Action Queue & Quick Links (4 cols) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 md:gap-6 items-start">
        <!-- Left 8 Cols: Pendaftar PMB Terbaru -->
        <section aria-labelledby="recent-pmb-heading" class="lg:col-span-8 bg-[var(--surface)] rounded-2xl border border-[var(--border)] overflow-hidden">
            <div class="px-5 py-4 sm:px-6 sm:py-5 border-b border-[var(--border)] flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <h2 id="recent-pmb-heading" class="text-base sm:text-lg font-bold text-[var(--text-heading)]">
                        Pendaftar PMB Terbaru
                    </h2>
                    <p class="text-xs text-[#52635B] dark:text-[#9AB3A6] mt-0.5 truncate">
                        Periode: {{ $pmbGelombang }}
                    </p>
                </div>
                <a href="{{ route('backend.admin.pmb.registrations.index') }}"
                   class="inline-flex items-center min-h-[44px] px-3 rounded-lg text-xs sm:text-sm font-semibold text-[#006837] dark:text-[#5FA680] hover:bg-[var(--primary-50)] dark:hover:bg-[var(--primary-100)] transition-colors whitespace-nowrap cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--primary-500)]">
                    Lihat semua
                </a>
            </div>

            @if($recentActivities->isNotEmpty())
            <div class="divide-y divide-[var(--border)]">
                @foreach($recentActivities as $activity)
                @php
                    $statusMeta = match ($activity->status) {
                        'accepted' => [
                            'label' => 'Diterima',
                            'dot'   => 'bg-[#006837] dark:bg-[#5FA680]',
                            'badge' => 'bg-[var(--primary-50)] text-[#004D28] border-[var(--primary-200)] dark:bg-[var(--primary-100)] dark:text-[#A3CDB6] dark:border-[var(--primary-700)]',
                        ],
                        'rejected' => [
                            'label' => 'Ditolak',
                            'dot'   => 'bg-[#D93025]',
                            'badge' => 'bg-[#FEF2F2] text-[#991B1B] border-[#FECACA] dark:bg-[#3B1212] dark:text-[#FCA5A5] dark:border-[#7F1D1D]',
                        ],
                        default => [
                            'label' => 'Menunggu',
                            'dot'   => 'bg-[#B87A00] dark:bg-[#FCA900]',
                            'badge' => 'bg-[#FFF8E6] text-[#8A5A00] border-[#F0D38A] dark:bg-[#2A2008] dark:text-[#FED066] dark:border-[#6B4A08]',
                        ],
                    };
                @endphp
                <a href="{{ route('backend.admin.pmb.registrations.show', $activity->id) }}"
                   class="group flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2.5 sm:gap-4 px-5 py-4 sm:px-6 hover:bg-[var(--primary-50)]/60 dark:hover:bg-[var(--primary-50)] transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[var(--primary-500)]">
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2.5">
                            <span class="w-2 h-2 rounded-full shrink-0 {{ $statusMeta['dot'] }}" aria-hidden="true"></span>
                            <p class="text-sm font-semibold text-[var(--text-heading)] group-hover:text-[#006837] dark:group-hover:text-[#A3CDB6] truncate transition-colors">
                                {{ $activity->full_name }}
                            </p>
                        </div>
                        <p class="mt-1 pl-4.5 text-xs text-[#52635B] dark:text-[#9AB3A6] truncate">
                            <span class="font-medium text-[var(--text-body)]">{{ $activity->study_program ?: 'Program studi belum dipilih' }}</span>
                            &middot; {{ $activity->registration_code }}
                        </p>
                    </div>

                    <div class="pl-4.5 sm:pl-0 flex items-center justify-between sm:justify-end gap-3 shrink-0">
                        <span class="text-xs text-[#52635B] dark:text-[#9AB3A6] tabular-nums">
                            {{ $activity->created_at->diffForHumans() }}
                        </span>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-md border text-xs font-semibold {{ $statusMeta['badge'] }}">
                            {{ $statusMeta['label'] }}
                        </span>
                    </div>
                </a>
                @endforeach
            </div>
            @else
            <div class="px-6 py-12 text-center">
                <p class="text-sm font-semibold text-[var(--text-heading)]">Belum ada pendaftar PMB masuk</p>
                <p class="mt-1 text-xs sm:text-sm text-[#52635B] dark:text-[#9AB3A6] max-w-sm mx-auto">
                    Data pendaftar baru akan muncul otomatis di sini saat calon mahasiswa mengisi formulir pendaftaran.
                </p>
                <a href="{{ route('backend.admin.pmb.settings') }}"
                   class="mt-4 inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl border border-[var(--border)] hover:border-[var(--primary-400)] text-xs sm:text-sm font-semibold text-[var(--text-heading)] transition-colors cursor-pointer">
                    Cek Pengaturan PMB
                </a>
            </div>
            @endif
        </section>

        <!-- Right 4 Cols: Action Queue + Quick Links -->
        <div class="lg:col-span-4 space-y-5 md:space-y-6">
            <!-- Perlu Ditindaklanjuti -->
            <section aria-labelledby="queue-heading" class="bg-[var(--surface)] rounded-2xl border border-[var(--border)] overflow-hidden">
                <div class="px-5 py-4 border-b border-[var(--border)]">
                    <h2 id="queue-heading" class="text-base font-bold text-[var(--text-heading)]">
                        Perlu Ditindaklanjuti
                    </h2>
                </div>

                <div class="divide-y divide-[var(--border)]">
                    <a href="{{ route('backend.admin.pmb.registrations.index') }}"
                       class="flex items-center justify-between gap-3 min-h-[52px] px-5 py-3 hover:bg-[var(--primary-50)]/60 dark:hover:bg-[var(--primary-50)] transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[var(--primary-500)]">
                        <span class="text-sm font-medium text-[var(--text-body)]">Verifikasi pendaftar PMB</span>
                        <span class="px-2.5 py-0.5 rounded-md text-xs font-bold tabular-nums {{ $pendaftarBaru > 0 ? 'bg-[#FFF8E6] text-[#8A5A00] border border-[#F0D38A] dark:bg-[#2A2008] dark:text-[#FED066] dark:border-[#6B4A08]' : 'bg-[var(--bg-page)] text-[#52635B] dark:text-[#9AB3A6]' }}">
                            {{ $pendaftarBaru }}
                        </span>
                    </a>

                    <a href="{{ route('backend.admin.cuti.index') }}"
                       class="flex items-center justify-between gap-3 min-h-[52px] px-5 py-3 hover:bg-[var(--primary-50)]/60 dark:hover:bg-[var(--primary-50)] transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[var(--primary-500)]">
                        <span class="text-sm font-medium text-[var(--text-body)]">Pengajuan cuti mahasiswa</span>
                        <span class="px-2.5 py-0.5 rounded-md text-xs font-bold tabular-nums {{ $cutiPending > 0 ? 'bg-[#FFF8E6] text-[#8A5A00] border border-[#F0D38A] dark:bg-[#2A2008] dark:text-[#FED066] dark:border-[#6B4A08]' : 'bg-[var(--bg-page)] text-[#52635B] dark:text-[#9AB3A6]' }}">
                            {{ $cutiPending }}
                        </span>
                    </a>

                    <a href="{{ route('backend.admin.messages.index') }}"
                       class="flex items-center justify-between gap-3 min-h-[52px] px-5 py-3 hover:bg-[var(--primary-50)]/60 dark:hover:bg-[var(--primary-50)] transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[var(--primary-500)]">
                        <span class="text-sm font-medium text-[var(--text-body)]">Pesan kotak masuk baru</span>
                        <span class="px-2.5 py-0.5 rounded-md text-xs font-bold tabular-nums {{ $pesanBelumDibaca > 0 ? 'bg-[#FFF8E6] text-[#8A5A00] border border-[#F0D38A] dark:bg-[#2A2008] dark:text-[#FED066] dark:border-[#6B4A08]' : 'bg-[var(--bg-page)] text-[#52635B] dark:text-[#9AB3A6]' }}">
                            {{ $pesanBelumDibaca }}
                        </span>
                    </a>
                </div>
            </section>

            <!-- Akses Cepat -->
            <section aria-labelledby="quick-actions-heading" class="bg-[var(--surface)] rounded-2xl border border-[var(--border)] p-5">
                <h2 id="quick-actions-heading" class="text-base font-bold text-[var(--text-heading)] mb-3.5">
                    Akses Cepat
                </h2>
                <div class="grid grid-cols-2 gap-2.5">
                    <a href="{{ route('backend.admin.users.create') }}"
                       class="min-h-[44px] px-3.5 py-3 rounded-xl border border-[var(--border)] hover:border-[var(--primary-400)] hover:bg-[var(--primary-50)]/50 dark:hover:bg-[var(--primary-50)] text-xs sm:text-sm font-semibold text-[var(--text-heading)] flex items-center justify-center text-center transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--primary-500)]">
                        Tambah Akun
                    </a>
                    <a href="{{ route('backend.admin.pmb.informasi.index') }}"
                       class="min-h-[44px] px-3.5 py-3 rounded-xl border border-[var(--border)] hover:border-[var(--primary-400)] hover:bg-[var(--primary-50)]/50 dark:hover:bg-[var(--primary-50)] text-xs sm:text-sm font-semibold text-[var(--text-heading)] flex items-center justify-center text-center transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--primary-500)]">
                        Informasi PMB
                    </a>
                    <a href="{{ route('backend.admin.pengumuman.create') }}"
                       class="min-h-[44px] px-3.5 py-3 rounded-xl border border-[var(--border)] hover:border-[var(--primary-400)] hover:bg-[var(--primary-50)]/50 dark:hover:bg-[var(--primary-50)] text-xs sm:text-sm font-semibold text-[var(--text-heading)] flex items-center justify-center text-center transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--primary-500)]">
                        Kirim Email
                    </a>
                    <a href="{{ route('backend.admin.pmb.settings') }}"
                       class="min-h-[44px] px-3.5 py-3 rounded-xl border border-[var(--border)] hover:border-[var(--primary-400)] hover:bg-[var(--primary-50)]/50 dark:hover:bg-[var(--primary-50)] text-xs sm:text-sm font-semibold text-[var(--text-heading)] flex items-center justify-center text-center transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--primary-500)]">
                        Pengaturan PMB
                    </a>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection
