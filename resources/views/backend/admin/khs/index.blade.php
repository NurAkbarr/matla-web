@extends('layouts.backend')

@section('title', 'Upload KHS')
@section('breadcrumb', 'Akademik / Upload KHS')

@section('content')
<div class="space-y-5">
    <div class="min-w-0">
        <h1 class="text-[22px] font-bold text-[#111915] tracking-[-0.02em] leading-tight">Upload KHS Mahasiswa</h1>
        <p class="mt-1 text-[13px] text-[#5F7068]">Pilih Program Studi terlebih dahulu untuk mengelola KHS per angkatan dan semester.</p>
    </div>

    <div class="admin-panel overflow-hidden">
        <div class="px-5 py-3.5 border-b border-[#EAEFED]">
            <h2 class="text-[14px] font-semibold text-[#111915]">Pilih Program Studi</h2>
        </div>

        @if($programStudis->isNotEmpty())
        <div class="divide-y divide-[#EAEFED]">
            @foreach($programStudis as $prodi)
                <a href="{{ route('backend.admin.khs.prodi', $prodi->id) }}" class="flex items-center justify-between gap-4 px-5 py-4 hover:bg-[#EDF7F1] transition-colors group">
                    <div class="min-w-0">
                        <p class="text-[14px] font-semibold text-[#111915] group-hover:text-[#0B4F30] transition-colors">{{ $prodi->nama }}</p>
                        <p class="text-[12px] text-[#5F7068] mt-0.5">Jenjang {{ $prodi->jenjang }}</p>
                    </div>
                    <svg class="w-4 h-4 text-[#5F7068] group-hover:text-[#0B4F30] shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            @endforeach
        </div>
        @else
            <div class="py-10 text-center text-[13px] text-[#5F7068]">Belum ada data Program Studi.</div>
        @endif
    </div>
</div>
@endsection
