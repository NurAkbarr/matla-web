@extends('layouts.backend')

@section('title', 'Manajemen Brosur PMB')
@section('breadcrumb', 'PMB / Brosur PMB')

@section('content')
<div class="space-y-5">
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="min-w-0">
            <h1 class="text-[22px] font-bold text-[#111915] tracking-[-0.02em] leading-tight">Manajemen Brosur PMB</h1>
            <p class="mt-1 text-[13px] text-[#5F7068]">Kelola brosur dan pengaturan pop-up promosi halaman utama.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <div class="bg-[#FFFFFF] px-3.5 h-9 rounded-[6px] border border-[#DCE2DF] flex items-center gap-3">
                <span class="text-[12.5px] font-medium text-[#43524B]">Pop-up Beranda</span>
                <form action="{{ route('backend.admin.pmb.brosur.toggle-popup') }}" method="POST" class="flex items-center">
                    @csrf
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="show_brosur_popup" class="sr-only peer" onchange="this.form.submit()" {{ \App\Models\Setting::get_value('show_brosur_popup', '1') == '1' ? 'checked' : '' }}>
                        <div class="w-8 h-4.5 bg-[#DCE2DF] rounded-full peer peer-checked:bg-[#0B4F30] after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-3.5 after:w-3.5 after:transition-all peer-checked:after:translate-x-3.5"></div>
                    </label>
                </form>
            </div>

            <a href="{{ route('backend.admin.pmb.brosur.create') }}" class="admin-btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m6-6H6" />
                </svg>
                <span>Tambah Brosur</span>
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="admin-alert-success">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($brosurs as $brosur)
        <article class="admin-panel overflow-hidden flex flex-col">
            <div class="relative aspect-[3/4] bg-[#F2F5F3] border-b border-[#EAEFED] overflow-hidden">
                <img src="{{ asset('pmb-brosur/' . $brosur->image) }}" alt="{{ $brosur->title }}" class="w-full h-full object-cover">
                <div class="absolute top-2.5 left-2.5">
                    <span class="px-2 py-0.5 rounded-[4px] bg-[#111915]/80 text-white text-[11px] font-semibold tabular-nums">#{{ $brosur->order }}</span>
                </div>
                <div class="absolute top-2.5 right-2.5">
                    <span class="ui-badge {{ $brosur->is_active ? 'ui-badge-success' : 'ui-badge-danger' }}">
                        {{ $brosur->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>
            </div>

            <div class="p-4 flex-1 flex flex-col">
                <h3 class="text-[15px] font-semibold text-[#111915] leading-snug">{{ $brosur->title }}</h3>
                <p class="mt-1.5 text-[12.5px] text-[#5F7068] line-clamp-2 flex-1">{{ $brosur->description ?? 'Tidak ada deskripsi.' }}</p>

                <div class="mt-4 pt-3 border-t border-[#EAEFED] flex items-center justify-between gap-2">
                    <div class="flex items-center gap-1.5">
                        <a href="{{ route('backend.admin.pmb.brosur.edit', $brosur->id) }}" class="admin-icon-btn" title="Edit brosur">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                        </a>
                        <form action="{{ route('backend.admin.pmb.brosur.destroy', $brosur->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus brosur ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="admin-icon-btn is-danger" title="Hapus brosur">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            </button>
                        </form>
                    </div>

                    <a href="{{ asset('pmb-brosur/' . $brosur->image) }}" download class="text-[12px] font-semibold text-[#0B4F30] hover:underline inline-flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                        <span>Unduh</span>
                    </a>
                </div>
            </div>
        </article>
        @empty
        <div class="col-span-full admin-panel py-12 px-6 text-center">
            <p class="text-[13px] text-[#5F7068]">Belum ada brosur yang ditambahkan.</p>
            <a href="{{ route('backend.admin.pmb.brosur.create') }}" class="admin-btn-primary mt-3">Tambah Brosur Pertama</a>
        </div>
        @endforelse
    </div>
</div>
@endsection
