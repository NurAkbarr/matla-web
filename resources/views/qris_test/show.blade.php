@extends('layouts.app')

@section('title', 'Bayar QRIS ' . $transaction->reference_code . ' - Uji Coba')

@section('content')
<div class="min-h-screen bg-[#F4F8F6] pt-28 pb-16">
    <div class="container mx-auto px-4 sm:px-6 lg:px-16">
        <div class="max-w-3xl mx-auto">

            <!-- Top Back & Switch Bar -->
            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                <a href="{{ route('qris_test.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-[#006837] hover:underline">
                    <span aria-hidden="true">&larr;</span>
                    <span>Buat Uji Coba Baru</span>
                </a>
                <a href="{{ route('qris_test.verify_panel', ['q' => $transaction->total_amount]) }}" class="inline-flex items-center justify-center min-h-[40px] px-4 py-2 rounded-xl border border-[#006837] bg-white hover:bg-[#006837] text-[#004D28] hover:text-white text-xs font-extrabold uppercase tracking-wider transition-colors">
                    Buka Panel Verifikasi Demo
                </a>
            </div>

            @if(session('success'))
                <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-sm font-semibold text-emerald-900">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-sm text-red-800">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Main Invoice Card -->
            <div class="bg-white border border-gray-200 rounded-3xl overflow-hidden shadow-sm">
                <!-- Header Status Strip -->
                <div class="px-6 py-5 border-b border-gray-100 flex flex-wrap items-center justify-between gap-3 bg-[#FAFDFB]">
                    <div>
                        <p class="text-[11px] font-black uppercase tracking-widest text-[#52635B]">Kode Referensi Uji Coba</p>
                        <p class="mt-0.5 font-mono text-base font-black text-[#14231B]">{{ $transaction->reference_code }}</p>
                    </div>
                    @php
                        $statusBadge = match($transaction->status) {
                            'verified' => 'bg-emerald-600 text-white',
                            'uploaded' => 'bg-[#FCA900] text-[#14231B]',
                            'rejected' => 'bg-red-600 text-white',
                            default => 'bg-[#EEF7F2] text-[#004D28] border border-[#B8D7C6]',
                        };
                    @endphp
                    <span class="px-3.5 py-1.5 rounded-full text-xs font-black uppercase tracking-wider {{ $statusBadge }}">
                        {{ $transaction->status_label }}
                    </span>
                </div>

                @if($transaction->status === 'verified')
                    <!-- Verified Paid State -->
                    <div class="p-6 sm:p-8 text-center border-b border-gray-100 bg-emerald-50/50">
                        <div class="w-16 h-16 rounded-full bg-[#006837] text-white flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.8" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <h1 class="text-2xl font-black text-[#14231B]">Pembayaran Terverifikasi Lunas!</h1>
                        <p class="mt-2 text-sm text-[#3C4A43] max-w-md mx-auto">
                            Dana sebesar <strong class="text-[#006837] tabular-nums">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</strong> atas nama <strong>{{ $transaction->payer_name }}</strong> telah cocok dengan mutasi merchant dan dikonfirmasi oleh <strong>{{ $transaction->verified_by }}</strong>
                            @if($transaction->verified_at)
                                pada {{ $transaction->verified_at->translatedFormat('d M Y, H:i') }} WIB.
                            @endif
                        </p>
                    </div>
                @endif

                <div class="p-6 sm:p-8 grid grid-cols-1 md:grid-cols-12 gap-8 items-start">
                    <!-- Left: Dynamic QRIS Box -->
                    <div class="md:col-span-6 flex flex-col items-center">
                        <div class="w-full max-w-[310px] rounded-2xl border-2 border-[#14231B]/10 bg-white p-5 text-center shadow-xs">
                            <div class="flex items-center justify-between pb-3 mb-3 border-b border-gray-100">
                                <span class="text-base font-black tracking-tight text-[#14231B]">QRIS</span>
                                <span class="px-2 py-0.5 rounded bg-[#EEF7F2] text-[#006837] text-[10px] font-extrabold uppercase tracking-wider">
                                    Nominal Otomatis
                                </span>
                            </div>

                            <p class="text-sm font-black text-[#14231B] uppercase tracking-wide">{{ $merchant['merchant_name'] }}</p>
                            <p class="text-[11px] font-mono text-[#52635B] mt-0.5">NMID: {{ $merchant['nmid'] }}</p>

                            <div class="my-4 flex items-center justify-center bg-white p-2 rounded-xl border border-gray-100">
                                <canvas
                                    id="qris-dynamic-canvas"
                                    class="w-[230px] h-[230px] max-w-full"
                                    aria-label="Kode QRIS Dinamis sebesar Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}"
                                ></canvas>
                            </div>

                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#52635B]">Total Bayar Otomatis</p>
                            <p class="text-2xl font-black text-[#006837] tabular-nums mt-0.5">
                                Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                            </p>
                        </div>

                        <button
                            type="button"
                            id="btn-download-qris"
                            class="mt-4 w-full max-w-[310px] min-h-[46px] px-4 py-2.5 rounded-xl bg-[#14231B] hover:bg-black text-white text-xs font-black uppercase tracking-wider transition-colors cursor-pointer flex items-center justify-center gap-2"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4"/>
                            </svg>
                            <span>Simpan Gambar QRIS (PNG)</span>
                        </button>
                        <p class="mt-2 text-[11px] text-[#52635B] text-center max-w-[300px] leading-relaxed">
                            Pakai 1 HP? Simpan gambar QRIS di atas, lalu buka GoPay, Dana, ShopeePay, BCA, atau BSI dan pilih <strong>Scan dari Galeri</strong>.
                        </p>
                    </div>

                    <!-- Right: Breakdown & Proof Upload -->
                    <div class="md:col-span-6 space-y-6">
                        <!-- Payment Breakdown -->
                        <div>
                            <h2 class="text-sm font-black uppercase tracking-wider text-[#14231B] mb-3">Rincian Pembayaran</h2>
                            <div class="rounded-2xl bg-[#F4F8F6] border border-[#DCE7E1] p-4 space-y-2.5 text-sm">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[#52635B]">Nama Pembayar</span>
                                    <span class="font-extrabold text-[#14231B] text-right">{{ $transaction->payer_name }}</span>
                                </div>
                                @if($transaction->payer_note)
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-[#52635B]">Keterangan</span>
                                        <span class="font-semibold text-[#14231B] text-right">{{ $transaction->payer_note }}</span>
                                    </div>
                                @endif
                                <div class="border-t border-[#D3E3DA] pt-2.5 flex items-center justify-between">
                                    <span class="text-[#52635B]">Nominal Pokok</span>
                                    <span class="font-bold text-[#14231B] tabular-nums">Rp {{ number_format($transaction->base_amount, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-[#52635B]">Biaya Layanan Sistem</span>
                                    <span class="font-bold text-[#14231B] tabular-nums">Rp {{ number_format($transaction->admin_fee, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-[#52635B]">Kode Unik Verifikasi</span>
                                    <span class="font-extrabold text-[#B45309] bg-[#FEF3C7] px-2 py-0.5 rounded tabular-nums">
                                        + Rp {{ str_pad((string) $transaction->unique_code, 3, '0', STR_PAD_LEFT) }}
                                    </span>
                                </div>
                                <div class="border-t border-[#C5DDD0] pt-3 flex items-center justify-between">
                                    <span class="font-black text-[#14231B]">Total di QRIS</span>
                                    <span class="text-lg font-black text-[#006837] tabular-nums">
                                        Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Upload Proof Section -->
                        @if($transaction->status !== 'verified')
                            <div
                                class="rounded-2xl border border-gray-200 p-5"
                                x-data="{
                                    previewUrl: null,
                                    onFileChange(e) {
                                        const file = e.target.files[0];
                                        if (!file) { this.previewUrl = null; return; }
                                        this.previewUrl = URL.createObjectURL(file);
                                    }
                                }"
                            >
                                <h2 class="text-sm font-black uppercase tracking-wider text-[#14231B]">
                                    {{ $transaction->proof_image ? 'Ganti Bukti Pembayaran' : 'Sudah Bayar? Upload Bukti' }}
                                </h2>
                                <p class="mt-1 text-xs text-[#52635B] leading-relaxed">
                                    Unggah screenshot bukti bayar QRIS untuk dicocokkan dengan nominal unik <strong class="tabular-nums">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</strong>.
                                </p>

                                @if($transaction->proof_url)
                                    <div class="mt-3 p-3 rounded-xl bg-[#FAFDFB] border border-[#DCE7E1]">
                                        <p class="text-[11px] font-bold text-[#006837] mb-2">Bukti yang sudah diunggah:</p>
                                        <img src="{{ $transaction->proof_url }}" alt="Bukti bayar {{ $transaction->reference_code }}" class="max-h-44 rounded-lg border border-gray-200 object-contain">
                                    </div>
                                @endif

                                <form method="POST" action="{{ route('qris_test.upload', $transaction->reference_code) }}" enctype="multipart/form-data" class="mt-4 space-y-3">
                                    @csrf
                                    <label class="block">
                                        <span class="sr-only">Pilih foto bukti pembayaran</span>
                                        <input
                                            type="file"
                                            name="proof_image"
                                            accept="image/jpeg,image/png,image/webp"
                                            required
                                            @change="onFileChange($event)"
                                            class="block w-full text-xs text-[#3C4A43] file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-extrabold file:bg-[#EEF7F2] file:text-[#004D28] hover:file:bg-[#DCF0E4] cursor-pointer"
                                        >
                                    </label>

                                    <template x-if="previewUrl">
                                        <div class="rounded-xl overflow-hidden border border-gray-200 bg-gray-50 p-2">
                                            <img :src="previewUrl" alt="Pratinjau bukti transfer" class="max-h-44 mx-auto rounded-lg object-contain">
                                        </div>
                                    </template>

                                    <button
                                        type="submit"
                                        class="w-full min-h-[46px] px-5 py-2.5 rounded-xl bg-[#006837] hover:bg-[#005A2F] text-white font-black text-xs uppercase tracking-widest transition-colors cursor-pointer"
                                    >
                                        Kirim Bukti Pembayaran
                                    </button>
                                </form>
                            </div>
                        @elseif($transaction->proof_url)
                            <div class="rounded-2xl border border-gray-200 p-4">
                                <p class="text-xs font-extrabold uppercase tracking-wider text-[#52635B] mb-2">Lampiran Bukti Bayar</p>
                                <img src="{{ $transaction->proof_url }}" alt="Bukti bayar {{ $transaction->reference_code }}" class="max-h-52 rounded-xl border border-gray-200 object-contain">
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

@push('scripts')
@vite(['resources/js/qrcode-lib.js'])
<script>
document.addEventListener('DOMContentLoaded', () => {
    const qrisPayload = @js($transaction->qris_payload);
    const merchantName = @js($merchant['merchant_name']);
    const merchantNmid = @js($merchant['nmid']);
    const totalLabel = @js('Rp ' . number_format($transaction->total_amount, 0, ',', '.'));
    const refCode = @js($transaction->reference_code);
    const canvas = document.getElementById('qris-dynamic-canvas');
    let qrRendered = false;

    function renderQr() {
        if (qrRendered || !window.QRCode || !canvas) return;
        qrRendered = true;
        window.QRCode.toCanvas(canvas, qrisPayload, {
            width: 260,
            margin: 2,
            errorCorrectionLevel: 'M',
            color: { dark: '#14231B', light: '#FFFFFF' },
        });
    }

    if (window.QRCode) {
        renderQr();
    } else {
        window.addEventListener('qrcode:ready', renderQr);
        window.addEventListener('load', renderQr);
    }

    const downloadBtn = document.getElementById('btn-download-qris');
    if (downloadBtn) {
        downloadBtn.addEventListener('click', async () => {
            if (!window.QRCode) return;

            // Compose a clean downloadable 720x960 QRIS PNG card for easy gallery scanning
            const card = document.createElement('canvas');
            card.width = 720;
            card.height = 960;
            const ctx = card.getContext('2d');

            ctx.fillStyle = '#FFFFFF';
            ctx.fillRect(0, 0, 720, 960);

            // Top emerald accent bar
            ctx.fillStyle = '#006837';
            ctx.fillRect(0, 0, 720, 18);

            // Header text
            ctx.fillStyle = '#14231B';
            ctx.font = '800 38px sans-serif';
            ctx.textAlign = 'center';
            ctx.fillText('QRIS PEMBAYARAN', 360, 84);

            ctx.fillStyle = '#006837';
            ctx.font = '800 30px sans-serif';
            ctx.fillText(merchantName.toUpperCase(), 360, 134);

            ctx.fillStyle = '#52635B';
            ctx.font = '600 20px monospace';
            ctx.fillText('NMID: ' + merchantNmid, 360, 170);

            // Render high-res QR code onto offscreen canvas
            const qrCanvas = document.createElement('canvas');
            await window.QRCode.toCanvas(qrCanvas, qrisPayload, {
                width: 520,
                margin: 3,
                errorCorrectionLevel: 'M',
                color: { dark: '#000000', light: '#FFFFFF' },
            });
            ctx.drawImage(qrCanvas, 100, 200, 520, 520);

            // Amount box
            ctx.fillStyle = '#F4F8F6';
            ctx.fillRect(90, 748, 540, 128);
            ctx.strokeStyle = '#C5DDD0';
            ctx.lineWidth = 2;
            ctx.strokeRect(90, 748, 540, 128);

            ctx.fillStyle = '#52635B';
            ctx.font = '700 20px sans-serif';
            ctx.fillText('TOTAL PEMBAYARAN OTOMATIS', 360, 788);

            ctx.fillStyle = '#006837';
            ctx.font = '900 44px sans-serif';
            ctx.fillText(totalLabel, 360, 846);

            ctx.fillStyle = '#6B7A72';
            ctx.font = '600 18px monospace';
            ctx.fillText('Ref: ' + refCode, 360, 922);

            const link = document.createElement('a');
            link.download = 'QRIS-' + refCode + '.png';
            link.href = card.toDataURL('image/png');
            link.click();
        });
    }
});
</script>
@endpush
@endsection

