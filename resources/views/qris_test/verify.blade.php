@extends('layouts.app')

@section('title', 'Panel Verifikasi Demo QRIS - Matla Islamic Academy')

@section('content')
<div
    class="min-h-screen bg-[#F4F8F6] pt-28 pb-16"
    x-data="{
        proofModalOpen: false,
        proofImage: '',
        proofTitle: '',
        openProof(url, title) {
            this.proofImage = url;
            this.proofTitle = title;
            this.proofModalOpen = true;
            document.body.classList.add('overflow-hidden');
        },
        closeProof() {
            this.proofModalOpen = false;
            document.body.classList.remove('overflow-hidden');
        }
    }"
    @keydown.escape.window="if (proofModalOpen) closeProof()"
>
    <div class="container mx-auto px-4 sm:px-6 lg:px-16">
        <div class="max-w-6xl mx-auto">

            <!-- Header -->
            <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white border border-[#D8E5DE] rounded-2xl p-5 sm:p-6 shadow-xs">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full bg-[#FEF3C7] text-[#92400E] text-[10px] font-extrabold uppercase tracking-wider">
                            Panel Demo Keuangan
                        </span>
                        <span class="text-xs font-semibold text-[#52635B]">Merchant: {{ $merchant['merchant_name'] }}</span>
                    </div>
                    <h1 class="mt-1 text-xl sm:text-2xl font-black text-[#14231B] tracking-tight">
                        Verifikasi Mutasi &amp; Kode Unik QRIS
                    </h1>
                    <p class="mt-1 text-sm text-[#52635B]">
                        Ketik nominal unik dari notifikasi aplikasi GoPay Merchant (contoh: <strong>1397</strong>) untuk langsung menemukan transaksi pembayar.
                    </p>
                </div>

                <a
                    href="{{ route('qris_test.index') }}"
                    class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-xl bg-[#006837] hover:bg-[#005A2F] text-white text-xs font-black uppercase tracking-wider transition-colors shrink-0"
                >
                    + Buat Transaksi Uji Coba
                </a>
            </div>

            @if(session('success'))
                <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-sm font-semibold text-emerald-900">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Filters & Instant Search by Unique Amount -->
            <div class="mb-6 bg-white border border-gray-200 rounded-2xl p-5 space-y-4">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex flex-wrap items-center gap-2">
                        @php
                            $tabs = [
                                '' => ['label' => 'Semua', 'count' => $counts['all']],
                                'uploaded' => ['label' => 'Menunggu Verifikasi', 'count' => $counts['uploaded']],
                                'pending' => ['label' => 'Belum Upload', 'count' => $counts['pending']],
                                'verified' => ['label' => 'Lunas', 'count' => $counts['verified']],
                            ];
                        @endphp
                        @foreach($tabs as $key => $tab)
                            @php $active = $status === $key; @endphp
                            <a
                                href="{{ route('qris_test.verify_panel', array_filter(['status' => $key, 'q' => $search])) }}"
                                class="inline-flex items-center gap-2 min-h-[40px] px-3.5 py-2 rounded-xl text-xs font-extrabold transition-colors {{ $active ? 'bg-[#006837] text-white' : 'bg-[#F4F8F6] text-[#3C4A43] hover:bg-[#E4EFE9]' }}"
                            >
                                <span>{{ $tab['label'] }}</span>
                                <span class="px-1.5 py-0.5 rounded text-[10px] {{ $active ? 'bg-white/20 text-white' : 'bg-white text-[#52635B]' }}">
                                    {{ $tab['count'] }}
                                </span>
                            </a>
                        @endforeach
                    </div>

                    <form method="GET" action="{{ route('qris_test.verify_panel') }}" class="flex items-stretch gap-2 w-full md:w-auto md:min-w-[320px]">
                        @if($status !== '')
                            <input type="hidden" name="status" value="{{ $status }}">
                        @endif
                        <input
                            type="search"
                            name="q"
                            value="{{ $search }}"
                            placeholder="Cari nominal unik (mis. 1397) atau nama..."
                            class="flex-1 min-h-[42px] px-3.5 py-2 rounded-xl border border-gray-300 text-sm text-[#14231B] placeholder:text-[#6B7A72] focus:border-[#006837] focus:outline-none"
                        >
                        <button type="submit" class="min-h-[42px] px-4 rounded-xl bg-[#14231B] hover:bg-black text-white text-xs font-black uppercase tracking-wider cursor-pointer">
                            Cari
                        </button>
                    </form>
                </div>
            </div>

            <!-- Transactions Table / List -->
            @if($transactions->isEmpty())
                <div class="bg-white border border-gray-200 rounded-2xl p-12 text-center">
                    <p class="text-base font-extrabold text-[#14231B]">Belum ada data transaksi uji coba</p>
                    <p class="mt-1 text-sm text-[#52635B]">Buat tagihan Rp 1.000 di halaman simulasi untuk mulai mencoba QRIS Dinamis.</p>
                    <a href="{{ route('qris_test.index') }}" class="mt-5 inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-xl bg-[#006837] text-white text-xs font-black uppercase tracking-wider">
                        Buat Transaksi Uji Coba
                    </a>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($transactions as $tx)
                        @php
                            $badgeClass = match($tx->status) {
                                'verified' => 'bg-emerald-100 text-emerald-800',
                                'uploaded' => 'bg-[#FEF3C7] text-[#92400E]',
                                'rejected' => 'bg-red-100 text-red-800',
                                default => 'bg-gray-100 text-gray-700',
                            };
                        @endphp
                        <div class="bg-white border border-gray-200 rounded-2xl p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-5 shadow-xs">
                            <div class="flex flex-col sm:flex-row sm:items-center gap-4 flex-1 min-w-0">
                                <!-- Highlighted Unique Amount Box -->
                                <div class="sm:min-w-[165px] rounded-xl bg-[#EEF7F2] border border-[#C5DDD0] px-4 py-3 text-left sm:text-center shrink-0">
                                    <p class="text-[10px] font-black uppercase tracking-wider text-[#004D28]">Nominal Unik</p>
                                    <p class="mt-0.5 text-xl font-black text-[#006837] tabular-nums">
                                        Rp {{ number_format($tx->total_amount, 0, ',', '.') }}
                                    </p>
                                    <p class="mt-0.5 text-[10px] font-semibold text-[#52635B] tabular-nums">
                                        {{ number_format($tx->base_amount, 0, ',', '.') }} + {{ number_format($tx->admin_fee, 0, ',', '.') }} + <strong class="text-[#B45309]">{{ str_pad((string) $tx->unique_code, 3, '0', STR_PAD_LEFT) }}</strong>
                                    </p>
                                </div>

                                <!-- Payer Details -->
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold {{ $badgeClass }}">
                                            {{ $tx->status_label }}
                                        </span>
                                        <a href="{{ route('qris_test.show', $tx->reference_code) }}" class="font-mono text-xs font-bold text-[#006837] hover:underline">
                                            {{ $tx->reference_code }}
                                        </a>
                                        <span class="text-xs text-[#52635B]">
                                            {{ $tx->created_at->translatedFormat('d M Y, H:i') }}
                                        </span>
                                    </div>
                                    <p class="mt-1.5 text-base font-extrabold text-[#14231B] truncate">{{ $tx->payer_name }}</p>
                                    @if($tx->payer_note)
                                        <p class="text-xs text-[#52635B] mt-0.5">{{ $tx->payer_note }}</p>
                                    @endif
                                    @if($tx->status === 'verified' && $tx->verified_at)
                                        <p class="text-xs font-semibold text-emerald-700 mt-1">
                                            Diverifikasi oleh {{ $tx->verified_by }} pada {{ $tx->verified_at->translatedFormat('d M Y, H:i') }}
                                        </p>
                                    @endif
                                </div>
                            </div>

                            <!-- Proof & Action Controls -->
                            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                                @if($tx->proof_url)
                                    <button
                                        type="button"
                                        @click="openProof(@js($tx->proof_url), @js($tx->payer_name . ' · Rp ' . number_format($tx->total_amount, 0, ',', '.')))"
                                        class="min-h-[42px] px-3.5 py-2 rounded-xl border border-gray-300 bg-white hover:bg-gray-50 text-xs font-extrabold text-[#14231B] cursor-pointer"
                                    >
                                        Lihat Bukti
                                    </button>
                                @else
                                    <span class="px-3 py-2 text-xs font-semibold text-[#6B7A72]">Belum upload bukti</span>
                                @endif

                                @if($tx->status !== 'verified')
                                    <form method="POST" action="{{ route('qris_test.verify', $tx->reference_code) }}">
                                        @csrf
                                        <button
                                            type="submit"
                                            class="min-h-[42px] px-4 py-2 rounded-xl bg-[#006837] hover:bg-[#005A2F] text-white text-xs font-black uppercase tracking-wider cursor-pointer"
                                        >
                                            Konfirmasi Lunas
                                        </button>
                                    </form>
                                @endif

                                @if($tx->status === 'uploaded')
                                    <form method="POST" action="{{ route('qris_test.reject', $tx->reference_code) }}">
                                        @csrf
                                        <button
                                            type="submit"
                                            class="min-h-[42px] px-3.5 py-2 rounded-xl border border-red-200 bg-red-50 hover:bg-red-100 text-red-800 text-xs font-extrabold cursor-pointer"
                                        >
                                            Tolak
                                        </button>
                                    </form>
                                @endif

                                <form method="POST" action="{{ route('qris_test.destroy', $tx->reference_code) }}" onsubmit="return confirm('Hapus data uji coba ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="min-h-[42px] px-3 py-2 rounded-xl text-xs font-bold text-[#6B7A72] hover:text-red-700 hover:bg-red-50 cursor-pointer"
                                        title="Hapus data test"
                                    >
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if($transactions->hasPages())
                    <div class="mt-8">
                        {{ $transactions->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>

    <!-- Proof Image Lightbox Modal -->
    <div
        x-show="proofModalOpen"
        x-cloak
        role="dialog"
        aria-modal="true"
        class="fixed inset-0 z-[120] flex items-center justify-center p-4"
    >
        <div class="absolute inset-0 bg-black/75" @click="closeProof()"></div>
        <div class="relative bg-white rounded-2xl max-w-xl w-full overflow-hidden border border-gray-200 shadow-2xl" @click.stop>
            <div class="flex items-center justify-between px-5 py-3.5 border-b border-gray-100">
                <h3 class="text-sm font-extrabold text-[#14231B]" x-text="proofTitle"></h3>
                <button
                    type="button"
                    @click="closeProof()"
                    aria-label="Tutup pratinjau bukti"
                    class="w-10 h-10 rounded-xl hover:bg-gray-100 text-[#14231B] flex items-center justify-center cursor-pointer"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div class="p-4 bg-[#14231B] flex items-center justify-center">
                <img :src="proofImage" :alt="proofTitle" class="max-h-[70vh] w-auto object-contain rounded-lg">
            </div>
        </div>
    </div>
</div>
@endsection
