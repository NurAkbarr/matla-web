@extends('layouts.backend')

@section('title', 'Program Studi')
@section('breadcrumb', 'Akademik / Program Studi')

@section('content')
<div class="space-y-5">
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="min-w-0">
            <h1 class="text-[22px] font-bold text-[#111915] tracking-[-0.02em] leading-tight">Program Studi</h1>
            <p class="mt-1 text-[13px] text-[#5F7068]">Kelola daftar program pendidikan dan status akreditasi Matla Islamic Academy.</p>
        </div>
        <div class="shrink-0">
            <a href="{{ route('backend.admin.program-studi.create') }}" class="admin-btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                <span>Tambah Program Studi</span>
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="admin-alert-success">{{ session('success') }}</div>
    @endif

    <div class="admin-panel overflow-hidden">
        <div class="overflow-x-auto">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th class="w-12 text-center">No</th>
                        <th>Program Studi</th>
                        <th>Jenjang</th>
                        <th>Akreditasi</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($programStudis as $prodi)
                    @php
                        $akredClass = match (true) {
                            in_array($prodi->akreditasi, ['A', 'Unggul']) => 'ui-badge-success',
                            in_array($prodi->akreditasi, ['B', 'Baik Sekali']) => 'ui-badge-dsn',
                            default => 'ui-badge-warning',
                        };
                    @endphp
                    <tr>
                        <td class="text-center text-[12.5px] text-[#5F7068] tabular-nums">{{ $loop->iteration }}</td>
                        <td>
                            <div class="font-semibold text-[#111915] text-[13px]">{{ $prodi->nama }}</div>
                            @if($prodi->singkatan)
                                <div class="font-mono text-[11.5px] text-[#5F7068]">{{ $prodi->singkatan }}</div>
                            @endif
                        </td>
                        <td>
                            <span class="ui-badge ui-badge-adm">{{ $prodi->jenjang }}</span>
                        </td>
                        <td>
                            <span class="ui-badge {{ $akredClass }}">{{ $prodi->akreditasi }}</span>
                        </td>
                        <td>
                            <span class="ui-badge {{ $prodi->is_active ? 'ui-badge-success' : 'ui-badge-neutral' }}">
                                {{ $prodi->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-right whitespace-nowrap">
                            <div class="inline-flex items-center justify-end gap-1.5">
                                <a href="{{ route('backend.admin.program-studi.edit', $prodi) }}" class="admin-icon-btn" title="Edit">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>
                                <form action="{{ route('backend.admin.program-studi.destroy', $prodi) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus Program Studi ini?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="admin-icon-btn is-danger" title="Hapus">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-10 text-center text-[13px] text-[#5F7068]">
                            Belum ada program studi. <a href="{{ route('backend.admin.program-studi.create') }}" class="text-[#0B4F30] font-semibold hover:underline">Tambah sekarang</a>.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
