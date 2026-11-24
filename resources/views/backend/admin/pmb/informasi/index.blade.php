@extends('layouts.backend')

@section('title', 'Informasi PMB')
@section('breadcrumb', 'PMB > Informasi PMB')

@section('content')
<div class="mb-6 md:mb-8 flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
    <div>
        <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">Informasi PMB</h1>
        <p class="mt-1 text-xs md:text-sm text-slate-500">
            Kelola galeri informasi biaya kuliah, persyaratan, jadwal, dan brosur yang tampil di halaman <a href="{{ route('pmb') }}#informasi-pmb" target="_blank" class="text-primary font-semibold hover:underline">/pmb</a>.
        </p>
    </div>
    <div class="flex flex-wrap items-center gap-3">
        <a href="{{ route('backend.admin.pmb.settings') }}"
           class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl border text-xs font-semibold transition-colors {{ $pmbIsOpen ? 'bg-emerald-50 border-emerald-200 text-emerald-800 hover:bg-emerald-100' : 'bg-amber-50 border-amber-200 text-amber-800 hover:bg-amber-100' }}">
            <span class="w-2 h-2 rounded-full {{ $pmbIsOpen ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
            <span>{{ $pmbIsOpen ? 'PMB Sedang Dibuka' : 'PMB Sedang Ditutup (Galeri Tersembunyi)' }}</span>
        </a>

        <a href="{{ route('backend.admin.pmb.informasi.create') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-primary hover:bg-primary-dark text-white rounded-xl font-bold text-xs md:text-sm shadow-sm transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 6v12m6-6H6"></path>
            </svg>
            <span>Tambah Informasi</span>
        </a>
    </div>
</div>

@if(session('success'))
<div class="mb-6 p-3.5 md:p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl font-medium text-sm flex items-center justify-between gap-3">
    <span>{{ session('success') }}</span>
</div>
@endif

<!-- Filter Bar -->
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b border-slate-200">
    <div class="flex items-center gap-2 overflow-x-auto pb-1 sm:pb-0">
        <a href="{{ route('backend.admin.pmb.informasi.index', array_filter(['tahun' => $tahunFilter])) }}"
           class="px-3.5 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap transition-colors {{ $statusFilter === 'all' ? 'bg-slate-900 text-white' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
            Semua ({{ $counts['all'] }})
        </a>
        <a href="{{ route('backend.admin.pmb.informasi.index', array_filter(['status' => 'active', 'tahun' => $tahunFilter])) }}"
           class="px-3.5 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap transition-colors {{ $statusFilter === 'active' ? 'bg-emerald-700 text-white' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
            Aktif ({{ $counts['active'] }})
        </a>
        <a href="{{ route('backend.admin.pmb.informasi.index', array_filter(['status' => 'inactive', 'tahun' => $tahunFilter])) }}"
           class="px-3.5 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap transition-colors {{ $statusFilter === 'inactive' ? 'bg-slate-700 text-white' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
            Nonaktif ({{ $counts['inactive'] }})
        </a>
    </div>

    @if($tahunList->isNotEmpty())
    <form method="GET" action="{{ route('backend.admin.pmb.informasi.index') }}" class="flex items-center gap-2">
        @if($statusFilter !== 'all')
        <input type="hidden" name="status" value="{{ $statusFilter }}">
        @endif
        <label for="tahun-filter" class="text-xs font-semibold text-slate-500 whitespace-nowrap">Tahun:</label>
        <select id="tahun-filter" name="tahun" onchange="this.form.submit()"
                class="px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-semibold text-slate-700 focus:outline-none focus:border-primary">
            <option value="">Semua Tahun</option>
            @foreach($tahunList as $tahun)
            <option value="{{ $tahun }}" {{ $tahunFilter === $tahun ? 'selected' : '' }}>{{ $tahun }}</option>
            @endforeach
        </select>
    </form>
    @endif
</div>

<!-- Cards Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5 md:gap-6">
    @forelse($informasis as $item)
    <article class="bg-white rounded-2xl border {{ $item->is_active ? 'border-slate-200' : 'border-slate-200/80 opacity-80' }} overflow-hidden flex flex-col transition-all duration-200 hover:shadow-md hover:border-slate-300">
        <!-- Thumbnail -->
        <div class="relative aspect-[4/3] bg-slate-100 overflow-hidden">
            <img src="{{ $item->image_url }}"
                 alt="{{ $item->title }}"
                 class="w-full h-full object-cover object-top {{ !$item->is_active ? 'grayscale-[40%]' : '' }}">

            <div class="absolute top-3 left-3 flex items-center gap-1.5">
                <span class="px-2.5 py-1 rounded-md bg-slate-900/75 text-white text-[11px] font-semibold backdrop-blur-xs">
                    #{{ $item->order }}
                </span>
            </div>

            <div class="absolute top-3 right-3">
                <span class="px-2.5 py-1 rounded-md text-[11px] font-bold {{ $item->is_active ? 'bg-emerald-600 text-white' : 'bg-slate-600 text-white' }}">
                    {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                </span>
            </div>
        </div>

        <!-- Body -->
        <div class="p-5 flex-1 flex flex-col">
            <div class="flex items-center gap-2 text-xs font-semibold">
                <span class="text-primary">{{ $item->category }}</span>
                @if($item->tahun_akademik)
                <span class="text-slate-300">&middot;</span>
                <span class="text-slate-500">TA {{ $item->tahun_akademik }}</span>
                @endif
            </div>

            <h3 class="mt-1.5 text-base font-bold text-slate-900 leading-snug line-clamp-2">
                {{ $item->title }}
            </h3>

            <p class="mt-2 text-xs md:text-sm text-slate-600 leading-relaxed line-clamp-2 flex-1">
                {{ $item->description ?: 'Belum ada keterangan tambahan.' }}
            </p>

            <!-- Footer Actions -->
            <div class="mt-4 pt-3.5 border-t border-slate-100 flex items-center justify-between gap-3">
                <form action="{{ route('backend.admin.pmb.informasi.toggle-status', $item->id) }}" method="POST" class="flex items-center gap-2.5">
                    @csrf
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" class="sr-only peer" onchange="this.form.submit()" {{ $item->is_active ? 'checked' : '' }}>
                        <div class="w-9 h-5 bg-slate-200 rounded-full peer peer-checked:bg-emerald-600 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:after:translate-x-4"></div>
                    </label>
                    <span class="text-xs font-semibold text-slate-600">
                        {{ $item->is_active ? 'Tampil' : 'Disembunyikan' }}
                    </span>
                </form>

                <div class="flex items-center gap-1.5">
                    <a href="{{ route('backend.admin.pmb.informasi.edit', $item->id) }}"
                       title="Edit informasi"
                       class="p-2 rounded-lg bg-slate-100 text-slate-700 hover:bg-primary hover:text-white transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </a>

                    <form action="{{ route('backend.admin.pmb.informasi.destroy', $item->id) }}" method="POST"
                          onsubmit="return confirm('Hapus informasi PMB ini beserta gambarnya?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                title="Hapus informasi"
                                class="p-2 rounded-lg bg-red-50 text-red-600 hover:bg-red-600 hover:text-white transition-colors cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </article>
    @empty
    <div class="col-span-full py-16 px-6 text-center bg-white rounded-2xl border border-dashed border-slate-300">
        <div class="w-14 h-14 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-4 text-slate-400">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
        </div>
        <h3 class="text-base font-bold text-slate-900">Belum ada Informasi PMB</h3>
        <p class="mt-1 text-sm text-slate-500 max-w-md mx-auto">
            Tambahkan poster biaya kuliah, jadwal pendaftaran, persyaratan, atau brosur agar tampil di galeri halaman PMB.
        </p>
        <a href="{{ route('backend.admin.pmb.informasi.create') }}"
           class="mt-5 inline-flex items-center gap-2 px-5 py-2.5 bg-primary hover:bg-primary-dark text-white rounded-xl font-bold text-xs md:text-sm transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 6v12m6-6H6"></path>
            </svg>
            <span>Tambah Informasi Pertama</span>
        </a>
    </div>
    @endforelse
</div>
@endsection

