@extends('layouts.backend')

@section('title', 'Manajemen Blog & Karya')
@section('breadcrumb', 'Manajemen Konten > Blog & Karya')

@section('content')
<div class="mb-6 md:mb-8 flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
    <div>
        <h1 class="text-2xl md:text-3xl font-extrabold text-[var(--text-heading)] tracking-tight">Blog & Karya Kampus</h1>
        <p class="mt-1 text-xs md:text-sm text-[var(--text-muted)]">
            Kelola artikel, karya dosen, karya mahasiswa, dan galeri yang tayang di halaman <a href="{{ route('blog.index') }}" target="_blank" rel="noopener noreferrer" class="text-[var(--primary-500)] font-semibold hover:underline">/blog</a>.
        </p>
    </div>
    <div class="flex flex-wrap items-center gap-2.5">
        <a href="{{ route('backend.admin.blog.categories.index') }}"
           class="inline-flex items-center justify-center gap-2 px-4 min-h-[44px] rounded-xl border border-[var(--border)] bg-[var(--surface)] hover:bg-[var(--bg-page)] text-[var(--text-heading)] font-bold text-xs md:text-sm transition-colors">
            <span>Kelola Kategori ({{ $categories->count() }})</span>
        </a>
        <a href="{{ route('backend.admin.blog.create') }}"
           class="inline-flex items-center justify-center gap-2 px-5 min-h-[44px] bg-[var(--primary-500)] hover:bg-[var(--primary-600)] text-white rounded-xl font-bold text-xs md:text-sm transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 6v12m6-6H6"></path>
            </svg>
            <span>Tulis Postingan</span>
        </a>
    </div>
</div>

@if(session('success'))
<div class="mb-6 p-3.5 md:p-4 bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800 text-emerald-900 dark:text-emerald-200 rounded-xl font-medium text-sm">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="mb-6 p-3.5 md:p-4 bg-red-50 dark:bg-red-950/50 border border-red-200 dark:border-red-800 text-red-800 dark:text-red-200 rounded-xl font-medium text-sm">
    {{ session('error') }}
</div>
@endif

<!-- Filter & Search Bar -->
<div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-3 pb-4 border-b border-[var(--border)]">
    <div class="flex items-center gap-2 overflow-x-auto pb-1 md:pb-0">
        <a href="{{ route('backend.admin.blog.index', array_filter(['category' => $categoryFilter, 'q' => $search])) }}"
           class="px-3.5 py-2 rounded-lg text-xs font-bold whitespace-nowrap transition-colors {{ $statusFilter === 'all' ? 'bg-[var(--text-heading)] text-[var(--surface)]' : 'bg-[var(--surface)] text-[var(--text-body)] border border-[var(--border)] hover:bg-[var(--bg-page)]' }}">
            Semua ({{ $counts['all'] }})
        </a>
        <a href="{{ route('backend.admin.blog.index', array_filter(['status' => 'published', 'category' => $categoryFilter, 'q' => $search])) }}"
           class="px-3.5 py-2 rounded-lg text-xs font-bold whitespace-nowrap transition-colors {{ $statusFilter === 'published' ? 'bg-[var(--primary-500)] text-white' : 'bg-[var(--surface)] text-[var(--text-body)] border border-[var(--border)] hover:bg-[var(--bg-page)]' }}">
            Terbit ({{ $counts['published'] }})
        </a>
        <a href="{{ route('backend.admin.blog.index', array_filter(['status' => 'draft', 'category' => $categoryFilter, 'q' => $search])) }}"
           class="px-3.5 py-2 rounded-lg text-xs font-bold whitespace-nowrap transition-colors {{ $statusFilter === 'draft' ? 'bg-amber-600 text-white' : 'bg-[var(--surface)] text-[var(--text-body)] border border-[var(--border)] hover:bg-[var(--bg-page)]' }}">
            Draft ({{ $counts['draft'] }})
        </a>
    </div>

    <form method="GET" action="{{ route('backend.admin.blog.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
        @if($statusFilter !== 'all')
            <input type="hidden" name="status" value="{{ $statusFilter }}">
        @endif
        <select
            name="category"
            aria-label="Filter kategori"
            onchange="this.form.submit()"
            class="px-3 py-2 bg-[var(--surface)] border border-[var(--border)] rounded-lg text-xs font-semibold text-[var(--text-heading)] cursor-pointer"
        >
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ (string) $categoryFilter === (string) $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }} ({{ $cat->posts_count }})
                </option>
            @endforeach
        </select>

        <div class="flex items-center gap-1.5">
            <input
                type="search"
                name="q"
                value="{{ $search }}"
                placeholder="Cari judul atau penulis..."
                aria-label="Cari postingan blog"
                class="w-full sm:w-52 px-3 py-2 bg-[var(--surface)] border border-[var(--border)] rounded-lg text-xs text-[var(--text-heading)] placeholder:text-[var(--text-muted)]"
            >
            <button type="submit" class="px-3.5 py-2 rounded-lg bg-[var(--primary-500)] hover:bg-[var(--primary-600)] text-white text-xs font-bold cursor-pointer">
                Cari
            </button>
        </div>
    </form>
</div>

<!-- Posts Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
    @forelse($posts as $post)
    <article class="bg-[var(--surface)] rounded-2xl border border-[var(--border)] overflow-hidden flex flex-col transition-colors hover:border-[var(--primary-300)]">
        <div class="relative aspect-[16/10] bg-[var(--bg-page)] overflow-hidden">
            @if($post->thumbnail_url)
                <img src="{{ $post->thumbnail_url }}" alt="{{ $post->title }}" width="640" height="400" loading="lazy" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full flex items-center justify-center text-xs font-semibold text-[var(--text-muted)]">
                    Tanpa Gambar Sampul
                </div>
            @endif

            <div class="absolute top-3 left-3 flex flex-wrap items-center gap-1.5">
                @if($post->is_featured)
                    <span class="px-2.5 py-1 rounded-md bg-[var(--secondary-500)] text-[#2B1D00] text-[11px] font-extrabold">
                        Sorotan
                    </span>
                @endif
                <span class="px-2.5 py-1 rounded-md text-[11px] font-bold {{ $post->is_published ? 'bg-[#006837] text-white' : 'bg-slate-700 text-white' }}">
                    {{ $post->is_published ? 'Terbit' : 'Draft' }}
                </span>
            </div>
        </div>

        <div class="p-5 flex-1 flex flex-col">
            <div class="flex items-center justify-between gap-2 text-xs font-semibold">
                <span class="text-[var(--primary-500)]">{{ $post->category->name ?? 'Umum' }}</span>
                <span class="text-[var(--text-muted)]">{{ ($post->published_at ?? $post->created_at)->format('d M Y') }}</span>
            </div>

            <h2 class="mt-2 text-base font-extrabold text-[var(--text-heading)] leading-snug line-clamp-2">
                {{ $post->title }}
            </h2>

            <p class="mt-2 text-xs text-[var(--text-body)] leading-relaxed line-clamp-2 flex-1">
                {{ $post->display_excerpt }}
            </p>

            <div class="mt-3 text-[11px] font-medium text-[var(--text-muted)]">
                Oleh <strong class="text-[var(--text-heading)]">{{ $post->author_name }}</strong>
                &middot; {{ $post->reading_time }} menit baca
                &middot; {{ number_format($post->views_count) }} tayangan
            </div>

            <div class="mt-4 pt-3.5 border-t border-[var(--border)] flex flex-wrap items-center gap-2">
                <a href="{{ route('backend.admin.blog.edit', $post) }}"
                   class="px-3 py-1.5 rounded-lg bg-[var(--bg-page)] hover:bg-[var(--primary-50)] border border-[var(--border)] text-xs font-bold text-[var(--text-heading)] transition-colors">
                    Edit
                </a>

                <form action="{{ route('backend.admin.blog.toggle-publish', $post) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-[var(--bg-page)] hover:bg-[var(--primary-50)] border border-[var(--border)] text-xs font-bold text-[var(--text-heading)] transition-colors cursor-pointer">
                        {{ $post->is_published ? 'Jadikan Draft' : 'Terbitkan' }}
                    </button>
                </form>

                <form action="{{ route('backend.admin.blog.toggle-featured', $post) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded-lg border text-xs font-bold transition-colors cursor-pointer {{ $post->is_featured ? 'bg-[var(--secondary-100)] border-[var(--secondary-300)] text-[#2B1D00]' : 'bg-[var(--bg-page)] border-[var(--border)] text-[var(--text-muted)] hover:text-[var(--text-heading)]' }}">
                        {{ $post->is_featured ? 'Lepas Sorotan' : 'Sorotan' }}
                    </button>
                </form>

                <form action="{{ route('backend.admin.blog.destroy', $post) }}" method="POST" class="inline ml-auto" onsubmit="return confirm('Hapus postingan ini secara permanen?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 dark:bg-red-950/50 dark:hover:bg-red-900/50 text-red-700 dark:text-red-300 text-xs font-bold transition-colors cursor-pointer">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    </article>
    @empty
    <div class="col-span-full bg-[var(--surface)] border border-[var(--border)] rounded-2xl p-10 text-center">
        <p class="text-base font-extrabold text-[var(--text-heading)]">Belum ada postingan yang cocok</p>
        <p class="mt-1 text-xs text-[var(--text-muted)] max-w-md mx-auto">
            Mulai publikasikan artikel, karya dosen, karya mahasiswa, atau galeri kegiatan kampus agar langsung tampil di menu Blog publik.
        </p>
        <div class="mt-5 flex items-center justify-center gap-3">
            @if($search !== '' || $categoryFilter !== '' || $statusFilter !== 'all')
                <a href="{{ route('backend.admin.blog.index') }}" class="px-4 py-2.5 rounded-xl border border-[var(--border)] text-xs font-bold text-[var(--text-heading)]">
                    Reset Filter
                </a>
            @endif
            <a href="{{ route('backend.admin.blog.create') }}" class="px-5 py-2.5 rounded-xl bg-[var(--primary-500)] hover:bg-[var(--primary-600)] text-white text-xs font-bold">
                Tulis Postingan Pertama
            </a>
        </div>
    </div>
    @endforelse
</div>

@if($posts->hasPages())
<div class="mt-8">
    {{ $posts->links() }}
</div>
@endif
@endsection

