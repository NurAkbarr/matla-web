@extends('layouts.backend')

@section('title', 'Postingan Instagram')
@section('breadcrumb', 'Konten / Postingan Instagram')

@section('content')
<div class="space-y-5">
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="min-w-0">
            <h1 class="text-[22px] font-bold text-[#111915] tracking-[-0.02em] leading-tight">Postingan Instagram</h1>
            <p class="mt-1 text-[13px] text-[#5F7068]">Kelola feed Instagram yang tampil di halaman utama (maksimal 9 postingan aktif).</p>
        </div>
        <a href="{{ route('backend.admin.instagram-posts.create') }}" class="admin-btn-primary shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m6-6H6" /></svg>
            <span>Tambah Postingan</span>
        </a>
    </div>

    @if(session('success'))
        <div class="admin-alert-success">{{ session('success') }}</div>
    @endif

    @if($posts->where('is_active', true)->count() > 9)
    <div class="px-4 py-3 rounded-[6px] bg-[#FEF7E6] border border-[#F2D694] text-[#854D0E] text-[13px]">
        <strong>Perhatian:</strong> Jumlah postingan aktif melebihi batas maksimal (9 postingan). Postingan ke-10 dan seterusnya tidak akan ditampilkan di Halaman Utama.
    </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($posts as $post)
        <article class="admin-panel overflow-hidden flex flex-col">
            <div class="relative aspect-square bg-[#F2F5F3] border-b border-[#EAEFED] overflow-hidden flex items-center justify-center">
                @if($post->type == 'video')
                    <video src="{{ asset('instagram-posts/' . $post->image) }}" class="w-full h-full object-cover" muted preload="metadata"></video>
                    <span class="absolute bottom-2.5 left-2.5 px-2 py-0.5 rounded-[4px] bg-[#111915]/80 text-white text-[11px] font-semibold">Video</span>
                @else
                    <img src="{{ asset('instagram-posts/' . $post->image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                @endif

                <div class="absolute top-2.5 left-2.5">
                    <span class="px-2 py-0.5 rounded-[4px] bg-[#111915]/80 text-white text-[11px] font-semibold tabular-nums">#{{ $post->order }}</span>
                </div>

                <div class="absolute top-2.5 right-2.5">
                    <span class="ui-badge {{ $post->is_active ? 'ui-badge-success' : 'ui-badge-danger' }}">
                        {{ $post->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>
            </div>

            <div class="p-4 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <h3 class="text-[14px] font-semibold text-[#111915] truncate">{{ $post->title ?? 'Tanpa Judul' }}</h3>
                    @if($post->instagram_link)
                        <a href="{{ $post->instagram_link }}" target="_blank" rel="noopener noreferrer" class="text-[12px] text-[#0B4F30] hover:underline">Buka di Instagram</a>
                    @endif
                </div>

                <div class="flex items-center gap-1.5 shrink-0">
                    <a href="{{ route('backend.admin.instagram-posts.edit', $post->id) }}" class="admin-icon-btn" title="Edit">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                    </a>
                    <form action="{{ route('backend.admin.instagram-posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Hapus postingan Instagram ini?')" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="admin-icon-btn is-danger" title="Hapus">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        </button>
                    </form>
                </div>
            </div>
        </article>
        @empty
        <div class="col-span-full admin-panel py-12 px-6 text-center">
            <p class="text-[13px] text-[#5F7068]">Belum ada postingan Instagram yang ditambahkan.</p>
            <a href="{{ route('backend.admin.instagram-posts.create') }}" class="admin-btn-primary mt-3">Tambah Postingan Pertama</a>
        </div>
        @endforelse
    </div>
</div>
@endsection
