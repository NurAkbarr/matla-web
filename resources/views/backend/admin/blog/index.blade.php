@extends('layouts.backend')

@section('title', 'Manajemen Blog & Karya')
@section('breadcrumb', 'Blog & Karya')

@section('content')
<div class="space-y-5">
    {{-- Page Header --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
        <div class="min-w-0">
            <h1 class="text-[22px] font-bold text-[#111915] tracking-[-0.02em] leading-tight">Blog &amp; Karya Kampus</h1>
            <p class="mt-1 text-[13px] text-[#5F7068]">
                Kelola artikel, karya dosen, karya mahasiswa, dan galeri di <a href="{{ route('blog.index') }}" target="_blank" rel="noopener noreferrer" class="text-[#0B4F30] font-semibold hover:underline">/blog</a>.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a href="{{ route('backend.admin.blog.categories.index') }}" class="admin-btn-secondary">
                Kelola Kategori ({{ $categories->count() }})
            </a>
            <a href="{{ route('backend.admin.blog.create') }}" class="admin-btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m6-6H6" />
                </svg>
                <span>Tulis Postingan</span>
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="admin-alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="admin-alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Filter & Search Bar --}}
    <div class="admin-panel px-5 py-3 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
        <div class="flex items-center gap-5 overflow-x-auto overflow-y-hidden">
            <a href="{{ route('backend.admin.blog.index', array_filter(['category' => $categoryFilter, 'q' => $search])) }}"
               class="py-1 text-[12.5px] font-medium whitespace-nowrap border-b-2 transition-colors {{ $statusFilter === 'all' ? 'border-[#0B4F30] text-[#0B4F30] font-semibold' : 'border-transparent text-[#43524B] hover:text-[#111915]' }}">
                Semua <span class="text-[11.5px] tabular-nums text-[#5F7068]">({{ $counts['all'] }})</span>
            </a>
            <a href="{{ route('backend.admin.blog.index', array_filter(['status' => 'published', 'category' => $categoryFilter, 'q' => $search])) }}"
               class="py-1 text-[12.5px] font-medium whitespace-nowrap border-b-2 transition-colors {{ $statusFilter === 'published' ? 'border-[#0B4F30] text-[#0B4F30] font-semibold' : 'border-transparent text-[#43524B] hover:text-[#111915]' }}">
                Terbit <span class="text-[11.5px] tabular-nums text-[#5F7068]">({{ $counts['published'] }})</span>
            </a>
            <a href="{{ route('backend.admin.blog.index', array_filter(['status' => 'draft', 'category' => $categoryFilter, 'q' => $search])) }}"
               class="py-1 text-[12.5px] font-medium whitespace-nowrap border-b-2 transition-colors {{ $statusFilter === 'draft' ? 'border-[#0B4F30] text-[#0B4F30] font-semibold' : 'border-transparent text-[#43524B] hover:text-[#111915]' }}">
                Draft <span class="text-[11.5px] tabular-nums text-[#5F7068]">({{ $counts['draft'] }})</span>
            </a>
        </div>

        <form method="GET" action="{{ route('backend.admin.blog.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
            @if($statusFilter !== 'all')
                <input type="hidden" name="status" value="{{ $statusFilter }}">
            @endif
            <select name="category" aria-label="Filter kategori" onchange="this.form.submit()" class="admin-select px-3 h-8 cursor-pointer">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ (string) $categoryFilter === (string) $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }} ({{ $cat->posts_count }})
                    </option>
                @endforeach
            </select>

            <div class="flex items-center gap-1.5">
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari judul atau penulis..." aria-label="Cari postingan blog" class="admin-input w-full sm:w-52 px-3 h-8">
                <button type="submit" class="admin-btn-primary h-8 px-3">Cari</button>
            </div>
        </form>
    </div>

    {{-- Posts Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
        @forelse($posts as $post)
        <article class="admin-panel overflow-hidden flex flex-col">
            <div class="relative aspect-[16/10] bg-[#F2F5F3] border-b border-[#EAEFED] overflow-hidden">
                @if($post->thumbnail_url)
                    <img src="{{ $post->thumbnail_url }}" alt="{{ $post->title }}" width="640" height="400" loading="lazy" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-[12px] font-medium text-[#5F7068]">
                        Tanpa Gambar Sampul
                    </div>
                @endif

                <div class="absolute top-2.5 left-2.5 flex flex-wrap items-center gap-1.5">
                    @if($post->is_featured)
                        <span class="ui-badge ui-badge-warning">Sorotan</span>
                    @endif
                    <span class="ui-badge {{ $post->is_published ? 'ui-badge-success' : 'ui-badge-neutral' }}">
                        {{ $post->is_published ? 'Terbit' : 'Draft' }}
                    </span>
                </div>
            </div>

            <div class="p-4 flex-1 flex flex-col">
                <div class="flex items-center justify-between gap-2 text-[12px] font-medium">
                    <span class="text-[#0B4F30] font-semibold">{{ $post->category->name ?? 'Umum' }}</span>
                    <span class="text-[#5F7068] tabular-nums">{{ ($post->published_at ?? $post->created_at)->format('d M Y') }}</span>
                </div>

                <h2 class="mt-1.5 text-[15px] font-semibold text-[#111915] leading-snug line-clamp-2">
                    {{ $post->title }}
                </h2>

                <p class="mt-1.5 text-[12.5px] text-[#5F7068] leading-relaxed line-clamp-2 flex-1">
                    {{ $post->display_excerpt }}
                </p>

                <div class="mt-3 text-[11.5px] text-[#5F7068] tabular-nums">
                    Oleh <strong class="text-[#111915] font-semibold">{{ $post->author_name }}</strong>
                    &middot; {{ $post->reading_time }} menit baca
                    &middot; {{ number_format($post->views_count) }} tayangan
                </div>

                <div class="mt-3.5 pt-3 border-t border-[#EAEFED] flex flex-wrap items-center gap-1.5">
                    <a href="{{ route('backend.admin.blog.edit', $post) }}" class="h-7 px-2.5 rounded-[5px] border border-[#DCE2DF] bg-[#FFFFFF] text-[12px] font-medium text-[#43524B] hover:bg-[#157347] hover:border-[#157347] hover:text-white inline-flex items-center transition-colors">
                        Edit
                    </a>

                    <form action="{{ route('backend.admin.blog.toggle-publish', $post) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="h-7 px-2.5 rounded-[5px] border border-[#DCE2DF] bg-[#FFFFFF] text-[12px] font-medium text-[#43524B] hover:bg-[#EDF7F1] hover:border-[#B7DEC6] hover:text-[#0B4F30] transition-colors cursor-pointer">
                            {{ $post->is_published ? 'Jadikan Draft' : 'Terbitkan' }}
                        </button>
                    </form>

                    <form action="{{ route('backend.admin.blog.toggle-featured', $post) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="h-7 px-2.5 rounded-[5px] border text-[12px] font-medium transition-colors cursor-pointer {{ $post->is_featured ? 'bg-[#FEF7E6] border-[#F2D694] text-[#854D0E]' : 'bg-[#FFFFFF] border-[#DCE2DF] text-[#5F7068] hover:text-[#111915]' }}">
                            {{ $post->is_featured ? 'Lepas Sorotan' : 'Sorotan' }}
                        </button>
                    </form>

                    <form action="{{ route('backend.admin.blog.destroy', $post) }}" method="POST" class="inline ml-auto" onsubmit="return confirm('Hapus postingan ini secara permanen?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="admin-icon-btn is-danger w-7 h-7" title="Hapus postingan">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        </button>
                    </form>
                </div>
            </div>
        </article>
        @empty
        <div class="col-span-full admin-panel p-10 text-center">
            <p class="text-[15px] font-semibold text-[#111915]">Belum ada postingan yang cocok</p>
            <p class="mt-1 text-[13px] text-[#5F7068] max-w-md mx-auto">
                Mulai publikasikan artikel, karya dosen, karya mahasiswa, atau galeri kegiatan kampus.
            </p>
            <div class="mt-4 flex items-center justify-center gap-2">
                @if($search !== '' || $categoryFilter !== '' || $statusFilter !== 'all')
                    <a href="{{ route('backend.admin.blog.index') }}" class="admin-btn-secondary">Reset Filter</a>
                @endif
                <a href="{{ route('backend.admin.blog.create') }}" class="admin-btn-primary">Tulis Postingan Pertama</a>
            </div>
        </div>
        @endforelse
    </div>

    @if($posts->hasPages())
    <div class="admin-panel px-5 py-3.5">
        {{ $posts->links() }}
    </div>
    @endif
</div>
@endsection
