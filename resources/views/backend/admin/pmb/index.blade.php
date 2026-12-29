@extends('layouts.backend')

@section('title', 'Daftar Pendaftar PMB')
@section('breadcrumb', 'PMB / Daftar Pendaftar')

@section('content')
<div class="space-y-5">
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="min-w-0">
            <h1 class="text-[22px] font-bold text-[#111915] tracking-[-0.02em] leading-tight">Daftar Pendaftar PMB</h1>
            <p class="mt-1 text-[13px] text-[#5F7068]">Kelola dan verifikasi pendaftar calon mahasiswa baru.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a href="{{ route('backend.admin.pmb.registrations.export.excel', request()->all()) }}" class="admin-btn-secondary">
                <svg class="w-4 h-4 text-[#0B4F30]" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span>Export Excel</span>
            </a>
            <a href="{{ route('backend.admin.pmb.registrations.export.pdf', request()->all()) }}" class="admin-btn-secondary">
                <svg class="w-4 h-4 text-[#B42318]" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                </svg>
                <span>PDF Laporan</span>
            </a>
            @if(auth()->user()->role == 'super_admin')
                <a href="{{ route('backend.admin.pmb.registrations.trash') }}" class="admin-btn-secondary" title="Kotak Sampah">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    <span>Sampah</span>
                </a>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="admin-alert-success">{{ session('success') }}</div>
    @endif

    <div class="admin-panel overflow-hidden">
        {{-- Filter Bar --}}
        <div class="px-5 py-3.5 border-b border-[#EAEFED] bg-[#FAFBFB]">
            <form action="{{ route('backend.admin.pmb.registrations.index') }}" method="GET" class="flex flex-col sm:flex-row sm:items-center gap-2.5">
                <select name="prodi" aria-label="Filter Program Studi" class="admin-select px-3 min-w-[200px] cursor-pointer">
                    <option value="">Semua Program Studi</option>
                    @foreach($activePrograms as $p)
                        <option value="{{ $p->nama }}" {{ request('prodi') == $p->nama ? 'selected' : '' }}>{{ $p->nama }}</option>
                    @endforeach
                </select>
                <select name="status" aria-label="Filter Status" class="admin-select px-3 min-w-[160px] cursor-pointer">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>Terverifikasi</option>
                    <option value="accepted" {{ request('status') == 'accepted' ? 'selected' : '' }}>Diterima</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                </select>
                <button type="submit" class="admin-btn-primary h-[34px]">Terapkan Filter</button>
                @if(request('prodi') || request('status'))
                    <a href="{{ route('backend.admin.pmb.registrations.index') }}" class="admin-btn-secondary h-[34px]">Reset</a>
                @endif
            </form>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th class="w-12 text-center">No</th>
                        <th>No. Registrasi</th>
                        <th>Pendaftar</th>
                        <th>Program Studi</th>
                        <th>Tanggal Daftar</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($registrations as $index => $reg)
                    @php
                        $badgeClass = match ($reg->status) {
                            'accepted' => 'ui-badge-success',
                            'verified' => 'ui-badge-dsn',
                            'pending' => 'ui-badge-warning',
                            default => 'ui-badge-danger',
                        };
                        $statusText = match ($reg->status) {
                            'accepted' => 'Diterima',
                            'verified' => 'Terverifikasi',
                            'pending' => 'Menunggu',
                            default => 'Ditolak',
                        };
                    @endphp
                    <tr>
                        <td class="text-center text-[12.5px] text-[#5F7068] tabular-nums">{{ $registrations->firstItem() + $index }}</td>
                        <td class="whitespace-nowrap">
                            <span class="font-mono text-[12px] font-semibold text-[#0B4F30]">{{ $reg->registration_code }}</span>
                        </td>
                        <td>
                            <div class="font-semibold text-[#111915] text-[13px] capitalize">{{ $reg->full_name }}</div>
                            <div class="font-mono text-[11.5px] text-[#5F7068]">{{ $reg->whatsapp_number }}</div>
                        </td>
                        <td class="text-[13px] text-[#43524B] max-w-[220px] truncate" title="{{ $reg->study_program }}">
                            {{ $reg->study_program }}
                        </td>
                        <td class="text-[12.5px] text-[#5F7068] tabular-nums whitespace-nowrap">
                            {{ $reg->created_at->format('d/m/Y') }}
                        </td>
                        <td class="whitespace-nowrap">
                            <span class="ui-badge {{ $badgeClass }}">{{ $statusText }}</span>
                        </td>
                        <td class="text-right whitespace-nowrap">
                            <div class="inline-flex items-center justify-end gap-1.5">
                                <a href="{{ route('backend.admin.pmb.registrations.show', $reg) }}" class="h-7 px-3 rounded-[5px] border border-[#DCE2DF] bg-[#FFFFFF] text-[12px] font-medium text-[#43524B] hover:bg-[#157347] hover:border-[#157347] hover:text-white inline-flex items-center transition-colors">
                                    Detail
                                </a>

                                @if(auth()->user()->role == 'super_admin')
                                    <form action="{{ route('backend.admin.pmb.registrations.destroy', $reg) }}" method="POST" onsubmit="return confirm('Pindahkan data pendaftaran ini ke kotak sampah? Data masih bisa dipulihkan.');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="admin-icon-btn is-danger" title="Hapus Sementara">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-10 text-center text-[13px] text-[#5F7068]">
                            Belum ada data pendaftar yang sesuai filter.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($registrations->hasPages())
        <div class="px-5 py-3.5 border-t border-[#EAEFED] bg-[#FAFBFB]">
            {{ $registrations->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
