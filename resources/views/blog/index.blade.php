@extends('layouts.app')

@section('title', ($activeCategory ? $activeCategory->name . ' - ' : '') . 'Blog & Karya - Matla Islamic Academy')
@section('meta_description', 'Artikel keislaman, karya dosen, karya mahasiswa, dan galeri kegiatan resmi Matla Islamic Academy.')

@section('content')
<style>
    .blog-card {
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        border-top: 4px solid transparent;
    }
    .blog-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(0, 43, 22, 0.06);
        border-top-color: #006837;
    }
    .blog-cat-tag {
        position: absolute;
        top: 0;
        left: 0;
        padding: 5px 13px;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        background: #FCA900;
        color: #14231B;
        border-bottom-right-radius: 8px;
        z-index: 20;
    }
</style>

<div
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
    {{-- ========== HERO SECTION (IDENTICAL TO PROGRAM STUDI) ========== --}}
    <div class="pt-32 pb-20 relative overflow-hidden" style="background-image: url('{{ asset('assets/bg-aksen.png') }}'); background-size: cover; background-position: center;">
        <div class="container mx-auto px-6 lg:px-16 relative z-10">
            <div class="max-w-4xl">
                <h1 class="text-4xl md:text-6xl font-black text-white mb-4 tracking-tight uppercase">
                    {{ $activeCategory ? $activeCategory->name : 'Blog & Karya' }}
                </h1>
                <div class="w-20 h-1.5 bg-emerald-500 mb-8"></div>
                <p class="text-lg md:text-xl text-emerald-50/90 max-w-2xl leading-relaxed font-medium">
                    {{ $activeCategory && $activeCategory->description
                        ? $activeCategory->description
                        : 'Kumpulan artikel keislaman, karya tulis dosen, proyek serta inovasi mahasiswa, dan dokumentasi galeri resmi Matla Islamic Academy.' }}
                </p>
            </div>
        </div>
    </div>

    {{-- ========== MAIN BLOG SECTION ========== --}}
    <section class="py-16 md:py-20 bg-white" id="blog-grid">
        <div class="container mx-auto px-6 lg:px-16">

            <!-- Header, Category Filters & Search (Matching Program Studi Bar) -->
            <div class="flex flex-col gap-6 mb-12 border-b border-gray-100 pb-8">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
                    <h2 class="text-2xl font-black text-[#14231B] tracking-tight uppercase">
                        {{ $activeCategory ? 'Kategori: ' . $activeCategory->name : 'Semua Publikasi' }}
                    </h2>

                    <!-- Search Form -->
                    <form method="GET" action="{{ route('blog.index') }}" role="search" class="flex items-stretch gap-2 w-full lg:w-auto lg:min-w-[360px]">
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
                                placeholder="Cari judul, topik, atau penulis..."
                                class="w-full min-h-[44px] pl-10 pr-4 py-2.5 rounded-lg bg-[#F4F8F6] border border-[#E3EBE7] text-sm font-medium text-[#14231B] placeholder:text-[#52635B] focus:bg-white focus:border-[#006837] transition-colors"
                            >
                            <svg class="w-4 h-4 text-[#52635B] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
                            </svg>
                        </div>
                        <button
                            type="submit"
                            class="min-h-[44px] px-5 rounded-lg bg-[#006837] hover:bg-[#005A2F] text-white font-black text-xs uppercase tracking-widest transition-colors cursor-pointer shrink-0"
                        >
                            Cari
                        </button>
                    </form>
                </div>

                <!-- Category Filter Buttons -->
                <nav aria-label="Filter Kategori Blog" class="flex flex-wrap items-center gap-2">
                    <a
                        href="{{ route('blog.index', array_filter(['q' => $search])) }}"
                        class="inline-flex items-center gap-2 px-5 py-2.5 min-h-[44px] rounded-lg text-xs font-black uppercase tracking-widest transition-all {{ !$activeCategory ? 'bg-[#006837] text-white shadow-sm' : 'bg-white text-[#52635B] border border-gray-200 hover:border-[#006837] hover:text-[#006837]' }}"
                    >
                        <span>Semua</span>
                        <span class="px-1.5 py-0.5 rounded text-[10px] {{ !$activeCategory ? 'bg-white/20 text-white' : 'bg-[#F4F8F6] text-[#52635B]' }}">
                            {{ $totalPublished }}
                        </span>
                    </a>

                    @foreach($categories as $category)
                        @php
                            $isCurrent = $activeCategory && $activeCategory->id === $category->id;
                        @endphp
                        <a
                            href="{{ route('blog.index', array_filter(['kategori' => $category->slug, 'q' => $search])) }}"
                            class="inline-flex items-center gap-2 px-5 py-2.5 min-h-[44px] rounded-lg text-xs font-black uppercase tracking-widest transition-all {{ $isCurrent ? 'bg-[#006837] text-white shadow-sm' : 'bg-white text-[#52635B] border border-gray-200 hover:border-[#006837] hover:text-[#006837]' }}"
                        >
                            <span>{{ $category->name }}</span>
                            <span class="px-1.5 py-0.5 rounded text-[10px] {{ $isCurrent ? 'bg-white/20 text-white' : 'bg-[#F4F8F6] text-[#52635B]' }}">
                                {{ $category->published_posts_count }}
                            </span>
                        </a>
                    @endforeach
                </nav>
            </div>

            @if($search !== '')
                <div class="mb-10 flex flex-wrap items-center justify-between gap-3 bg-[#F4F8F6] border border-[#E3EBE7] rounded-xl px-5 py-3.5">
                    <p class="text-sm text-[#3C4A43]">
                        Hasil pencarian untuk <strong class="text-[#14231B]">"{{ $search }}"</strong>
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

            {{-- Asymmetric Featured Editorial Post (Desktop 7/5 Split) --}}
            @if($featuredPost)
                <article class="blog-card mb-14 relative bg-white rounded-xl border border-gray-200 overflow-hidden grid grid-cols-1 lg:grid-cols-12">
                    <div class="blog-cat-tag">
                        {{ $featuredPost->is_featured ? 'Sorotan · ' : '' }}{{ $featuredPost->category->name ?? 'Artikel' }}
                    </div>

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
                            <div class="w-full h-full flex flex-col items-center justify-center p-8 text-center" style="background-image: url('{{ asset('assets/bg-aksen.png') }}'); background-size: cover; background-position: center;">
                                <img src="{{ asset('assets/logo-bulat.png') }}" alt="Logo MATLA" width="64" height="64" class="w-16 h-16 object-contain mb-3">
                                <span class="text-xs font-black uppercase tracking-widest text-[#FED066]">{{ $featuredPost->category->name ?? 'MATLA' }}</span>
                            </div>
                        @endif
                    </a>

                    <div class="lg:col-span-5 p-7 sm:p-9 flex flex-col justify-between">
                        <div>
                            <div class="flex flex-wrap items-center gap-2 text-xs font-bold text-[#52635B] mb-3">
                                <span class="text-[#006837] uppercase tracking-wider">{{ $featuredPost->category->name ?? 'Artikel' }}</span>
                                <span aria-hidden="true">&middot;</span>
                                <span>{{ ($featuredPost->published_at ?? $featuredPost->created_at)->translatedFormat('d M Y') }}</span>
                            </div>

                            <h3 class="text-2xl sm:text-3xl font-black text-[#14231B] leading-tight tracking-tight">
                                <a href="{{ route('blog.show', $featuredPost->slug) }}" class="hover:text-[#006837] transition-colors">
                                    {{ $featuredPost->title }}
                                </a>
                            </h3>

                            <p class="mt-4 text-sm sm:text-base text-[#3C4A43] leading-relaxed line-clamp-4">
                                {{ $featuredPost->display_excerpt }}
                            </p>
                        </div>

                        <div class="mt-7 pt-5 border-t border-gray-100 flex items-center justify-between gap-4">
                            <div class="text-xs text-[#52635B]">
                                <p class="font-bold text-[#14231B]">{{ $featuredPost->author_name }}</p>
                                <p class="mt-0.5">{{ $featuredPost->reading_time }} menit baca</p>
                            </div>

                            <a
                                href="{{ route('blog.show', $featuredPost->slug) }}"
                                class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-lg bg-[#006837] hover:bg-[#005A2F] text-white font-black text-xs uppercase tracking-widest transition-colors shrink-0"
                            >
                                Baca Artikel
                            </a>
                        </div>
                    </div>
                </article>
            @endif

            @if($isGalleryMode)
                {{-- Adaptive Visual Gallery Layout for "Galeri" --}}
                @if($posts->isNotEmpty())
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach($posts as $item)
                            <article class="blog-card group relative bg-white rounded-xl border border-gray-200 overflow-hidden flex flex-col">
                                <div class="blog-cat-tag">Galeri</div>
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
                                <div class="p-6 flex-1 flex flex-col">
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#52635B]">
                                        {{ ($item->published_at ?? $item->created_at)->translatedFormat('d M Y') }} &middot; {{ $item->author_name }}
                                    </p>
                                    <h3 class="mt-2 text-lg font-black text-[#14231B] leading-snug line-clamp-2 group-hover:text-[#006837] transition-colors">
                                        <a href="{{ route('blog.show', $item->slug) }}">{{ $item->title }}</a>
                                    </h3>
                                    <p class="mt-2 text-sm text-[#3C4A43] leading-relaxed line-clamp-2 flex-1">
                                        {{ $item->display_excerpt }}
                                    </p>
                                    <div class="mt-4 pt-3 border-t border-gray-100">
                                        <a href="{{ route('blog.show', $item->slug) }}" class="text-xs font-black uppercase tracking-wider text-[#006837] hover:underline">
                                            Lihat Detail
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            @else
                {{-- Standard Cards Grid (Matching Program Studi 3-Col Cards) --}}
                @if($posts->isNotEmpty())
                    @if($featuredPost)
                        <div class="mb-7">
                            <h3 class="text-xl font-black text-[#14231B] tracking-tight uppercase">
                                {{ $activeCategory ? 'Tulisan Lain di ' . $activeCategory->name : 'Tulisan Terbaru Lainnya' }}
                            </h3>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach($posts as $post)
                            <article class="blog-card group relative bg-white rounded-xl border border-gray-200 overflow-hidden flex flex-col h-full">
                                <div class="blog-cat-tag">
                                    {{ $post->category->name ?? 'Artikel' }}
                                </div>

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
                                            <img src="{{ asset('assets/logo-bulat.png') }}" alt="Logo MATLA" width="44" height="44" class="w-11 h-11 object-contain mb-2">
                                            <span class="text-[10px] font-black uppercase tracking-widest text-[#004D28]">{{ $post->category->name ?? 'MATLA' }}</span>
                                        </div>
                                    @endif
                                </a>

                                <div class="p-6 flex-1 flex flex-col">
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#52635B]">
                                        {{ ($post->published_at ?? $post->created_at)->translatedFormat('d M Y') }} &middot; {{ $post->reading_time }} menit baca
                                    </p>

                                    <h3 class="mt-2 text-lg font-black text-[#14231B] leading-snug line-clamp-2 group-hover:text-[#006837] transition-colors">
                                        <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                                    </h3>

                                    <p class="mt-2.5 text-sm text-[#3C4A43] leading-relaxed line-clamp-3 flex-1">
                                        {{ $post->display_excerpt }}
                                    </p>

                                    <div class="mt-5 pt-4 border-t border-gray-100 flex items-center justify-between gap-3 text-xs">
                                        <span class="font-bold text-[#14231B] truncate">{{ $post->author_name }}</span>
                                        <a href="{{ route('blog.show', $post->slug) }}" class="font-black uppercase tracking-wider text-[#006837] hover:underline shrink-0">
                                            Baca
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            @endif

            {{-- Honest Empty State --}}
            @if(!$featuredPost && $posts->isEmpty())
                <div class="max-w-xl mx-auto text-center py-16 px-8 bg-[#F4F8F6] rounded-3xl border border-[#E3EBE7]">
                    <h2 class="text-2xl font-black text-[#14231B] mb-3 uppercase">
                        @if($search !== '')
                            Tulisan Tidak Ditemukan
                        @elseif($activeCategory)
                            Belum Ada Publikasi di {{ $activeCategory->name }}
                        @else
                            Publikasi Sedang Disiapkan
                        @endif
                    </h2>
                    <p class="text-sm text-[#3C4A43] font-medium leading-relaxed">
                        @if($search !== '')
                            Coba gunakan kata kunci lain atau lihat seluruh publikasi yang tersedia di Blog MATLA.
                        @else
                            Tim redaksi, dosen, dan mahasiswa MATLA akan segera menayangkan karya serta dokumentasi terbaru pada kategori ini.
                        @endif
                    </p>
                    @if($search !== '' || $activeCategory)
                        <div class="mt-6">
                            <a href="{{ route('blog.index') }}" class="inline-flex items-center justify-center min-h-[44px] px-6 py-2.5 rounded-xl bg-[#006837] hover:bg-[#005A2F] text-white font-black text-xs uppercase tracking-widest transition-colors">
                                Lihat Semua Kategori
                            </a>
                        </div>
                    @endif
                </div>
            @endif

            @if($posts->hasPages())
                <div class="mt-12">
                    {{ $posts->links() }}
                </div>
            @endif
        </div>
    </section>

    {{-- ========== CTA SECTION (CONSISTENT WITH PROGRAM STUDI) ========== --}}
    <section class="py-16 md:py-20 bg-gray-50">
        <div class="container mx-auto px-6 lg:px-16">
            <div class="rounded-3xl p-10 md:p-16 text-center relative overflow-hidden shadow-xl" style="background-image: url('{{ asset('assets/bg-aksen.png') }}'); background-size: cover; background-position: center;">
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-black text-white mb-5 uppercase tracking-tight relative z-10">
                    Ingin Kuliah Ilmu Syar'i & Skill Industri?
                </h2>
                <p class="text-emerald-50/85 mb-9 text-base md:text-lg max-w-2xl mx-auto font-medium leading-relaxed relative z-10">
                    Bergabunglah bersama keluarga besar Matla Islamic Academy dan kembangkan karya ilmiah serta kompetensi digital Anda.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-4 relative z-10">
                    @if(\App\Models\Setting::get_value('pmb_is_open', '1') == '1')
                        <a href="{{ route('pmb') }}" class="inline-flex items-center justify-center min-h-[48px] px-10 py-3.5 bg-[#FCA900] hover:bg-[#E09600] text-[#14231B] rounded-xl font-black text-xs uppercase tracking-widest transition-colors">
                            Info & Daftar PMB
                        </a>
                    @endif
                    <a href="{{ route('informasi.prodi') }}" class="inline-flex items-center justify-center min-h-[48px] px-10 py-3.5 bg-white/10 hover:bg-white/20 border border-white/30 text-white rounded-xl font-black text-xs uppercase tracking-widest transition-colors">
                        Lihat Program Studi
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Gallery Lightbox Modal (Accessible, Esc-closable) --}}
    <div
        x-show="lightboxOpen"
        x-cloak
        role="dialog"
        aria-modal="true"
        class="fixed inset-0 z-[120] flex items-center justify-center p-4"
    >
        <div class="absolute inset-0 bg-black/80" @click="closeLightbox()"></div>
        <div class="relative bg-white rounded-2xl max-w-3xl w-full overflow-hidden border border-gray-200 shadow-2xl" @click.stop>
            <div class="flex items-center justify-between px-5 py-3.5 border-b border-gray-100">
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
                <a :href="lightboxItem?.url" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-lg bg-[#006837] hover:bg-[#005A2F] text-white font-black text-xs uppercase tracking-widest shrink-0">
                    Buka Halaman
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
