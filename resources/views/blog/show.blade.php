@extends('layouts.app')

@section('title', $post->title . ' - Blog MATLA')
@section('meta_description', $post->display_excerpt)

@section('content')
@php
    $shareUrl = route('blog.show', $post->slug);
    $waShareText = urlencode($post->title . "\n" . $shareUrl);
    $hasHtmlTags = preg_match('/<(p|h2|h3|h4|ul|ol|blockquote|div)\b/i', (string) $post->content) === 1;
@endphp

<article class="min-h-screen bg-white">
    {{-- ========== CLEAN EDITORIAL ARTICLE HEADER (NO BACKGROUND BANNER) ========== --}}
    <header class="pt-28 md:pt-32 pb-8 bg-white">
        <div class="container mx-auto px-6 lg:px-16">
            <div class="max-w-3xl mx-auto">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs font-semibold text-[#52635B] mb-5">
                    <a href="{{ url('/') }}" class="hover:text-[#006837] transition-colors">Beranda</a>
                    <span aria-hidden="true">/</span>
                    <a href="{{ route('blog.index') }}" class="hover:text-[#006837] transition-colors">Blog</a>
                    @if($post->category)
                        <span aria-hidden="true">/</span>
                        <a href="{{ route('blog.index', ['kategori' => $post->category->slug]) }}" class="text-[#006837] font-bold hover:underline">
                            {{ $post->category->name }}
                        </a>
                    @endif
                </nav>

                @if($post->category)
                    <div class="mb-4">
                        <a
                            href="{{ route('blog.index', ['kategori' => $post->category->slug]) }}"
                            class="inline-flex items-center px-3 py-1 rounded-full bg-[#EEF7F2] text-[#006837] text-[11px] font-extrabold uppercase tracking-wider hover:bg-[#DCF0E4] transition-colors"
                        >
                            {{ $post->category->name }}
                        </a>
                    </div>
                @endif

                <h1 class="text-3xl sm:text-4xl md:text-[42px] font-black text-[#14231B] leading-[1.18] tracking-tight">
                    {{ $post->title }}
                </h1>

                <div class="mt-6 pt-5 border-t border-gray-200 flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-[#006837] text-white font-black text-sm flex items-center justify-center shrink-0" aria-hidden="true">
                            {{ strtoupper(substr($post->author_name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="text-sm font-extrabold text-[#14231B]">{{ $post->author_name }}</p>
                            <p class="text-xs text-[#52635B] font-medium">
                                {{ ($post->published_at ?? $post->created_at)->translatedFormat('d F Y') }}
                                <span class="mx-1.5" aria-hidden="true">&middot;</span>
                                {{ $post->reading_time }} menit baca
                            </p>
                        </div>
                    </div>

                    @if($post->external_link)
                        <a
                            href="{{ $post->external_link }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-lg bg-[#006837] hover:bg-[#005A2F] text-white font-black text-xs uppercase tracking-widest transition-colors"
                        >
                            Kunjungi Tautan Karya
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </header>

    {{-- ========== MAIN ARTICLE BODY ========== --}}
    <div class="container mx-auto px-6 lg:px-16 pb-16">
        <div class="max-w-3xl mx-auto">
            @if($post->thumbnail_url)
                <figure class="my-8 flex justify-center">
                    <div class="w-full max-w-md rounded-2xl overflow-hidden border border-gray-200 shadow-sm bg-[#10192B]">
                        <img
                            src="{{ $post->thumbnail_url }}"
                            alt="{{ $post->title }}"
                            fetchpriority="high"
                            class="w-full h-auto block"
                        >
                    </div>
                </figure>
            @endif

            <div class="blog-prose mt-8">
                @if($hasHtmlTags)
                    {!! \App\Models\BlogPost::sanitizeContent($post->content) !!}
                @else
                    {!! nl2br(e($post->content)) !!}
                @endif
            </div>

            <!-- Share & Navigation Bar -->
            <div
                class="mt-14 pt-6 border-t border-gray-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4"
                x-data="{
                    copied: false,
                    copyLink() {
                        if (navigator.clipboard && navigator.clipboard.writeText) {
                            navigator.clipboard.writeText(@js($shareUrl));
                        }
                        this.copied = true;
                        setTimeout(() => { this.copied = false; }, 2200);
                    }
                }"
            >
                <a href="{{ route('blog.index', $post->category ? ['kategori' => $post->category->slug] : []) }}" class="inline-flex items-center gap-2 text-sm font-bold text-[#006837] hover:underline">
                    <span aria-hidden="true">&larr;</span>
                    <span>Kembali ke {{ $post->category ? $post->category->name : 'Blog' }}</span>
                </a>

                <div class="flex flex-wrap items-center gap-2.5">
                    <button
                        type="button"
                        @click="copyLink()"
                        class="min-h-[44px] px-4 py-2 rounded-lg border border-gray-200 bg-[#F4F8F6] hover:bg-[#EEF7F2] text-xs font-bold text-[#14231B] transition-colors cursor-pointer"
                        x-text="copied ? 'Tautan Tersalin!' : 'Salin Tautan'"
                    ></button>
                    <a
                        href="https://wa.me/?text={{ $waShareText }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 rounded-lg bg-[#006837] hover:bg-[#005A2F] text-white text-xs font-black uppercase tracking-wider transition-colors"
                    >
                        Bagikan ke WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- ========== RELATED POSTS SECTION ========== --}}
    <section class="bg-[#F7FAF8] border-t border-gray-200 py-14 md:py-16" aria-labelledby="related-posts-heading">
        <div class="container mx-auto px-6 lg:px-16">
            <div class="max-w-6xl mx-auto">
                <div class="flex items-center justify-between gap-4 mb-8">
                    <div>
                        <p class="text-[11px] font-black uppercase tracking-widest text-[#006837] mb-1">Baca Juga</p>
                        <h2 id="related-posts-heading" class="text-2xl font-black text-[#14231B] tracking-tight">Related Posts</h2>
                    </div>
                    <a href="{{ route('blog.index') }}" class="text-xs font-black uppercase tracking-wider text-[#006837] hover:underline shrink-0">
                        Lihat Semua
                    </a>
                </div>

                @if($relatedPosts->isNotEmpty())
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach($relatedPosts as $rel)
                            <article class="group bg-white border border-gray-200 rounded-2xl overflow-hidden flex flex-col hover:border-[#006837] hover:shadow-md transition-all">
                                <a href="{{ route('blog.show', $rel->slug) }}" class="block relative aspect-[4/5] w-full bg-[#10192B] overflow-hidden">
                                    <span class="absolute top-3.5 right-3.5 z-10 px-3 py-1 rounded-full bg-[#006837] text-white text-[10px] font-extrabold uppercase tracking-wider shadow-sm">
                                        {{ $rel->category->name ?? 'Artikel' }}
                                    </span>
                                    @if($rel->thumbnail_url)
                                        <img
                                            src="{{ $rel->thumbnail_url }}"
                                            alt="{{ $rel->title }}"
                                            width="540"
                                            height="675"
                                            loading="lazy"
                                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-[1.03]"
                                        >
                                    @else
                                        <div class="w-full h-full flex flex-col items-center justify-center p-6 bg-[#EEF7F2]">
                                            <img src="{{ asset('assets/logo-bulat.png') }}" alt="Logo MATLA" width="48" height="48" class="w-12 h-12 object-contain opacity-85">
                                        </div>
                                    @endif
                                </a>
                                <div class="p-6 flex-1 flex flex-col">
                                    <h3 class="text-lg font-extrabold text-[#14231B] leading-snug line-clamp-2 group-hover:text-[#006837] transition-colors">
                                        <a href="{{ route('blog.show', $rel->slug) }}">{{ $rel->title }}</a>
                                    </h3>
                                    <p class="mt-2.5 text-sm text-[#52635B] leading-relaxed line-clamp-2 flex-1">
                                        {{ $rel->display_excerpt }}
                                    </p>
                                    <div class="mt-4 pt-3.5 border-t border-gray-100 flex items-center justify-between text-xs text-[#52635B]">
                                        <span class="font-semibold">{{ ($rel->published_at ?? $rel->created_at)->translatedFormat('d M Y') }}</span>
                                        <a href="{{ route('blog.show', $rel->slug) }}" class="font-black uppercase tracking-wider text-[#006837] hover:underline">
                                            Baca
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="bg-white border border-gray-200 rounded-2xl p-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div>
                            <p class="text-base font-extrabold text-[#14231B]">Artikel terkait lainnya sedang disiapkan</p>
                            <p class="mt-1 text-sm text-[#52635B]">Tulisan terbaru yang ditayangkan akan tampil otomatis di bagian ini.</p>
                        </div>
                        <a href="{{ route('blog.index') }}" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-xl bg-[#006837] hover:bg-[#005A2F] text-white font-black text-xs uppercase tracking-widest transition-colors shrink-0">
                            Jelajahi Blog
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </section>
</article>
@endsection
