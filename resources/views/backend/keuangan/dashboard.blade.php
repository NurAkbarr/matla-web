@extends('layouts.keuangan')

@section('title', 'Dashboard Keuangan')

@section('content')
<div class="space-y-6 md:space-y-8">

    <!-- 1. Operational Header -->
    <section aria-labelledby="keuangan-dashboard-heading" class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 pb-5 border-b border-[var(--border)]">
        <div class="min-w-0">
            <h1 id="keuangan-dashboard-heading" class="text-2xl sm:text-[28px] font-bold font-display text-[var(--text-heading)] tracking-tight leading-tight">
                Dashboard Keuangan
            </h1>
            <p class="mt-1.5 text-sm text-[#52635B] dark:text-[#9AB3A6]">
                Ringkasan kas aktif, sisa tagihan mahasiswa, dan laporan operasional periode <span class="font-semibold text-[var(--text-heading)]">{{ $selectedLabel }}</span>.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 sm:gap-3">
            <a href="{{ route('backend.keuangan.verifikasi.index') }}"
               class="inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2 rounded-xl border text-xs sm:text-sm font-semibold transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--primary-500)] focus-visible:ring-offset-2 {{ $pembayaranPendingCount > 0 ? 'bg-[#FFF8E6] border-[#E8C56E] text-[#734A00] hover:border-[#B87A00] dark:bg-[#241B06] dark:border-[#6B4A08] dark:text-[#FED066]' : 'bg-[var(--surface)] border-[var(--border)] text-[var(--text-heading)] hover:border-[var(--primary-400)]' }}">
                <span class="w-2 h-2 rounded-full shrink-0 {{ $pembayaranPendingCount > 0 ? 'bg-[#B87A00] dark:bg-[#FCA900]' : 'bg-[#006837] dark:bg-[#5FA680]' }}" aria-hidden="true"></span>
                <span>
                    @if($pembayaranPendingCount > 0)
                        {{ number_format($pembayaranPendingCount) }} menunggu verifikasi
                    @else
                        Verifikasi pembayaran
                    @endif
                </span>
            </a>

            <a href="{{ route('backend.keuangan.pemasukan-pengeluaran.index') }}"
               class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl bg-[var(--primary-500)] hover:bg-[var(--primary-600)] text-white text-xs sm:text-sm font-semibold transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--primary-500)] focus-visible:ring-offset-2">
                Catat Kas
            </a>
        </div>
    </section>

    <!-- 2. Tiga Kartu Ringkasan Utama (1 col HP, 2 col tablet, 3 col desktop) -->
    <section aria-label="Ringkasan posisi keuangan">
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4 md:gap-5">
            <!-- Kartu 1: Saldo Kas Aktif -->
            <div class="bg-[var(--surface)] border border-[var(--border)] rounded-2xl p-5 flex flex-col justify-between">
                <div>
                    <p class="text-xs sm:text-[13px] font-semibold text-[#52635B] dark:text-[#9AB3A6]">Saldo kas aktif</p>
                    <p class="mt-2 text-2xl sm:text-[28px] lg:text-[30px] font-bold font-display text-[var(--text-heading)] tabular-nums leading-tight break-words">
                        Rp {{ number_format($saldoAkun, 0, ',', '.') }}
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-[var(--border)] flex items-center justify-between gap-2 text-xs">
                    <span class="text-[#52635B] dark:text-[#9AB3A6]">Saldo bersih kas berjalan</span>
                    <a href="{{ route('backend.keuangan.riwayat-transaksi.index') }}"
                       class="font-semibold text-[#006837] dark:text-[#5FA680] hover:underline whitespace-nowrap cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--primary-500)] rounded">
                        Buku kas
                    </a>
                </div>
            </div>

            <!-- Kartu 2: Tagihan Belum Lunas (Fokus utama: aksen amber hanya saat > 0) -->
            <div x-data="{ infoOpen: false }"
                 @keydown.escape.window="infoOpen = false"
                 class="rounded-2xl p-5 flex flex-col justify-between relative md:col-span-2 xl:col-span-1 border {{ $totalTagihan > 0 ? 'bg-[#FFF8E6]/60 border-[#E8C56E] dark:bg-[#1E1605] dark:border-[#6B4A08]' : 'bg-[var(--surface)] border-[var(--border)]' }}">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-1.5 relative">
                            <p class="text-xs sm:text-[13px] font-bold {{ $totalTagihan > 0 ? 'text-[#734A00] dark:text-[#FED066]' : 'text-[#52635B] dark:text-[#9AB3A6]' }}">
                                Tagihan belum lunas
                            </p>
                            <button type="button"
                                    @click="infoOpen = !infoOpen"
                                    :aria-expanded="infoOpen.toString()"
                                    aria-label="Penjelasan perhitungan tunggakan murni"
                                    class="inline-flex items-center justify-center w-6 h-6 rounded-full text-[#52635B] dark:text-[#9AB3A6] hover:text-[var(--text-heading)] hover:bg-black/5 dark:hover:bg-white/10 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--primary-500)]">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </button>

                            <div x-show="infoOpen"
                                 x-cloak
                                 @click.outside="infoOpen = false"
                                 role="region"
                                 aria-label="Info akumulasi tunggakan"
                                 class="absolute left-0 top-full mt-2 z-30 w-64 sm:w-72 p-3.5 rounded-xl bg-[#14231B] text-white text-xs shadow-lg leading-relaxed border border-white/10">
                                <p class="font-bold text-[#FED066] pb-1.5 mb-1.5 border-b border-white/15">Akumulasi Tunggakan Murni</p>
                                <p class="text-[#E5F0EB]">
                                    Hanya pembayaran berstatus <strong>Terverifikasi</strong> yang mengurangi sisa tagihan. Pembayaran Pending atau Ditolak tidak mengurangi kewajiban mahasiswa.
                                </p>
                            </div>
                        </div>

                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-bold tabular-nums border {{ $jumlahTagihan > 0 ? 'bg-[#FFF0CC] text-[#734A00] border-[#E8C56E] dark:bg-[#2A2008] dark:text-[#FED066] dark:border-[#6B4A08]' : 'bg-[var(--bg-page)] text-[#52635B] border-[var(--border)] dark:text-[#9AB3A6]' }}">
                            {{ number_format($jumlahTagihan) }} tertunda
                        </span>
                    </div>

                    <p class="mt-2 text-2xl sm:text-[28px] lg:text-[30px] font-bold font-display text-[var(--text-heading)] tabular-nums leading-tight break-words">
                        Rp {{ number_format($totalTagihan, 0, ',', '.') }}
                    </p>

                    <div class="mt-3 pt-3 border-t border-[var(--border)] grid grid-cols-2 gap-3 text-xs">
                        <div class="min-w-0">
                            <span class="block text-[#52635B] dark:text-[#9AB3A6] font-medium">Sisa SPP ({{ $jumlahTagihanSpp }})</span>
                            <span class="block font-bold text-[var(--text-heading)] tabular-nums mt-0.5 truncate">
                                Rp {{ number_format($totalTagihanSpp, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="min-w-0 pl-3 border-l border-[var(--border)]">
                            <span class="block text-[#52635B] dark:text-[#9AB3A6] font-medium">Non-SPP ({{ $jumlahTagihanNonSpp }})</span>
                            <span class="block font-bold text-[var(--text-heading)] tabular-nums mt-0.5 truncate">
                                Rp {{ number_format($totalTagihanNonSpp, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t border-[var(--border)] flex flex-wrap items-center justify-between gap-2 text-xs">
                    <div class="flex items-center gap-2 text-[#52635B] dark:text-[#9AB3A6]">
                        <span>Rekap:</span>
                        <a href="{{ route('backend.keuangan.rekap-spp.index') }}" class="font-semibold text-[#006837] dark:text-[#5FA680] hover:underline cursor-pointer">SPP</a>
                        <span aria-hidden="true">&middot;</span>
                        <a href="{{ route('backend.keuangan.rekap-tagihan-lainnya.index') }}" class="font-semibold text-[#006837] dark:text-[#5FA680] hover:underline cursor-pointer">Non-SPP</a>
                    </div>
                    <a href="{{ route('backend.keuangan.tagihan.index') }}" class="font-bold text-[#734A00] dark:text-[#FED066] hover:underline cursor-pointer">
                        Kelola tagihan
                    </a>
                </div>
            </div>

            <!-- Kartu 3: Total Transaksi Terverifikasi -->
            <div class="bg-[var(--surface)] border border-[var(--border)] rounded-2xl p-5 flex flex-col justify-between">
                <div>
                    <p class="text-xs sm:text-[13px] font-semibold text-[#52635B] dark:text-[#9AB3A6]">Transaksi terverifikasi</p>
                    <p class="mt-2 text-2xl sm:text-[28px] lg:text-[30px] font-bold font-display text-[var(--text-heading)] tabular-nums leading-tight">
                        {{ number_format($totalTransaksi, 0, ',', '.') }}
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-[var(--border)] flex items-center justify-between gap-2 text-xs">
                    <span class="text-[#52635B] dark:text-[#9AB3A6]">Arus kas masuk dan keluar</span>
                    <a href="{{ route('backend.keuangan.riwayat-transaksi.index') }}"
                       class="font-semibold text-[#006837] dark:text-[#5FA680] hover:underline whitespace-nowrap cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--primary-500)] rounded">
                        Lihat riwayat
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Laporan Keuangan Bulanan -->
    <section aria-labelledby="laporan-bulanan-heading" class="bg-[var(--surface)] border border-[var(--border)] rounded-2xl p-5 md:p-6 space-y-5 md:space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-[var(--border)]">
            <div class="min-w-0">
                <h2 id="laporan-bulanan-heading" class="text-base sm:text-lg font-bold font-display text-[var(--text-heading)]">
                    Laporan Keuangan Bulanan
                </h2>
                <p class="text-xs sm:text-sm text-[#52635B] dark:text-[#9AB3A6] mt-0.5">
                    Penerimaan, pengeluaran, dan tunggakan periode <span class="font-semibold text-[#006837] dark:text-[#5FA680]">{{ $selectedLabel }}</span>.
                </p>
            </div>

            <form method="GET" action="{{ route('backend.keuangan.dashboard') }}" class="w-full sm:w-auto">
                <label for="periode-select" class="sr-only">Pilih periode laporan bulanan</label>
                <div class="relative inline-flex items-center w-full sm:w-auto">
                    <select id="periode-select"
                            name="periode"
                            onchange="this.form.submit()"
                            class="w-full sm:w-auto appearance-none min-h-[44px] pl-3.5 pr-9 text-xs sm:text-sm font-semibold text-[var(--text-heading)] bg-[var(--bg-page)] border border-[var(--border)] rounded-xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--primary-500)] focus:border-[var(--primary-500)] cursor-pointer">
                        @foreach($daftarBulan as $bulanOption)
                            <option value="{{ $bulanOption['value'] }}" {{ $selectedPeriode === $bulanOption['value'] ? 'selected' : '' }}>
                                {{ $bulanOption['label'] }}
                            </option>
                        @endforeach
                    </select>
                    <span class="absolute right-3 pointer-events-none text-[#52635B] dark:text-[#9AB3A6]" aria-hidden="true">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </span>
                </div>
            </form>
        </div>

        <!-- 4 Metrik Bulanan (gap-px border grid: rapi di 1 col HP, 2x2 tablet, 4 col desktop) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-px bg-[var(--border)] border border-[var(--border)] rounded-xl overflow-hidden">
            <div class="bg-[var(--surface)] p-4 sm:p-5">
                <p class="text-xs font-semibold text-[#52635B] dark:text-[#9AB3A6]">Pemasukan SPP</p>
                <p class="mt-1.5 text-lg sm:text-xl font-bold font-display text-[var(--text-heading)] tabular-nums break-words">
                    Rp {{ number_format($pemasukanSpp, 0, ',', '.') }}
                </p>
                <p class="mt-1 text-xs text-[#52635B] dark:text-[#9AB3A6]">Pembayaran terverifikasi</p>
            </div>

            <div class="bg-[var(--surface)] p-4 sm:p-5">
                <p class="text-xs font-semibold text-[#52635B] dark:text-[#9AB3A6]">Pemasukan lain &amp; saldo lalu</p>
                <p class="mt-1.5 text-lg sm:text-xl font-bold font-display text-[var(--text-heading)] tabular-nums break-words">
                    Rp {{ number_format($pemasukanLain, 0, ',', '.') }}
                </p>
                <p class="mt-1 text-xs text-[#52635B] dark:text-[#9AB3A6]">Non-SPP dan sisa bulan lalu</p>
            </div>

            <div class="bg-[var(--surface)] p-4 sm:p-5">
                <p class="text-xs font-semibold text-[#52635B] dark:text-[#9AB3A6]">Total pengeluaran</p>
                <p class="mt-1.5 text-lg sm:text-xl font-bold font-display text-[var(--text-heading)] tabular-nums break-words">
                    Rp {{ number_format($totalPengeluaranBulanIni, 0, ',', '.') }}
                </p>
                <p class="mt-1 text-xs text-[#52635B] dark:text-[#9AB3A6]">Beban operasional bulan ini</p>
            </div>

            <div class="bg-[var(--surface)] p-4 sm:p-5">
                <p class="text-xs font-semibold text-[#B91C1C] dark:text-[#FCA5A5]">Tunggakan SPP periode ini</p>
                <p class="mt-1.5 text-lg sm:text-xl font-bold font-display text-[#B91C1C] dark:text-[#FCA5A5] tabular-nums break-words">
                    -Rp {{ number_format($tunggakanSpp, 0, ',', '.') }}
                </p>
                <p class="mt-1 text-xs text-[#52635B] dark:text-[#9AB3A6]">Belum dilunasi mahasiswa</p>
            </div>
        </div>

        <!-- Baris Total Keseluruhan Periode -->
        <div class="rounded-xl p-5 md:p-6 bg-[#002B16] text-white border border-[#004D28]">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold text-[#A3CDB6]">Kalkulasi bersih periode {{ $selectedLabel }}</p>
                    <h3 class="mt-1 text-base sm:text-lg font-bold font-display text-white">Total Keseluruhan</h3>
                    <p class="mt-1 text-xs text-[#C8E6D6]">
                        (Pemasukan SPP + Pemasukan lain &amp; saldo lalu) dikurangi Total pengeluaran
                    </p>
                </div>
                <div class="text-left md:text-right">
                    <p class="text-2xl sm:text-3xl lg:text-4xl font-extrabold font-display tabular-nums text-white break-words">
                        Rp {{ number_format($totalKeseluruhan, 0, ',', '.') }}
                    </p>
                    <span class="inline-flex items-center mt-2 px-2.5 py-1 rounded-md text-xs font-semibold border {{ $totalKeseluruhan >= 0 ? 'bg-[#004D28] text-[#D3E8DC] border-[#2E8556]' : 'bg-[#4C1111] text-[#FECACA] border-[#991B1B]' }}">
                        {{ $totalKeseluruhan >= 0 ? 'Surplus kas operasional' : 'Defisit kas operasional' }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Statistik Pelunasan Mahasiswa Periode Ini -->
        <div>
            <h3 class="text-xs sm:text-sm font-bold text-[var(--text-heading)] mb-3">
                Status pembayaran mahasiswa periode {{ $selectedLabel }}
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4">
                <div class="bg-[var(--bg-page)] border border-[var(--border)] rounded-xl p-4">
                    <p class="text-xs font-semibold text-[#52635B] dark:text-[#9AB3A6]">Mahasiswa aktif</p>
                    <p class="mt-1 text-xl font-bold font-display text-[var(--text-heading)] tabular-nums">
                        {{ number_format($totalMahasiswaAktif) }} <span class="text-xs font-normal text-[#52635B] dark:text-[#9AB3A6]">orang</span>
                    </p>
                    <p class="mt-1 text-xs text-[#52635B] dark:text-[#9AB3A6]">Total mahasiswa terdaftar aktif</p>
                </div>

                <div class="bg-[var(--bg-page)] border border-[var(--border)] rounded-xl p-4">
                    <p class="text-xs font-semibold text-[#734A00] dark:text-[#FED066]">Belum lunas</p>
                    <p class="mt-1 text-xl font-bold font-display text-[#734A00] dark:text-[#FED066] tabular-nums">
                        {{ number_format($mahasiswaMenunggak) }} <span class="text-xs font-normal text-[#52635B] dark:text-[#9AB3A6]">orang</span>
                    </p>
                    <p class="mt-1 text-xs text-[#52635B] dark:text-[#9AB3A6]">
                        @if(($totalMahasiswaBertagihan ?? 0) > 0)
                            {{ round(($mahasiswaMenunggak / $totalMahasiswaBertagihan) * 100) }}% dari {{ $totalMahasiswaBertagihan }} mahasiswa bertagihan
                        @else
                            Tidak ada tagihan aktif periode ini
                        @endif
                    </p>
                </div>

                <div class="bg-[var(--bg-page)] border border-[var(--border)] rounded-xl p-4">
                    <p class="text-xs font-semibold text-[#006837] dark:text-[#5FA680]">Sudah lunas</p>
                    <p class="mt-1 text-xl font-bold font-display text-[#006837] dark:text-[#5FA680] tabular-nums">
                        {{ number_format($mahasiswaLunas) }} <span class="text-xs font-normal text-[#52635B] dark:text-[#9AB3A6]">orang</span>
                    </p>
                    <p class="mt-1 text-xs text-[#52635B] dark:text-[#9AB3A6]">
                        @if(($totalMahasiswaBertagihan ?? 0) > 0)
                            {{ round(($mahasiswaLunas / $totalMahasiswaBertagihan) * 100) }}% bebas tanggungan periode ini
                        @else
                            Belum ada tagihan periode ini
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Workspace Bawah Asimetris: Riwayat Transaksi Terkini (8 col) + Menu Aksi Cepat Keuangan (4 col) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 md:gap-6 items-start">
        <!-- Riwayat Transaksi Terkini -->
        <section aria-labelledby="riwayat-terkini-heading" class="lg:col-span-8 bg-[var(--surface)] border border-[var(--border)] rounded-2xl overflow-hidden">
            <div class="px-5 py-4 sm:px-6 sm:py-5 border-b border-[var(--border)] flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <h2 id="riwayat-terkini-heading" class="text-base sm:text-lg font-bold font-display text-[var(--text-heading)]">
                        Riwayat Transaksi Terkini
                    </h2>
                    <p class="text-xs text-[#52635B] dark:text-[#9AB3A6] mt-0.5">
                        5 aktivitas kas dan pembayaran terverifikasi terakhir
                    </p>
                </div>
                <a href="{{ route('backend.keuangan.riwayat-transaksi.index') }}"
                   class="inline-flex items-center min-h-[44px] px-3 rounded-lg text-xs sm:text-sm font-semibold text-[#006837] dark:text-[#5FA680] hover:bg-[var(--primary-50)] dark:hover:bg-[var(--primary-100)] transition-colors whitespace-nowrap cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--primary-500)]">
                    Lihat semua
                </a>
            </div>

            @if($riwayatTerkini->isNotEmpty())
            <div class="divide-y divide-[var(--border)]">
                @foreach($riwayatTerkini as $riwayat)
                @php
                    $isTxKeuangan = ($riwayat instanceof \App\Models\TransaksiKeuangan);
                    $isKeluar = $isTxKeuangan ? $riwayat->isKeluar() : false;
                    $subjek = $riwayat->user->name ?? ($riwayat->subjek ?? 'Transaksi kas');
                    $initial = strtoupper(substr($subjek, 0, 1));
                    $keterangan = $isTxKeuangan
                        ? ($riwayat->kategori . ($riwayat->deskripsi ? ' · ' . \Illuminate\Support\Str::limit($riwayat->deskripsi, 40) : ''))
                        : ($riwayat->tagihan->nama_tagihan ?? 'Pembayaran mahasiswa');
                    $timeObj = $isTxKeuangan ? $riwayat->tanggal_transaksi : $riwayat->updated_at;
                @endphp
                <div class="flex items-center justify-between gap-3 px-5 py-4 sm:px-6">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-9 h-9 rounded-full bg-[var(--primary-100)] text-[#004D28] dark:text-[#A3CDB6] border border-[var(--primary-200)] dark:border-[var(--primary-700)] flex items-center justify-center text-xs font-bold shrink-0" aria-hidden="true">
                            {{ $initial }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-[var(--text-heading)] truncate">{{ $subjek }}</p>
                            <p class="text-xs text-[#52635B] dark:text-[#9AB3A6] truncate mt-0.5">
                                {{ $keterangan }}
                                @if(!$isTxKeuangan && !empty($riwayat->user->education['program_studi']))
                                    <span>&middot; {{ $riwayat->user->education['program_studi'] }}</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="text-right shrink-0">
                        <p class="text-xs sm:text-sm font-bold tabular-nums {{ $isKeluar ? 'text-[#B91C1C] dark:text-[#FCA5A5]' : 'text-[#006837] dark:text-[#5FA680]' }}">
                            {{ ($isKeluar ? '- Rp ' : '+ Rp ') . number_format($riwayat->nominal, 0, ',', '.') }}
                        </p>
                        <p class="text-xs text-[#52635B] dark:text-[#9AB3A6] mt-0.5 tabular-nums">
                            @if($timeObj && $timeObj->isToday())
                                Hari ini, {{ $timeObj->format('H:i') }}
                            @elseif($timeObj && $timeObj->isYesterday())
                                Kemarin, {{ $timeObj->format('H:i') }}
                            @elseif($timeObj)
                                {{ $timeObj->format('d M, H:i') }}
                            @else
                                -
                            @endif
                        </p>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="px-6 py-12 text-center">
                <p class="text-sm font-semibold text-[var(--text-heading)]">Belum ada transaksi terverifikasi</p>
                <p class="mt-1 text-xs sm:text-sm text-[#52635B] dark:text-[#9AB3A6] max-w-sm mx-auto">
                    Transaksi akan tampil di sini setelah pembayaran diverifikasi atau pemasukan/pengeluaran kas dicatat.
                </p>
                <a href="{{ route('backend.keuangan.pemasukan-pengeluaran.index') }}"
                   class="mt-4 inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl border border-[var(--border)] hover:border-[var(--primary-400)] text-xs sm:text-sm font-semibold text-[var(--text-heading)] transition-colors cursor-pointer">
                    Catat Transaksi Kas
                </a>
            </div>
            @endif
        </section>

        <!-- Menu Aksi & Rekap Keuangan Cepat -->
        <section aria-labelledby="aksi-keuangan-heading" class="lg:col-span-4 bg-[var(--surface)] border border-[var(--border)] rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-[var(--border)]">
                <h2 id="aksi-keuangan-heading" class="text-base font-bold font-display text-[var(--text-heading)]">
                    Aksi Cepat Keuangan
                </h2>
                <p class="text-xs text-[#52635B] dark:text-[#9AB3A6] mt-0.5">
                    Pintasan modul yang paling sering dipakai
                </p>
            </div>

            <div class="divide-y divide-[var(--border)]">
                <a href="{{ route('backend.keuangan.verifikasi.index') }}"
                   class="flex items-center justify-between gap-3 min-h-[52px] px-5 py-3 hover:bg-[var(--primary-50)]/60 dark:hover:bg-[var(--primary-50)] transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[var(--primary-500)]">
                    <span class="text-sm font-medium text-[var(--text-body)]">Verifikasi pembayaran</span>
                    <span class="px-2.5 py-0.5 rounded-md text-xs font-bold tabular-nums {{ $pembayaranPendingCount > 0 ? 'bg-[#FFF8E6] text-[#734A00] border border-[#E8C56E] dark:bg-[#2A2008] dark:text-[#FED066] dark:border-[#6B4A08]' : 'bg-[var(--bg-page)] text-[#52635B] dark:text-[#9AB3A6]' }}">
                        {{ $pembayaranPendingCount }}
                    </span>
                </a>

                <a href="{{ route('backend.keuangan.rekap-spp.index') }}"
                   class="flex items-center justify-between gap-3 min-h-[52px] px-5 py-3 hover:bg-[var(--primary-50)]/60 dark:hover:bg-[var(--primary-50)] transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[var(--primary-500)]">
                    <span class="text-sm font-medium text-[var(--text-body)]">Rekap SPP semester</span>
                    <span class="text-xs font-semibold text-[#006837] dark:text-[#5FA680]">Buka</span>
                </a>

                <a href="{{ route('backend.keuangan.rekap-tagihan-lainnya.index') }}"
                   class="flex items-center justify-between gap-3 min-h-[52px] px-5 py-3 hover:bg-[var(--primary-50)]/60 dark:hover:bg-[var(--primary-50)] transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[var(--primary-500)]">
                    <span class="text-sm font-medium text-[var(--text-body)]">Rekap tagihan non-SPP</span>
                    <span class="text-xs font-semibold text-[#006837] dark:text-[#5FA680]">Buka</span>
                </a>

                <a href="{{ route('backend.keuangan.tagihan.index') }}"
                   class="flex items-center justify-between gap-3 min-h-[52px] px-5 py-3 hover:bg-[var(--primary-50)]/60 dark:hover:bg-[var(--primary-50)] transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[var(--primary-500)]">
                    <span class="text-sm font-medium text-[var(--text-body)]">Manajemen tagihan</span>
                    <span class="text-xs font-semibold text-[#006837] dark:text-[#5FA680]">Buka</span>
                </a>

                <a href="{{ route('backend.keuangan.pemasukan-pengeluaran.index') }}"
                   class="flex items-center justify-between gap-3 min-h-[52px] px-5 py-3 hover:bg-[var(--primary-50)]/60 dark:hover:bg-[var(--primary-50)] transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[var(--primary-500)]">
                    <span class="text-sm font-medium text-[var(--text-body)]">Pemasukan &amp; pengeluaran kas</span>
                    <span class="text-xs font-semibold text-[#006837] dark:text-[#5FA680]">Buka</span>
                </a>
            </div>
        </section>
    </div>

</div>
@endsection
