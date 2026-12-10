@extends('layouts.app')

@section('title', 'Cek Status Pendaftaran')

@section('content')
<div class="min-h-screen bg-gray-50 py-16 px-4 sm:px-6 lg:px-8 relative overflow-hidden flex items-center justify-center">
    <!-- Decorative background elements -->
    <div class="absolute top-0 right-0 w-96 h-96 bg-primary/10 rounded-full translate-x-1/2 -translate-y-1/2 blur-3xl"></div>
    <div class="absolute bottom-0 left-0 w-96 h-96 bg-emerald-400/10 rounded-full -translate-x-1/2 translate-y-1/2 blur-3xl"></div>

    <div class="max-w-2xl w-full relative z-10">
        
        <div class="text-center mb-10">
            <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight">Cek Status Registrasi</h1>
            <p class="mt-3 text-gray-500 font-medium">Pantau terus perkembangan berkas pendaftaran Anda</p>
        </div>

        @if(!isset($registration))
        <!-- State 1: Search Form -->
        <div class="bg-white/80 backdrop-blur-xl rounded-[2.5rem] shadow-xl p-8 md:p-12 border border-white">
            
            @if(session('error'))
            <div class="mb-8 p-4 bg-red-50 border border-red-100 rounded-2xl flex items-start space-x-3 text-red-600">
                <svg class="w-6 h-6 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="text-sm font-bold">{{ session('error') }}</span>
            </div>
            @endif

            <form action="{{ route('pmb.status.check') }}" method="POST" class="space-y-6" x-data="{ loading: false }" @submit="loading = true">
                @csrf
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Nomor Registrasi PMB</label>
                    <input type="text" name="registration_code" required class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:outline-none focus:ring-4 focus:ring-primary/10 focus:border-primary transition-all text-lg font-bold tracking-wider placeholder-gray-300" placeholder="PMB-202X-XXX" value="{{ old('registration_code') }}">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Nomor WhatsApp Terdaftar</label>
                    <input type="text" name="whatsapp_number" required class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:outline-none focus:ring-4 focus:ring-primary/10 focus:border-primary transition-all text-lg font-bold tracking-wider placeholder-gray-300" placeholder="08xxxxxxxxxx" value="{{ old('whatsapp_number') }}">
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full py-4 bg-primary hover:bg-primary-dark text-white font-bold rounded-2xl shadow-xl shadow-primary/20 transition-all text-lg flex items-center justify-center space-x-2 disabled:opacity-50 disabled:cursor-not-allowed" :disabled="loading">
                        <template x-if="!loading">
                            <div class="flex items-center space-x-2">
                                <span>Cari Data Saya</span>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                        </template>
                        <template x-if="loading">
                            <div class="flex items-center space-x-2">
                                <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span>Sedang Mencari...</span>
                            </div>
                        </template>
                    </button>
                </div>
            </form>
        </div>
        @else
        <!-- State 2: Status Result -->
        <div class="bg-white/80 backdrop-blur-xl rounded-[2.5rem] shadow-xl p-8 md:p-12 border border-white text-center">
            
            @if($registration->status == 'pending')
            <div class="w-24 h-24 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-6 animate-pulse">
                <svg class="w-12 h-12 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <h2 class="text-2xl font-black text-gray-900 mb-2">Sedang Diperiksa</h2>
            <p class="text-gray-500 font-medium mb-8">Berkas Anda sedang dalam antrean pengecekan oleh Tim Admisi kami.</p>

            @elseif($registration->status == 'verified')
            <div class="w-24 h-24 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-12 h-12 text-blue-500 animate-[spin_3s_linear_infinite]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            </div>
            <h2 class="text-2xl font-black text-gray-900 mb-2">Terverifikasi (Tahap Penilaian)</h2>
            <p class="text-gray-500 font-medium mb-8">Data dan pembayaran Anda telah divalidasi. Keputusan akhir kelulusan akan segera diumumkan.</p>

            @elseif($registration->status == 'rejected')
            <div class="w-24 h-24 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-12 h-12 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg>
            </div>
            <h2 class="text-2xl font-black text-gray-900 mb-2">Mohon Maaf, Ditolak</h2>
            <p class="text-gray-500 font-medium mb-6">Pendaftaran Anda tidak dapat kami proses saat ini.</p>
            @if($registration->admin_notes)
            <div class="bg-red-50 border border-red-100 text-red-700 p-4 rounded-xl text-sm italic mb-8 max-w-md mx-auto text-left">
                <strong>Catatan Admin:</strong> {{ $registration->admin_notes }}
            </div>
            @endif

            @elseif($registration->status == 'accepted')
            @php
                $waGroup = \App\Http\Controllers\PmbRegistrationController::resolveWaGroup($registration);
            @endphp
            <div class="w-20 h-20 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-5">
                <svg class="w-10 h-10 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.8" d="M5 13l4 4L19 7"></path></svg>
            </div>

            <h2 class="text-2xl sm:text-3xl font-black text-gray-900 mb-2">Selamat, Anda Diterima!</h2>
            <p class="text-gray-600 font-medium mb-6">Alhamdulillah, pendaftaran Anda di <strong>Matla Islamic Academy</strong> telah diverifikasi dan dinyatakan <strong>DITERIMA</strong>.</p>

            <div class="text-left bg-gray-50 border border-gray-200 rounded-2xl p-5 sm:p-6 mb-6 space-y-2.5 text-sm text-gray-800">
                <p>Assalamu'alaikum warahmatullahi wabarakatuh,</p>
                <p>Dengan ini kami sampaikan bahwa calon mahasiswa berikut dinyatakan diterima:</p>
                <div class="bg-white border border-gray-200 rounded-xl p-4 my-3 space-y-1.5 text-xs sm:text-sm">
                    <div class="flex flex-wrap justify-between gap-2">
                        <span class="text-gray-500 font-semibold">Nomor Registrasi</span>
                        <span class="font-mono font-black text-primary">{{ $registration->registration_code }}</span>
                    </div>
                    <div class="flex flex-wrap justify-between gap-2">
                        <span class="text-gray-500 font-semibold">Nama Lengkap</span>
                        <span class="font-bold text-gray-900">{{ $registration->full_name }}</span>
                    </div>
                    <div class="flex flex-wrap justify-between gap-2">
                        <span class="text-gray-500 font-semibold">Program Studi</span>
                        <span class="font-bold text-gray-900">{{ $registration->study_program }}</span>
                    </div>
                </div>
                <p class="text-gray-600 leading-relaxed">Informasi teknis perkuliahan dan jadwal kelas disampaikan melalui grup WhatsApp resmi program studi.</p>
                <p class="pt-2 text-gray-700">
                    Hormat kami,<br>
                    <strong>Admin PMB Matla</strong><br>
                    <span class="text-xs text-gray-500">Matla Islamic Academy</span>
                </p>
            </div>

            <a href="{{ $waGroup['url'] }}" target="_blank" rel="noopener noreferrer" class="w-full sm:w-auto inline-flex items-center justify-center min-h-[48px] px-7 py-3.5 bg-[#128C4A] hover:bg-[#0F763E] text-white font-bold rounded-xl shadow-sm transition-colors text-sm mb-2">
                Masuk {{ $waGroup['label'] }}
            </a>
            @endif

            <div class="mt-8 pt-8 border-t border-gray-100">
                <a href="{{ route('pmb.status') }}" class="text-sm font-bold text-gray-400 hover:text-primary transition-colors">← Kembali ke Form Pencarian</a>
            </div>
            
        </div>
        @endif

    </div>
</div>
@endsection
