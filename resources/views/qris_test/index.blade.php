@extends('layouts.app')

@section('title', 'Uji Coba QRIS Dinamis - Matla Islamic Academy')

@section('content')
<div class="min-h-screen bg-[#F4F8F6] pt-28 pb-16">
    <div class="container mx-auto px-4 sm:px-6 lg:px-16">
        <div class="max-w-4xl mx-auto">

            <!-- Sandbox Notice Banner & Quick Switch -->
            <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white border border-[#D8E5DE] rounded-2xl p-5 shadow-xs">
                <div class="flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-[#EEF7F2] text-[#006837] flex items-center justify-center shrink-0 mt-0.5" aria-hidden="true">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 4h6v6H4V4zm10 0h6v6h-6V4zM4 14h6v6H4v-6zm10 3h2m2 0h2m-6 3h6m-6-6h2"/>
                        </svg>
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-full bg-[#FEF3C7] text-[#92400E] text-[10px] font-extrabold uppercase tracking-wider">
                                Sandbox Uji Coba
                            </span>
                            <span class="text-xs font-semibold text-[#52635B]">Terpisah dari sistem PMB &amp; Keuangan</span>
                        </div>
                        <h1 class="mt-1 text-xl sm:text-2xl font-black text-[#14231B] tracking-tight">
                            Simulasi Pembayaran QRIS Dinamis
                        </h1>
                    </div>
                </div>

                <a
                    href="{{ route('qris_test.verify_panel') }}"
                    class="inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 rounded-xl border border-[#006837] bg-[#EEF7F2] hover:bg-[#006837] text-[#004D28] hover:text-white text-xs font-extrabold uppercase tracking-wider transition-colors shrink-0"
                >
                    Panel Verifikasi Demo
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <!-- Left: Create Sandbox Payment Form -->
                <div class="lg:col-span-7 bg-white border border-gray-200 rounded-2xl p-6 sm:p-8 shadow-xs">
                    <h2 class="text-lg font-extrabold text-[#14231B]">Buat Tagihan Uji Coba</h2>
                    <p class="mt-1 text-sm text-[#52635B] leading-relaxed">
                        Nominal terkunci otomatis di dalam QRIS ditambah <strong>Kode Unik 3 digit</strong> agar bendahara langsung mengenali pembayar dari notifikasi merchant.
                    </p>

                    @if($errors->any())
                        <div class="mt-5 p-4 rounded-xl bg-red-50 border border-red-200 text-sm text-red-800">
                            <ul class="list-disc pl-5 space-y-1">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form
                        method="POST"
                        action="{{ route('qris_test.store') }}"
                        class="mt-6 space-y-5"
                        x-data="{
                            baseAmount: {{ (int) old('base_amount', 1000) }},
                            adminFee: {{ (int) old('admin_fee', 250) }},
                            formatRupiah(num) {
                                const n = parseInt(num || 0, 10);
                                return 'Rp ' + (isNaN(n) ? 0 : n).toLocaleString('id-ID');
                            }
                        }"
                    >
                        @csrf

                        <div>
                            <label for="payer_name" class="block text-xs font-extrabold uppercase tracking-wider text-[#14231B] mb-2">
                                Nama Pembayar <span class="text-red-600">*</span>
                            </label>
                            <input
                                id="payer_name"
                                type="text"
                                name="payer_name"
                                value="{{ old('payer_name') }}"
                                required
                                placeholder="Contoh: Abu Uwais / Nurul Akbar"
                                class="w-full min-h-[46px] px-4 py-2.5 rounded-xl border border-gray-300 bg-white text-sm font-medium text-[#14231B] placeholder:text-[#6B7A72] focus:border-[#006837] focus:ring-2 focus:ring-[#006837]/15 focus:outline-none"
                            >
                        </div>

                        <div>
                            <label for="payer_note" class="block text-xs font-extrabold uppercase tracking-wider text-[#14231B] mb-2">
                                Keterangan (Opsional)
                            </label>
                            <input
                                id="payer_note"
                                type="text"
                                name="payer_note"
                                value="{{ old('payer_note', 'Tes QRIS Dinamis Matla') }}"
                                placeholder="Contoh: Tes Pembayaran PMB"
                                class="w-full min-h-[46px] px-4 py-2.5 rounded-xl border border-gray-300 bg-white text-sm font-medium text-[#14231B] placeholder:text-[#6B7A72] focus:border-[#006837] focus:ring-2 focus:ring-[#006837]/15 focus:outline-none"
                            >
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="base_amount" class="block text-xs font-extrabold uppercase tracking-wider text-[#14231B] mb-2">
                                    Nominal Pokok (Rp)
                                </label>
                                <input
                                    id="base_amount"
                                    type="number"
                                    name="base_amount"
                                    x-model.number="baseAmount"
                                    min="100"
                                    max="500000"
                                    required
                                    class="w-full min-h-[46px] px-4 py-2.5 rounded-xl border border-gray-300 bg-white text-sm font-bold text-[#14231B] tabular-nums focus:border-[#006837] focus:ring-2 focus:ring-[#006837]/15 focus:outline-none"
                                >
                            </div>

                            <div>
                                <label for="admin_fee" class="block text-xs font-extrabold uppercase tracking-wider text-[#14231B] mb-2">
                                    Biaya Layanan Sistem (Rp)
                                </label>
                                <input
                                    id="admin_fee"
                                    type="number"
                                    name="admin_fee"
                                    x-model.number="adminFee"
                                    min="0"
                                    max="10000"
                                    required
                                    class="w-full min-h-[46px] px-4 py-2.5 rounded-xl border border-gray-300 bg-white text-sm font-bold text-[#14231B] tabular-nums focus:border-[#006837] focus:ring-2 focus:ring-[#006837]/15 focus:outline-none"
                                >
                            </div>
                        </div>

                        <!-- Live Breakdown Preview -->
                        <div class="rounded-xl bg-[#F4F8F6] border border-[#DCE7E1] p-4 space-y-2 text-sm">
                            <div class="flex items-center justify-between text-[#3C4A43]">
                                <span>Nominal Pokok</span>
                                <span class="font-bold text-[#14231B] tabular-nums" x-text="formatRupiah(baseAmount)"></span>
                            </div>
                            <div class="flex items-center justify-between text-[#3C4A43]">
                                <span>Biaya Layanan Sistem</span>
                                <span class="font-bold text-[#14231B] tabular-nums" x-text="formatRupiah(adminFee)"></span>
                            </div>
                            <div class="flex items-center justify-between text-[#3C4A43]">
                                <span>Kode Unik Verifikasi</span>
                                <span class="font-bold text-[#006837] tabular-nums">+ Rp 001 s.d. 499 (otomatis)</span>
                            </div>
                            <div class="pt-2.5 mt-2 border-t border-[#D3E3DA] flex items-center justify-between">
                                <span class="font-extrabold text-[#14231B]">Estimasi Total di QRIS</span>
                                <span class="text-base font-black text-[#006837] tabular-nums" x-text="formatRupiah((parseInt(baseAmount || 0) + parseInt(adminFee || 0))) + ' + kode unik'"></span>
                            </div>
                        </div>

                        <button
                            type="submit"
                            class="w-full min-h-[50px] px-6 py-3.5 rounded-xl bg-[#006837] hover:bg-[#005A2F] text-white font-black text-sm uppercase tracking-wider transition-colors shadow-sm cursor-pointer"
                        >
                            Buat QRIS Dinamis Sekarang
                        </button>
                    </form>
                </div>

                <!-- Right: Connected Merchant Info & Recent Tests -->
                <div class="lg:col-span-5 space-y-6">
                    <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-xs">
                        <p class="text-[11px] font-black uppercase tracking-widest text-[#006837]">Merchant Penerima Aktif</p>
                        <h3 class="mt-1.5 text-lg font-black text-[#14231B]">{{ $merchant['merchant_name'] }}</h3>
                        <dl class="mt-3 space-y-2 text-xs text-[#52635B]">
                            <div class="flex items-center justify-between py-1.5 border-b border-gray-100">
                                <dt class="font-semibold">Penyedia QRIS</dt>
                                <dd class="font-bold text-[#14231B]">GoPay Merchant (UMI)</dd>
                            </div>
                            <div class="flex items-center justify-between py-1.5 border-b border-gray-100">
                                <dt class="font-semibold">NMID</dt>
                                <dd class="font-mono font-bold text-[#14231B]">{{ $merchant['nmid'] }}</dd>
                            </div>
                            <div class="flex items-center justify-between py-1.5 border-b border-gray-100">
                                <dt class="font-semibold">Kota</dt>
                                <dd class="font-bold text-[#14231B]">{{ $merchant['merchant_city'] }}</dd>
                            </div>
                            <div class="flex items-center justify-between py-1.5">
                                <dt class="font-semibold">Validasi CRC16</dt>
                                <dd class="font-bold {{ $merchant['is_valid_crc'] ? 'text-[#006837]' : 'text-red-600' }}">
                                    {{ $merchant['is_valid_crc'] ? 'Valid (Standar EMVCo BI)' : 'Tidak Valid' }}
                                </dd>
                            </div>
                        </dl>
                    </div>

                    @if($recentTransactions->isNotEmpty())
                        <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-xs">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-sm font-black uppercase tracking-wider text-[#14231B]">Riwayat Test Terbaru</h3>
                                <a href="{{ route('qris_test.verify_panel') }}" class="text-xs font-bold text-[#006837] hover:underline">
                                    Kelola Semua
                                </a>
                            </div>
                            <div class="space-y-3">
                                @foreach($recentTransactions as $item)
                                    <a
                                        href="{{ route('qris_test.show', $item->reference_code) }}"
                                        class="block p-3.5 rounded-xl border border-gray-100 hover:border-[#006837] bg-[#FAFDFB] transition-colors"
                                    >
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="text-sm font-extrabold text-[#14231B] truncate">{{ $item->payer_name }}</span>
                                            <span class="text-sm font-black text-[#006837] tabular-nums shrink-0">
                                                Rp {{ number_format($item->total_amount, 0, ',', '.') }}
                                            </span>
                                        </div>
                                        <div class="mt-1.5 flex items-center justify-between gap-2 text-[11px]">
                                            <span class="font-mono text-[#52635B]">{{ $item->reference_code }}</span>
                                            @php
                                                $badgeClass = match($item->status) {
                                                    'verified' => 'bg-emerald-100 text-emerald-800',
                                                    'uploaded' => 'bg-amber-100 text-amber-900',
                                                    'rejected' => 'bg-red-100 text-red-800',
                                                    default => 'bg-gray-100 text-gray-700',
                                                };
                                            @endphp
                                            <span class="px-2 py-0.5 rounded-full font-bold {{ $badgeClass }}">
                                                {{ $item->status_label }}
                                            </span>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
