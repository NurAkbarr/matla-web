@extends('layouts.backend')

@section('title', 'Kelompok Kelas')
@section('breadcrumb', 'Akademik / Kelompok Kelas')

@section('content')
<div class="space-y-5">
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="min-w-0">
            <h1 class="text-[22px] font-bold text-[#111915] tracking-[-0.02em] leading-tight">Kelompok Kelas</h1>
            <p class="mt-1 text-[13px] text-[#5F7068]">Pembagian kelas otomatis berdasarkan Program Studi dan Angkatan mahasiswa.</p>
        </div>

        <form action="{{ route('backend.admin.kelompok-kelas.sync') }}" method="POST" class="shrink-0">
            @csrf
            <button type="submit" class="admin-btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 8H18.25" />
                </svg>
                <span>Sinkronkan Kelas</span>
            </button>
        </form>
    </div>

    @if(session('success'))
        <div class="admin-alert-success">{{ session('success') }}</div>
    @endif

    <div class="admin-panel overflow-hidden">
        {{-- Filter Tabs + Count --}}
        <div class="px-5 pt-3 border-b border-[#EAEFED] flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-5 overflow-x-auto overflow-y-hidden">
                <a href="{{ route('backend.admin.kelompok-kelas.index') }}"
                   class="pb-2.5 text-[12.5px] font-medium whitespace-nowrap border-b-2 transition-colors {{ !$prodiId ? 'border-[#0B4F30] text-[#0B4F30] font-semibold' : 'border-transparent text-[#43524B] hover:text-[#111915]' }}">
                    Semua Kelas
                </a>
                @foreach($prodis as $prodi)
                <a href="{{ route('backend.admin.kelompok-kelas.index', ['prodi' => $prodi->id]) }}"
                   class="pb-2.5 text-[12.5px] font-medium whitespace-nowrap border-b-2 transition-colors {{ $prodiId == $prodi->id ? 'border-[#0B4F30] text-[#0B4F30] font-semibold' : 'border-transparent text-[#43524B] hover:text-[#111915]' }}">
                    {{ $prodi->singkatan ?: $prodi->nama }}
                </a>
                @endforeach
            </div>
            <span class="pb-2.5 text-[12px] text-[#5F7068] tabular-nums">Total: {{ $groups->total() }} grup</span>
        </div>

        <div class="overflow-x-auto">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th class="w-12 text-center">No</th>
                        <th>Kelompok Kelas</th>
                        <th>Program Studi</th>
                        <th class="text-center">Angkatan</th>
                        <th class="text-center">Mahasiswa</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($groups as $index => $group)
                    <tr>
                        <td class="text-center text-[12.5px] text-[#5F7068] tabular-nums">{{ ($groups->currentPage() - 1) * $groups->perPage() + $index + 1 }}</td>
                        <td>
                            <div class="flex items-center gap-2.5">
                                <span class="px-2 h-7 rounded-[6px] bg-[#EEF6F1] border border-[#C3DFCE] text-[#115133] text-[11px] font-bold inline-flex items-center justify-center shrink-0">
                                    {{ $group->prodi ? $group->prodi->singkatan : 'K' }}
                                </span>
                                <div class="min-w-0">
                                    <div class="font-semibold text-[#111915] text-[13px]">{{ $group->name }}</div>
                                    <div class="font-mono text-[11px] text-[#5F7068]">CLG-{{ str_pad($group->id, 4, '0', STR_PAD_LEFT) }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="text-[13px] text-[#43524B] font-medium">{{ $group->prodi ? $group->prodi->nama : 'Tidak Diketahui' }}</div>
                            <div class="text-[11.5px] text-[#5F7068]">Jenjang {{ $group->prodi ? $group->prodi->jenjang : '-' }}</div>
                        </td>
                        <td class="text-center tabular-nums text-[12.5px] font-semibold text-[#111915]">{{ $group->angkatan }}</td>
                        <td class="text-center tabular-nums">
                            <span class="ui-badge ui-badge-success">{{ $group->students_count }} Mahasiswa</span>
                        </td>
                        <td class="text-right whitespace-nowrap">
                            <a href="{{ route('backend.admin.kelompok-kelas.show', $group) }}" class="h-7 px-3 rounded-[5px] border border-[#DCE2DF] bg-[#FFFFFF] text-[12px] font-medium text-[#43524B] hover:bg-[#157347] hover:border-[#157347] hover:text-white inline-flex items-center transition-colors">
                                Lihat Mahasiswa
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-10 text-center text-[13px] text-[#5F7068]">
                            Belum ada kelompok kelas. Klik <strong>Sinkronkan Kelas</strong> untuk memproses dari data mahasiswa.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($groups->hasPages())
        <div class="px-5 py-3.5 bg-[#FAFBFB] border-t border-[#EAEFED]">
            {{ $groups->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
