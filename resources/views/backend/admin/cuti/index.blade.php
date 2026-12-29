@extends('layouts.backend')

@section('title', 'Pengajuan Cuti')
@section('breadcrumb', 'Akademik / Pengajuan Cuti')

@section('content')
<div class="space-y-5">
    {{-- Page Header --}}
    <div class="min-w-0">
        <h1 class="text-[22px] font-bold text-[#111915] tracking-[-0.02em] leading-tight">Pengajuan Cuti</h1>
        <p class="mt-1 text-[13px] text-[#5F7068]">Tinjau dan proses permohonan cuti akademik mahasiswa.</p>
    </div>

    @if(session('success'))
        <div class="admin-alert-success">{{ session('success') }}</div>
    @endif

    <div class="admin-panel overflow-hidden">
        <div class="overflow-x-auto">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Mahasiswa</th>
                        <th>Prodi / Smt</th>
                        <th>Semester Cuti</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cutiRequests as $cuti)
                    @php
                        $statusBadge = match ($cuti->status) {
                            'approved' => 'ui-badge-success',
                            'rejected' => 'ui-badge-danger',
                            default => 'ui-badge-warning',
                        };
                        $statusText = match ($cuti->status) {
                            'approved' => 'Disetujui',
                            'rejected' => 'Ditolak',
                            default => 'Menunggu',
                        };
                    @endphp
                    <tr>
                        <td class="text-[12.5px] text-[#5F7068] tabular-nums whitespace-nowrap">{{ $cuti->created_at->format('d M Y') }}</td>
                        <td>
                            <div class="font-semibold text-[#111915] text-[13px]">{{ $cuti->user->name ?? 'User Dihapus' }}</div>
                            <div class="font-mono text-[11.5px] text-[#5F7068]">{{ $cuti->user->nim ?? '-' }}</div>
                        </td>
                        <td>
                            <div class="text-[13px] text-[#43524B]">{{ $cuti->user->education['program_studi'] ?? '-' }}</div>
                            <div class="text-[11.5px] text-[#5F7068] tabular-nums">Semester {{ $cuti->user->semester ?? '-' }}</div>
                        </td>
                        <td class="text-[13px] font-semibold text-[#111915] tabular-nums whitespace-nowrap">Semester {{ $cuti->semester_diajukan }}</td>
                        <td class="whitespace-nowrap">
                            <span class="ui-badge {{ $statusBadge }}">{{ $statusText }}</span>
                        </td>
                        <td class="text-right whitespace-nowrap">
                            <div class="inline-flex items-center justify-end gap-1.5">
                                <a href="{{ route('backend.admin.cuti.show', $cuti->id) }}" class="h-7 px-3 rounded-[5px] border border-[#DCE2DF] bg-[#FFFFFF] text-[12px] font-medium text-[#43524B] hover:bg-[#157347] hover:border-[#157347] hover:text-white inline-flex items-center transition-colors">
                                    Detail
                                </a>
                                @if(Auth::user()->role === 'super_admin')
                                    <form action="{{ route('backend.admin.cuti.destroy', $cuti->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data cuti ini secara permanen?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="admin-icon-btn is-danger" title="Hapus Data">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-10 text-center text-[13px] text-[#5F7068]">Belum ada data pengajuan cuti.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($cutiRequests->hasPages())
        <div class="px-5 py-3.5 bg-[#FAFBFB] border-t border-[#EAEFED]">
            {{ $cutiRequests->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
