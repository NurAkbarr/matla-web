@extends('layouts.backend')

@section('title', 'Data Mata Kuliah')
@section('breadcrumb', 'Akademik / Mata Kuliah')

@section('content')
<div class="space-y-5">
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="min-w-0">
            <h1 class="text-[22px] font-bold text-[#111915] tracking-[-0.02em] leading-tight">Mata Kuliah</h1>
            <p class="mt-1 text-[13px] text-[#5F7068]">Kelola kurikulum, kode mata kuliah, dan distribusi semester tiap program studi.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a href="{{ route('backend.admin.mata-kuliah.export-excel', request()->query()) }}" class="admin-btn-secondary">
                <svg class="w-4 h-4 text-[#0B4F30]" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span>Export Excel</span>
            </a>

            <a href="{{ route('backend.admin.mata-kuliah.create') }}" class="admin-btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                <span>Tambah Mata Kuliah</span>
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="admin-alert-success" role="alert">{{ session('success') }}</div>
    @endif

    <div class="admin-panel overflow-hidden">
        {{-- Filter Bar --}}
        <div class="px-5 py-3.5 border-b border-[#EAEFED] bg-[#FAFBFB]">
            <form action="{{ route('backend.admin.mata-kuliah.index') }}" method="GET" class="flex flex-col sm:flex-row sm:items-center gap-2.5">
                <div class="relative flex-1 max-w-sm">
                    <svg class="w-3.5 h-3.5 text-[#5F7068] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z" /></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode atau nama mata kuliah..." aria-label="Cari mata kuliah" class="admin-input w-full pl-8 pr-3">
                </div>
                <select name="prodi" onchange="this.form.submit()" aria-label="Filter Program Studi" class="admin-select px-3 min-w-[200px] cursor-pointer">
                    <option value="">Semua Program Studi</option>
                    @foreach($programStudis as $prodi)
                        <option value="{{ $prodi->id }}" {{ request('prodi') == $prodi->id ? 'selected' : '' }}>{{ $prodi->nama }}</option>
                    @endforeach
                </select>
                @if(request('search') || request('prodi'))
                    <a href="{{ route('backend.admin.mata-kuliah.index') }}" class="admin-btn-secondary h-[34px]">Reset</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th class="w-12 text-center">No</th>
                        <th>Kode</th>
                        <th>Mata Kuliah</th>
                        <th>Semester</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mataKuliahs as $mk)
                    <tr>
                        <td class="text-center text-[12.5px] text-[#5F7068] tabular-nums">{{ $mataKuliahs->firstItem() ? $mataKuliahs->firstItem() + $loop->index : $loop->iteration }}</td>
                        <td class="whitespace-nowrap">
                            <span class="font-mono text-[12px] font-semibold text-[#0B4F30] bg-[#ECF7F0] border border-[#B7DEC6] px-2 py-0.5 rounded-[4px]">{{ $mk->kode }}</span>
                        </td>
                        <td>
                            <div class="font-semibold text-[#111915] text-[13px]">{{ $mk->nama }}</div>
                            <div class="text-[11.5px] text-[#5F7068]">{{ $mk->programStudi->nama }}</div>
                        </td>
                        <td class="text-[12.5px] text-[#43524B] tabular-nums whitespace-nowrap">Semester {{ $mk->semester }}</td>
                        <td class="text-right whitespace-nowrap">
                            <div class="inline-flex items-center justify-end gap-1.5">
                                <a href="{{ route('backend.admin.mata-kuliah.edit', $mk->id) }}" class="admin-icon-btn" title="Edit">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                </a>
                                <form action="{{ route('backend.admin.mata-kuliah.destroy', $mk->id) }}" method="POST" onsubmit="return confirm('Hapus Mata Kuliah ini?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="admin-icon-btn is-danger" title="Hapus">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-10 text-center text-[13px] text-[#5F7068]">Belum ada data mata kuliah.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($mataKuliahs->hasPages())
        <div class="px-5 py-3.5 bg-[#FAFBFB] border-t border-[#EAEFED]">
            {{ $mataKuliahs->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
