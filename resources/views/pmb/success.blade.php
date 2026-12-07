@extends('layouts.app')

@section('title', 'Pendaftaran Berhasil')

@section('content')
<div class="min-h-screen bg-[#F4F8F6] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-lg w-full">
        <div
            class="bg-white rounded-3xl shadow-xl p-7 sm:p-10 md:p-12 text-center border border-[#E3EBE7]"
            x-data="{
                seconds: 5,
                paused: false,
                copied: false,
                waUrl: @js($waGroupUrl),
                regCode: @js($registration->registration_code),
                timer: null,
                init() {
                    this.startTimer();
                },
                startTimer() {
                    if (this.timer) clearInterval(this.timer);
                    this.timer = setInterval(() => {
                        if (this.paused) return;
                        if (this.seconds <= 1) {
                            this.seconds = 0;
                            clearInterval(this.timer);
                            window.location.href = this.waUrl;
                        } else {
                            this.seconds--;
                        }
                    }, 1000);
                },
                togglePause() {
                    this.paused = !this.paused;
                },
                copyCode() {
                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        navigator.clipboard.writeText(this.regCode);
                    }
                    this.copied = true;
                    setTimeout(() => { this.copied = false; }, 2200);
                }
            }"
        >
            <div class="w-20 h-20 bg-[#EEF7F2] rounded-full flex items-center justify-center mx-auto mb-6 border border-[#D3E8DC]">
                <svg class="w-10 h-10 text-[#006837]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>

            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#14231B] mb-3 tracking-tight">Pendaftaran Berhasil!</h1>
            <p class="text-sm sm:text-base text-[#3C4A43] mb-6 leading-relaxed">
                Alhamdulillah, berkas pendaftaran <strong class="text-[#14231B]">{{ $registration->study_program }}</strong> Anda telah kami terima. Tim kami akan memverifikasi data dan mutasi pembayaran Anda dalam waktu 2x24 jam kerja.
            </p>

            <!-- Nomor Registrasi -->
            <div class="bg-[#F4F8F6] rounded-2xl p-5 border border-[#E3EBE7] mb-6">
                <p class="text-xs font-bold text-[#64746C] uppercase tracking-wider mb-1">Nomor Registrasi Anda</p>
                <p class="text-2xl sm:text-3xl font-black text-[#006837] tracking-wider select-all break-all">{{ $registration->registration_code }}</p>
                <div class="mt-3 flex items-center justify-center">
                    <button
                        type="button"
                        @click="copyCode()"
                        class="inline-flex items-center gap-1.5 px-4 py-2 min-h-[40px] rounded-xl bg-white border border-[#D3E8DC] hover:bg-[#EEF7F2] text-xs font-bold text-[#004D28] transition-colors cursor-pointer"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                        </svg>
                        <span x-text="copied ? 'Nomor Tersalin!' : 'Salin Nomor Registrasi'"></span>
                    </button>
                </div>
            </div>

            <!-- Auto-Redirect Box ke Grup WhatsApp Prodi -->
            <div class="bg-[#EEF7F2] border border-[#A3CDB6] rounded-2xl p-5 mb-6 text-left">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#128C4A] text-white flex items-center justify-center shrink-0 mt-0.5">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-extrabold text-[#14231B]">Langkah Selanjutnya: Gabung {{ $waGroupLabel }}</p>
                        <p class="text-xs text-[#3C4A43] mt-1 leading-relaxed" aria-live="polite">
                            <span x-show="!paused && seconds > 0">
                                Anda akan diarahkan otomatis dalam <strong class="text-[#004D28]" x-text="seconds"></strong> detik. Simpan nomor registrasi Anda terlebih dahulu.
                            </span>
                            <span x-show="!paused && seconds === 0" x-cloak>
                                Sedang membuka Grup WhatsApp... Jika belum terbuka otomatis, silakan ketuk tombol hijau di bawah.
                            </span>
                            <span x-show="paused" x-cloak>
                                Pengalihan otomatis dijeda. Anda bisa mencatat nomor registrasi, lalu ketuk tombol hijau di bawah untuk bergabung.
                            </span>
                        </p>
                    </div>
                </div>

                <div class="mt-4 flex flex-col sm:flex-row gap-2.5">
                    <a
                        href="{{ $waGroupUrl }}"
                        class="flex-1 min-h-[48px] px-5 py-3 bg-[#128C4A] hover:bg-[#0F763E] text-white rounded-xl font-bold text-sm flex items-center justify-center gap-2 transition-colors shadow-sm cursor-pointer"
                    >
                        <span>Gabung {{ $waGroupLabel }}</span>
                    </a>
                    <button
                        type="button"
                        @click="togglePause()"
                        x-show="seconds > 0"
                        class="min-h-[48px] px-4 py-3 bg-white hover:bg-[#F4F8F6] text-[#14231B] border border-[#A3CDB6] rounded-xl font-bold text-xs transition-colors cursor-pointer shrink-0"
                        x-text="paused ? 'Lanjutkan Hitung' : 'Tahan Dulu'"
                    ></button>
                </div>
            </div>

            <p class="text-xs text-[#64746C] mb-6 leading-relaxed">
                Simpan nomor registrasi di atas untuk mengecek status verifikasi secara berkala di menu Cek Status.
            </p>

            <div class="flex flex-col sm:flex-row gap-3">
                <a href="{{ route('pmb.status') }}" class="flex-1 min-h-[46px] py-3 px-4 bg-[#EEF7F2] hover:bg-[#D3E8DC] text-[#004D28] rounded-xl font-bold text-sm flex items-center justify-center transition-colors">
                    Cek Status Pendaftaran
                </a>
                <a href="{{ url('/') }}" class="flex-1 min-h-[46px] py-3 px-4 bg-gray-100 hover:bg-gray-200 text-[#14231B] rounded-xl font-bold text-sm flex items-center justify-center transition-colors">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
