@extends('layouts.backend')

@section('title', 'Pengaturan PMB')
@section('breadcrumb', 'PMB / Pengaturan PMB')

@section('content')
<div class="max-w-4xl space-y-5">
    <div class="min-w-0">
        <h1 class="text-[22px] font-bold text-[#111915] tracking-[-0.02em] leading-tight">Pengaturan PMB</h1>
        <p class="mt-1 text-[13px] text-[#5F7068]">Atur status pendaftaran, jadwal gelombang, dan link grup WhatsApp resmi tiap prodi.</p>
    </div>

    @if(session('success'))
        <div class="admin-alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('backend.admin.pmb.settings.update') }}" method="POST" class="admin-panel divide-y divide-[#EAEFED] overflow-hidden">
        @csrf

        {{-- Status Pendaftaran --}}
        <div class="p-5">
            <h2 class="text-[14px] font-semibold text-[#111915]">Status Pendaftaran</h2>
            <p class="text-[12.5px] text-[#5F7068] mt-0.5">Tentukan apakah formulir pendaftaran PMB saat ini dibuka atau ditutup.</p>
            <div class="mt-3.5 flex flex-wrap items-center gap-6">
                <label class="inline-flex items-center gap-2.5 cursor-pointer">
                    <input type="radio" name="pmb_is_open" value="1" {{ $settings['pmb_is_open'] == '1' ? 'checked' : '' }} class="w-4 h-4 accent-[#0B4F30] cursor-pointer">
                    <span class="text-[13px] font-semibold text-[#111915]">Buka Pendaftaran</span>
                </label>
                <label class="inline-flex items-center gap-2.5 cursor-pointer">
                    <input type="radio" name="pmb_is_open" value="0" {{ $settings['pmb_is_open'] == '0' ? 'checked' : '' }} class="w-4 h-4 accent-[#B42318] cursor-pointer">
                    <span class="text-[13px] font-semibold text-[#43524B]">Tutup Pendaftaran</span>
                </label>
            </div>
        </div>

        {{-- Jadwal & Tautan --}}
        <div class="p-5 space-y-4">
            <h2 class="text-[14px] font-semibold text-[#111915]">Gelombang, Jadwal &amp; Tautan</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[12px] font-semibold text-[#43524B] mb-1">Gelombang &amp; Tahun Akademik</label>
                    <input type="text" name="pmb_gelombang" value="{{ old('pmb_gelombang', $settings['pmb_gelombang']) }}" required placeholder="Contoh: 2026/2027 - Gelombang 1" class="admin-input w-full px-3">
                    @error('pmb_gelombang') <span class="text-[11.5px] text-[#B42318] mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-[12px] font-semibold text-[#43524B] mb-1">Batas Waktu Countdown (Saat Buka)</label>
                    <input type="datetime-local" name="pmb_end_date" value="{{ old('pmb_end_date', date('Y-m-d\TH:i', strtotime($settings['pmb_end_date']))) }}" step="60" required class="admin-input w-full px-3 tabular-nums">
                    @error('pmb_end_date') <span class="text-[11.5px] text-[#B42318] mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-[12px] font-semibold text-[#43524B] mb-1">Tanggal Pembukaan (Coming Soon)</label>
                    <input type="datetime-local" name="pmb_start_date" value="{{ old('pmb_start_date', date('Y-m-d\TH:i', strtotime($settings['pmb_start_date']))) }}" step="60" required class="admin-input w-full px-3 tabular-nums">
                    <p class="text-[11.5px] text-[#5F7068] mt-1">Target hitung mundur saat pendaftaran sedang ditutup.</p>
                    @error('pmb_start_date') <span class="text-[11.5px] text-[#B42318] mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-1">
                <div>
                    <label class="block text-[12px] font-semibold text-[#43524B] mb-1">Link Formulir Pendaftaran</label>
                    <input type="url" name="pmb_registration_link" value="{{ old('pmb_registration_link', $settings['pmb_registration_link']) }}" required class="admin-input w-full px-3">
                    @error('pmb_registration_link') <span class="text-[11.5px] text-[#B42318] mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-[12px] font-semibold text-[#43524B] mb-1">Link Cek Status</label>
                    <input type="url" name="pmb_status_link" value="{{ old('pmb_status_link', $settings['pmb_status_link']) }}" required class="admin-input w-full px-3">
                    @error('pmb_status_link') <span class="text-[11.5px] text-[#B42318] mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        {{-- Grup WhatsApp Resmi per Prodi --}}
        <div class="p-5 space-y-4">
            <div>
                <h2 class="text-[14px] font-semibold text-[#111915]">Link Grup WhatsApp Resmi per Prodi</h2>
                <p class="text-[12.5px] text-[#5F7068] mt-0.5">Ditampilkan sebagai tombol masuk grup WhatsApp di halaman sukses pendaftaran sesuai prodi pilihan pendaftar.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="pmb_wa_group_pai" class="block text-[12px] font-semibold text-[#43524B] mb-1">Grup WA PAI - Semester 1 - Angkatan 5</label>
                    <input id="pmb_wa_group_pai" type="url" name="pmb_wa_group_pai" value="{{ old('pmb_wa_group_pai', $settings['pmb_wa_group_pai']) }}" placeholder="https://chat.whatsapp.com/..." class="admin-input w-full px-3">
                    @error('pmb_wa_group_pai') <span class="text-[11.5px] text-[#B42318] mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="pmb_wa_group_idad" class="block text-[12px] font-semibold text-[#43524B] mb-1">Grup WA Idad Lughowi - Semester 1 - Angkatan 5</label>
                    <input id="pmb_wa_group_idad" type="url" name="pmb_wa_group_idad" value="{{ old('pmb_wa_group_idad', $settings['pmb_wa_group_idad']) }}" placeholder="https://chat.whatsapp.com/..." class="admin-input w-full px-3">
                    @error('pmb_wa_group_idad') <span class="text-[11.5px] text-[#B42318] mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        {{-- Footer Save --}}
        <div class="px-5 py-3.5 bg-[#FAFBFB] flex items-center justify-end">
            <button type="submit" class="admin-btn-primary">Simpan Pengaturan</button>
        </div>
    </form>
</div>
@endsection
