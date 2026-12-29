@extends('layouts.backend')

@section('title', 'Informasi PMB')
@section('breadcrumb', 'PMB / Informasi PMB')

@section('content')
<div class="space-y-5">
    {{-- Page Header --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
        <div class="min-w-0">
            <h1 class="text-[22px] font-bold text-[#111915] tracking-[-0.02em] leading-tight">Informasi PMB</h1>
            <p class="mt-1 text-[13px] text-[#5F7068]">
                Kelola galeri biaya kuliah, persyaratan, jadwal, dan poster yang tampil di <a href="{{ route('pmb') }}#informasi-pmb" target="_blank" class="text-[#0B4F30] font-semibold hover:underline">/pmb</a>.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a href="{{ route('backend.admin.pmb.settings') }}"
               class="inline-flex items-center gap-2 h-9 px-3 rounded-[6px] border text-[12.5px] font-medium transition-colors {{ $pmbIsOpen ? 'bg-[#ECF7F0] border-[#B7DEC6] text-[#0F5132] hover:bg-[#DFF1E6]' : 'bg-[#FEF7E6] border-[#F2D694] text-[#854D0E]' }}">
                <span class="w-1.5 h-1.5 rounded-full {{ $pmbIsOpen ? 'bg-[#0B4F30]' : 'bg-[#854D0E]' }}" aria-hidden="true"></span>
                <span>{{ $pmbIsOpen ? 'PMB Dibuka' : 'PMB Ditutup (Tersembunyi)' }}</span>
            </a>

            <a href="{{ route('backend.admin.pmb.informasi.create') }}" class="admin-btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m6-6H6" />
                </svg>
                <span>Tambah Informasi</span>
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="admin-alert-success">{{ session('success') }}</div>
    @endif

    {{-- Filter Strip --}}
    <div class="admin-panel px-5 py-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="flex items-center gap-5 overflow-x-auto overflow-y-hidden">
            <a href="{{ route('backend.admin.pmb.informasi.index', array_filter(['tahun' => $tahunFilter])) }}"
               class="py-1 text-[12.5px] font-medium whitespace-nowrap border-b-2 transition-colors {{ $statusFilter === 'all' ? 'border-[#0B4F30] text-[#0B4F30] font-semibold' : 'border-transparent text-[#43524B] hover:text-[#111915]' }}">
                Semua <span class="text-[11.5px] tabular-nums text-[#5F7068]">({{ $counts['all'] }})</span>
            </a>
            <a href="{{ route('backend.admin.pmb.informasi.index', array_filter(['status' => 'active', 'tahun' => $tahunFilter])) }}"
               class="py-1 text-[12.5px] font-medium whitespace-nowrap border-b-2 transition-colors {{ $statusFilter === 'active' ? 'border-[#0B4F30] text-[#0B4F30] font-semibold' : 'border-transparent text-[#43524B] hover:text-[#111915]' }}">
                Aktif <span class="text-[11.5px] tabular-nums text-[#5F7068]">({{ $counts['active'] }})</span>
            </a>
            <a href="{{ route('backend.admin.pmb.informasi.index', array_filter(['status' => 'inactive', 'tahun' => $tahunFilter])) }}"
               class="py-1 text-[12.5px] font-medium whitespace-nowrap border-b-2 transition-colors {{ $statusFilter === 'inactive' ? 'border-[#0B4F30] text-[#0B4F30] font-semibold' : 'border-transparent text-[#43524B] hover:text-[#111915]' }}">
                Nonaktif <span class="text-[11.5px] tabular-nums text-[#5F7068]">({{ $counts['inactive'] }})</span>
            </a>
        </div>

        @if($tahunList->isNotEmpty())
        <form method="GET" action="{{ route('backend.admin.pmb.informasi.index') }}" class="flex items-center gap-2 shrink-0">
            @if($statusFilter !== 'all')
                <input type="hidden" name="status" value="{{ $statusFilter }}">
            @endif
            <label for="tahun-filter" class="text-[12px] font-medium text-[#5F7068] whitespace-nowrap">Tahun:</label>
            <select id="tahun-filter" name="tahun" onchange="this.form.submit()" class="admin-select px-2.5 h-8 cursor-pointer">
                <option value="">Semua Tahun</option>
                @foreach($tahunList as $tahun)
                    <option value="{{ $tahun }}" {{ $tahunFilter === $tahun ? 'selected' : '' }}>{{ $tahun }}</option>
                @endforeach
            </select>
        </form>
        @endif
    </div>

    {{-- Gallery Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
        @forelse($informasis as $item)
        <article class="admin-panel overflow-hidden flex flex-col {{ !$item->is_active ? 'opacity-80' : '' }}">
            <div class="relative aspect-[4/3] bg-[#F2F5F3] border-b border-[#EAEFED] overflow-hidden">
                <img src="{{ $item->image_url }}"
                     alt="{{ $item->title }}"
                     class="w-full h-full object-cover object-top {{ !$item->is_active ? 'grayscale-[40%]' : '' }}">

                <div class="absolute top-2.5 left-2.5">
                    <span class="px-2 py-0.5 rounded-[4px] bg-[#111915]/80 text-white text-[11px] font-semibold tabular-nums">#{{ $item->order }}</span>
                </div>
                <div class="absolute top-2.5 right-2.5">
                    <span class="ui-badge {{ $item->is_active ? 'ui-badge-success' : 'ui-badge-neutral' }}">
                        {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>
            </div>

            <div class="p-4 flex-1 flex flex-col">
                <div class="flex items-center gap-2 text-[12px] font-medium">
                    <span class="text-[#0B4F30] font-semibold">{{ $item->category }}</span>
                    @if($item->tahun_akademik)
                        <span class="text-[#C6D0CA]">&middot;</span>
                        <span class="text-[#5F7068] tabular-nums">TA {{ $item->tahun_akademik }}</span>
                    @endif
                </div>

                <h3 class="mt-1 text-[15px] font-semibold text-[#111915] leading-snug line-clamp-2">
                    {{ $item->title }}
                </h3>

                <p class="mt-1.5 text-[12.5px] text-[#5F7068] leading-relaxed line-clamp-2 flex-1">
                    {{ $item->description ?: 'Belum ada keterangan tambahan.' }}
                </p>

                <div class="mt-4 pt-3 border-t border-[#EAEFED] flex items-center justify-between gap-3">
                    <form action="{{ route('backend.admin.pmb.informasi.toggle-status', $item->id) }}" method="POST" class="flex items-center gap-2">
                        @csrf
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only peer" onchange="this.form.submit()" {{ $item->is_active ? 'checked' : '' }}>
                            <div class="w-8 h-4.5 bg-[#DCE2DF] rounded-full peer peer-checked:bg-[#0B4F30] after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-3.5 after:w-3.5 after:transition-all peer-checked:after:translate-x-3.5"></div>
                        </label>
                        <span class="text-[12px] font-medium text-[#43524B]">{{ $item->is_active ? 'Tampil' : 'Disembunyikan' }}</span>
                    </form>

                    <div class="flex items-center gap-1.5">
                        <a href="{{ route('backend.admin.pmb.informasi.edit', $item->id) }}" class="admin-icon-btn" title="Edit informasi">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                        </a>

                        <form action="{{ route('backend.admin.pmb.informasi.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus informasi PMB ini beserta gambarnya?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="admin-icon-btn is-danger" title="Hapus informasi">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </article>
        @empty
        <div class="col-span-full admin-panel py-12 px-6 text-center">
            <h3 class="text-[15px] font-semibold text-[#111915]">Belum ada Informasi PMB</h3>
            <p class="mt-1 text-[13px] text-[#5F7068] max-w-md mx-auto">Tambahkan poster biaya kuliah, jadwal pendaftaran, atau persyaratan agar tampil di halaman PMB.</p>
            <a href="{{ route('backend.admin.pmb.informasi.create') }}" class="admin-btn-primary mt-4">Tambah Informasi Pertama</a>
        </div>
        @endforelse
    </div>
</div>
@endsection
