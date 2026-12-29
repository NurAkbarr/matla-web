@extends('layouts.backend')

@section('title', 'Berita & Pengumuman')
@section('breadcrumb', 'Konten / Berita & Pengumuman')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="min-w-0">
            <h1 class="text-[22px] font-bold text-[#111915] tracking-[-0.02em] leading-tight">Berita &amp; Pengumuman</h1>
            <p class="mt-1 text-[13px] text-[#5F7068]">Kelola pengumuman dan informasi terbaru untuk ditampilkan di situs kampus.</p>
        </div>
        <a href="{{ route('backend.admin.announcements.create') }}" class="admin-btn-primary shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m6-6H6" /></svg>
            <span>Tambah Berita</span>
        </a>
    </div>

    @if(session('success'))
        <div class="admin-alert-success">{{ session('success') }}</div>
    @endif

    <div class="admin-panel overflow-hidden">
        <div class="overflow-x-auto">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>Judul Berita</th>
                        <th>Kategori</th>
                        <th>Tanggal Rilis</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($announcements as $announcement)
                    <tr>
                        <td>
                            <div class="font-semibold text-[#111915] text-[13px]">{{ $announcement->title }}</div>
                        </td>
                        <td>
                            <span class="ui-badge ui-badge-neutral uppercase">{{ $announcement->category }}</span>
                        </td>
                        <td class="text-[12.5px] text-[#5F7068] tabular-nums whitespace-nowrap">
                            {{ $announcement->published_at->format('d M Y') }}
                        </td>
                        <td class="whitespace-nowrap">
                            <span class="ui-badge {{ $announcement->is_active ? 'ui-badge-success' : 'ui-badge-neutral' }}">
                                {{ $announcement->is_active ? 'Aktif' : 'Draft' }}
                            </span>
                        </td>
                        <td class="text-right whitespace-nowrap">
                            <div class="inline-flex items-center justify-end gap-1.5">
                                <a href="{{ route('backend.admin.announcements.edit', $announcement) }}" class="admin-icon-btn" title="Edit">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                </a>
                                <form action="{{ route('backend.admin.announcements.destroy', $announcement) }}" method="POST" onsubmit="return confirm('Hapus berita ini?')" class="inline">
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
                        <td colspan="5" class="py-10 text-center text-[13px] text-[#5F7068]">Belum ada berita yang diterbitkan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($announcements->hasPages())
        <div class="px-5 py-3.5 bg-[#FAFBFB] border-t border-[#EAEFED]">
            {{ $announcements->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
