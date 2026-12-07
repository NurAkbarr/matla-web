@extends('layouts.app')

@section('title', ($activeCategory ? $activeCategory->name . ' · ' : '') . 'Blog & Karya - Matla Islamic University')

@section('content')
<div
    class="min-h-screen bg-[#F4F8F6]"
    x-data="{
        lightboxOpen: false,
        lightboxItem: null,
        openLightbox(item) {
            this.lightboxItem = item;
            this.lightboxOpen = true;
            document.body.classList.add('overflow-hidden');
        },
        closeLightbox() {
            this.lightboxOpen = false;
            document.body.classList.remove('overflow-hidden');
        }
    }"
    @keydown.escape.window="if (lightboxOpen) closeLightbox()"
>
    <!-- Editorial Masthead -->
    <section
        class="relative bg-[#003D20] text-white border-b-4 border-[#FCA900]"
        style="background-image: url('{{ asset('assets/doodle-bg.svg') }}'); background-repeat: repeat; background-size: 240px;"
    >
        <div class="bg-[#003D20]/88">
            <div class="container mx-auto px-4 sm:px-6 lg:px-12 py-12 md:py-16">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end">
                    <div class="lg:col-span-7">
                        <p class="text-xs font-bold uppercase tracking-widest text-[#FED066] mb-3">
                            Publikasi & Dokumentasi MATLA
                        </p>
                        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight leading-tight">
                            {{ $activeCategory ? $activeCategory->name : 'Blog & Karya Kampus' }}
                        </h1>
                        <p class="mt-3 text-sm sm:text-base text-[#E6F4EC] leading-relaxed max-w-2xl">
                            {{ $activeCategory && $activeCategory->description
                                ? $activeCategory->description
                                : 'Kumpulan artikel keislaman, karya tulis dosen, proyek serta karya mahasiswa, dan galeri kegiatan resmi Matla Islamic University.' }}
                        </p>
                    </div>

                    <!-- Search Form -->
                    <div class="lg:col-span-5">
                        <form method="GET" action="{{ route('blog.index') }}" role="search" class="flex items-stretch gap-2">
                            @if($activeCategory)
                                <input type="hidden" name="kategori" value="{{ $activeCategory->slug }}">
                            @endif
                            <label for="blog-search-input" class="sr-only">Cari artikel, karya, atau penulis</label>
                            <div class="relative flex-1">
                                <input
                                    id="blog-search-input"
                                    type="search"
                                    name="q"
                                    value="{{ $search }}"
                                    placeholder="Cari artikel, karya, atau nama penulis..."
                                    class="w-full min-h-[48px] pl-11 pr-4 py-3 rounded-xl bg-white text-[#14231B] placeholder:text-[#52635B] text-sm font-medium border border-transparent focus:border-[#FCA900] transition-colors"
                                >
                                <svg class="w-4 h-4 text-[#52635B] absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
                                </svg>
                            </div>
                            <button
                                type="submit"
                                class="min-h-[48px] px-5 rounded-xl bg-[#FCA900] hover:bg-[#E09600] text-[#2B1D00] font-extrabold text-sm transition-colors cursor-pointer shrink-0"
                            >
                                Cari
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Category Filter Bar -->
    <nav aria-label="Kategori Blog" class="bg-white border-b border-[#E3EBE7]">
        <div class="container mx-auto px-4 sm:px-6 lg:px-12">
            <div class="flex items-center gap-1 sm:gap-2 overflow-x-auto scrollbar-hide -mx-1 px-1">
                <a
                    href="{{ route('blog.index', array_filter(['q' => $search])) }}"
                    class="relative inline-flex items-center gap-2 px-4 py-4 min-h-[52px] text-sm font-bold whitespace-nowrap transition-colors {{ !$activeCategory ? 'text-[#006837]' : 'text-[#52635B] hover:text-[#14231B]' }}"
                >
                    <span>Semua</span>
                    <span class="text-xs px-2 py-0.5 rounded-md {{ !$activeCategory ? 'bg-[#EEF7F2] text-[#004D28]' : 'bg-[#F4F8F6] text-[#52635B]' }}">
                        {{ $totalPublished }}
                    </span>
                    @if(!$activeCategory)
                        <span class="absolute left-3 right-3 bottom-0 h-[3px] bg-[#006837] rounded-t-full" aria-hidden="true"></span>
                    @endif
                </a>

                @foreach($categories as $category)
                    @php
                        $isCurrent = $activeCategory && $activeCategory->id === $category->id;
                    @endphp
                    <a
                        href="{{ route('blog.index', array_filter(['kategori' => $category->slug, 'q' => $search])) }}"
                        class="relative inline-flex items-center gap-2 px-4 py-4 min-h-[52px] text-sm font-bold whitespace-nowrap transition-colors {{ $isCurrent ? 'text-[#006837]' : 'text-[#52635B] hover:text-[#14231B]' }}"
                    >
                        <span>{{ $category->name }}</span>
                        <span class="text-xs px-2 py-0.5 rounded-md {{ $isCurrent ? 'bg-[#EEF7F2] text-[#004D28]' : 'bg-[#F4F8F6] text-[#52635B]' }}">
                            {{ $category->published_posts_count }}
                        </span>
                        @if($isCurrent)
                            <span class="absolute left-3 right-3 bottom-0 h-[3px] bg-[#006837] rounded-t-full" aria-hidden="true"></span>
                        @endif
                    </a>
                @endforeach
            </div>
        </div>
    </nav>

    <!-- Main Editorial Container -->
    <div class="container mx-auto px-4 sm:px-6 lg:px-12 py-10 md:py-14">

        @if($search !== '')
            <div class="mb-8 flex flex-wrap items-center justify-between gap-3 bg-white border border-[#E3EBE7] rounded-xl px-5 py-3.5">
                <p class="text-sm text-[#3C4A43]">
                    Menampilkan hasil pencarian untuk <strong class="text-[#14231B]">"{{ $search }}"</strong>
                    @if($activeCategory)
                        di kategori <strong class="text-[#006837]">{{ $activeCategory->name }}</strong>
                    @endif
                    ({{ $posts->total() }} tulisan).
                </p>
                <a href="{{ route('blog.index', $activeCategory ? ['kategori' => $activeCategory->slug] : []) }}" class="text-xs font-bold text-[#006837] hover:underline">
                    Hapus Pencarian
                </a>
            </div>
        @endif

        <!-- Asymmetric Featured Editorial Post (Desktop 7/5 Split) -->
        @if($featuredPost)
            <article class="mb-12 bg-white border border-[#E3EBE7] rounded-2xl overflow-hidden grid grid-cols-1 lg:grid-cols-12 transition-colors hover:border-[#A3CDB6]">
                <a href="{{ route('blog.show', $featuredPost->slug) }}" class="lg:col-span-7 block relative aspect-[16/10] lg:aspect-auto lg:min-h-[380px] bg-[#EEF7F2] overflow-hidden group">
                    @if($featuredPost->thumbnail_url)
                        <img
                            src="{{ $featuredPost->thumbnail_url }}"
                            alt="{{ $featuredPost->title }}"
                            width="800"
                            height="500"
                            fetchpriority="high"
                            class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.02]"
                        >
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center p-8 text-center bg-[#003D20] text-white" style="background-image: url('{{ asset('assets/doodle-bg.svg') }}'); background-repeat: repeat; background-size: 200px;">
                            <img src="{{ asset('assets/logo-bulat.png') }}" alt="Logo MATLA" width="64" height="64" class="w-16 h-16 object-contain mb-3">
                            <span class="text-xs font-bold uppercase tracking-widest text-[#FED066]">{{ $featuredPost->category->name ?? 'MATLA' }}</span>
                        </div>
                    @endif
                </a>

                <div class="lg:col-span-5 p-6 sm:p-8 lg:p-10 flex flex-col justify-between">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 text-xs font-bold mb-4">
                            @if($featuredPost->is_featured)
                                <span class="px-2.5 py-1 rounded-md bg-[#FCA900] text-[#2B1D00]">Sorotan Utama</span>
                            @endif
                            <a href="{{ route('blog.index', ['kategori' => $featuredPost->category->slug ?? 'artikel']) }}" class="px-2.5 py-1 rounded-md bg-[#EEF7F2] text-[#004D28] hover:bg-[#D3E8DC] transition-colors">
                                {{ $featuredPost->category->name ?? 'Artikel' }}
                            </a>
                            <span class="text-[#52635B] font-semibold">
                                {{ ($featuredPost->published_at ?? $featuredPost->created_at)->translatedFormat('d M Y') }}
                            </span>
                        </div>

                        <h2 class="text-2xl sm:text-3xl font-extrabold text-[#14231B] leading-snug tracking-tight">
                            <a href="{{ route('blog.show', $featuredPost->slug) }}" class="hover:text-[#006837] transition-colors">
                                {{ $featuredPost->title }}
                            </a>
                        </h2>

                        <p class="mt-4 text-sm sm:text-base text-[#3C4A43] leading-relaxed line-clamp-3">
                            {{ $featuredPost->display_excerpt }}
                        </p>
                    </div>

                    <div class="mt-7 pt-5 border-t border-[#E3EBE7] flex items-center justify-between gap-4">
                        <div class="text-xs text-[#52635B]">
                            <p class="font-bold text-[#14231B]">{{ $featuredPost->author_name }}</p>
                            <p class="mt-0.5">{{ $featuredPost->reading_time }} menit baca</p>
                        </div>

                        <a
                            href="{{ route('blog.show', $featuredPost->slug) }}"
                            class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-xl bg-[#006837] hover:bg-[#005A2F] text-white font-bold text-xs sm:text-sm transition-colors shrink-0"
                        >
                            Baca Selengkapnya
                        </a>
                    </div>
                </div>
            </article>
        @endif

        @if($isGalleryMode)
            <!-- Adaptive Visual Gallery Layout for "Galeri" Category -->
            @if($posts->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($posts as $item)
                        <article class="group bg-white border border-[#E3EBE7] rounded-2xl overflow-hidden flex flex-col transition-colors hover:border-[#006837]/50">
                            <button
                                type="button"
                                @click="openLightbox(@js([
                                    'title' => $item->title,
                                    'image' => $item->thumbnail_url,
                                    'excerpt' => $item->display_excerpt,
                                    'author' => $item->author_name,
                                    'date' => ($item->published_at ?? $item->created_at)->translatedFormat('d M Y'),
                                    'url' => route('blog.show', $item->slug),
                                ]))"
                                class="relative aspect-[4/3] w-full bg-[#EEF7F2] overflow-hidden text-left cursor-pointer"
                                aria-label="Perbesar foto {{ $item->title }}"
                            >
                                @if($item->thumbnail_url)
                                    <img
                                        src="{{ $item->thumbnail_url }}"
                                        alt="{{ $item->title }}"
                                        width="640"
                                        height="480"
                                        loading="lazy"
                                        class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.03]"
                                    >
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-xs font-bold text-[#52635B]">
                                        Dokumentasi MATLA
                                    </div>
                                @endif
                            </button>
                            <div class="p-5 flex-1 flex flex-col">
                                <p class="text-xs font-semibold text-[#52635B]">
                                    {{ ($item->published_at ?? $item->created_at)->translatedFormat('d M Y') }} &middot; {{ $item->author_name }}
                                </p>
                                <h2 class="mt-1.5 text-base font-extrabold text-[#14231B] leading-snug line-clamp-2">
                                    <a href="{{ route('blog.show', $item->slug) }}" class="hover:text-[#006837] transition-colors">
                                        {{ $item->title }}
                                    </a>
                                </h2>
                                <p class="mt-2 text-xs text-[#3C4A43] leading-relaxed line-clamp-2 flex-1">
                                    {{ $item->display_excerpt }}
                                </p>
                                <div class="mt-4 pt-3 border-t border-[#E3EBE7] flex items-center justify-between text-xs font-bold">
                                    <a href="{{ route('blog.show', $item->slug) }}" class="text-[#006837] hover:underline">
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        @else
            <!-- Standard Editorial Grid (Artikel, Karya Dosen, Karya Mahasiswa, Semua) -->
            @if($posts->isNotEmpty())
                @if($featuredPost)
                    <div class="mb-6 flex items-center justify-between">
                        <h2 class="text-xl font-extrabold text-[#14231B] tracking-tight">
                            {{ $activeCategory ? 'Tulisan Lain di ' . $activeCategory->name : 'Terbaru dari MATLA' }}
                        </h2>
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-7">
                    @foreach($posts as $post)
                        <article class="group bg-white border border-[#E3EBE7] rounded-2xl overflow-hidden flex flex-col transition-colors hover:border-[#006837]/50">
                            <a href="{{ route('blog.show', $post->slug) }}" class="block relative aspect-[16/10] w-full bg-[#EEF7F2] overflow-hidden">
                                @if($post->thumbnail_url)
                                    <img
                                        src="{{ $post->thumbnail_url }}"
                                        alt="{{ $post->title }}"
                                        width="640"
                                        height="400"
                                        loading="lazy"
                                        class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.03]"
                                    >
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center p-6 text-center bg-[#EEF7F2]">
                                        <img src="{{ asset('assets/logo-bulat.png') }}" alt="Logo MATLA" width="44" height="44" class="w-11 h-11 object-contain mb-2 opacity-90">
                                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#004D28]">{{ $post->category->name ?? 'Blog MATLA' }}</span>
                                    </div>
                                @endif
                            </a>

                            <div class="p-6 flex-1 flex flex-col">
                                <div class="flex items-center gap-2 text-xs font-bold">
                                    <a href="{{ route('blog.index', ['kategori' => $post->category->slug ?? 'artikel']) }}" class="text-[#006837] hover:underline">
                                        {{ $post->category->name ?? 'Artikel' }}
                                    </a>
                                    <span class="text-[#CBD5D0]" aria-hidden="true">&middot;</span>
                                    <span class="text-[#52635B] font-semibold">
                                        {{ ($post->published_at ?? $post->created_at)->translatedFormat('d M Y') }}
                                    </span>
                                </div>

                                <h3 class="mt-2.5 text-lg font-extrabold text-[#14231B] leading-snug line-clamp-2 group-hover:text-[#006837] transition-colors">
                                    <a href="{{ route('blog.show', $post->slug) }}">
                                        {{ $post->title }}
                                    </a>
                                </h3>

                                <p class="mt-2.5 text-sm text-[#3C4A43] leading-relaxed line-clamp-3 flex-1">
                                    {{ $post->display_excerpt }}
                                </p>

                                <div class="mt-5 pt-4 border-t border-[#E3EBE7] flex items-center justify-between gap-3 text-xs">
                                    <span class="font-bold text-[#14231B] truncate">{{ $post->author_name }}</span>
                                    <a href="{{ route('blog.show', $post->slug) }}" class="font-bold text-[#006837] hover:underline shrink-0">
                                        Baca
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        @endif

        <!-- Honest Empty State (When No Featured Post and No Grid Posts) -->
        @if(!$featuredPost && $posts->isEmpty())
            <div class="bg-white border border-[#E3EBE7] rounded-2xl p-10 sm:p-14 text-center max-w-xl mx-auto">
                <div class="w-14 h-14 rounded-2xl bg-[#EEF7F2] text-[#006837] flex items-center justify-center mx-auto mb-5">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                    </svg>
                </div>
                <h2 class="text-xl font-extrabold text-[#14231B]">
                    @if($search !== '')
                        Tidak ada tulisan yang cocok
                    @elseif($activeCategory)
                        Belum ada publikasi di {{ $activeCategory->name }}
                    @else
                        Publikasi Blog sedang disiapkan
                    @endif
                </h2>
                <p class="mt-2 text-sm text-[#3C4A43] leading-relaxed">
                    @if($search !== '')
                        Coba gunakan kata kunci lain atau lihat seluruh tulisan yang tersedia di Blog MATLA.
                    @else
                        Tim redaksi, dosen, dan mahasiswa MATLA akan segera menayangkan karya serta dokumentasi terbaru di halaman ini.
                    @endif
                </p>
                <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                    @if($search !== '' || $activeCategory)
                        <a href="{{ route('blog.index') }}" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-xl bg-[#006837] hover:bg-[#005A2F] text-white font-bold text-sm transition-colors">
                            Lihat Semua Kategori
                        </a>
                    @endif
                    <a href="{{ route('pmb') }}" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-xl border border-[#D3E8DC] bg-[#EEF7F2] hover:bg-[#D3E8DC] text-[#004D28] font-bold text-sm transition-colors">
                        Info PMB MATLA
                    </a>
                </div>
            </div>
        @endif

        @if($posts->hasPages())
            <div class="mt-10">
                {{ $posts->links() }}
            </div>
        @endif
    </div>

    <!-- Gallery Lightbox Modal (Accessible, Esc-closable) -->
    <div
        x-show="lightboxOpen"
        x-cloak
        role="dialog"
        aria-modal="true"
        class="fixed inset-0 z-[120] flex items-center justify-center p-4"
    >
        <div class="absolute inset-0 bg-black/80" @click="closeLightbox()"></div>
        <div class="relative bg-white rounded-2xl max-w-3xl w-full overflow-hidden border border-[#E3EBE7] shadow-2xl" @click.stop>
            <div class="flex items-center justify-between px-5 py-3.5 border-b border-[#E3EBE7]">
                <h3 class="text-sm sm:text-base font-extrabold text-[#14231B] truncate pr-4" x-text="lightboxItem?.title"></h3>
                <button
                    type="button"
                    @click="closeLightbox()"
                    aria-label="Tutup pratinjau galeri"
                    class="w-10 h-10 rounded-xl hover:bg-[#F4F8F6] text-[#14231B] flex items-center justify-center cursor-pointer shrink-0"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div class="bg-[#14231B] max-h-[62vh] flex items-center justify-center overflow-hidden">
                <template x-if="lightboxItem?.image">
                    <img :src="lightboxItem.image" :alt="lightboxItem.title" class="max-h-[62vh] w-auto object-contain">
                </template>
            </div>
            <div class="p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold text-[#52635B]" x-text="(lightboxItem?.date || '') + ' · ' + (lightboxItem?.author || '')"></p>
                    <p class="mt-1 text-sm text-[#3C4A43] leading-relaxed" x-text="lightboxItem?.excerpt"></p>
                </div>
                <a :href="lightboxItem?.url" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-xl bg-[#006837] hover:bg-[#005A2F] text-white font-bold text-xs sm:text-sm shrink-0">
                    Buka Halaman
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

