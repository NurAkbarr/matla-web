@extends('layouts.app')

@section('title', $post->title . ' - Blog MATLA')

@section('content')
@php
    $shareUrl = route('blog.show', $post->slug);
    $waShareText = urlencode($post->title . "\n" . $shareUrl);
    $hasHtmlTags = preg_match('/<(p|h2|h3|h4|ul|ol|blockquote|div)\b/i', (string) $post->content) === 1;
@endphp

<article class="min-h-screen bg-white">
    {{-- ========== HERO HEADER (MATCHING PROGRAM STUDI BANNER) ========== --}}
    <header class="pt-28 pb-16 relative overflow-hidden" style="background-image: url('{{ asset('assets/bg-aksen.png') }}'); background-size: cover; background-position: center;">
        <div class="container mx-auto px-6 lg:px-16 relative z-10">
            <div class="max-w-3xl mx-auto">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs font-bold text-emerald-100/85 mb-5">
                    <a href="{{ url('/') }}" class="hover:text-[#FCA900] transition-colors">Beranda</a>
                    <span aria-hidden="true">/</span>
                    <a href="{{ route('blog.index') }}" class="hover:text-[#FCA900] transition-colors">Blog</a>
                    @if($post->category)
                        <span aria-hidden="true">/</span>
                        <a href="{{ route('blog.index', ['kategori' => $post->category->slug]) }}" class="text-[#FED066] hover:underline">
                            {{ $post->category->name }}
                        </a>
                    @endif
                </nav>

                <div class="flex flex-wrap items-center gap-2.5 mb-4">
                    @if($post->category)
                        <a href="{{ route('blog.index', ['kategori' => $post->category->slug]) }}" class="px-3 py-1 rounded-md bg-[#FCA900] text-[#14231B] text-[11px] font-black uppercase tracking-wider">
                            {{ $post->category->name }}
                        </a>
                    @endif
                    <span class="text-xs font-semibold text-emerald-100/90">
                        {{ ($post->published_at ?? $post->created_at)->translatedFormat('d F Y') }}
                    </span>
                    <span class="text-emerald-200/50" aria-hidden="true">&middot;</span>
                    <span class="text-xs font-semibold text-emerald-100/90">
                        {{ $post->reading_time }} menit baca
                    </span>
                </div>

                <h1 class="text-3xl sm:text-4xl md:text-5xl font-black text-white leading-tight tracking-tight mb-5">
                    {{ $post->title }}
                </h1>

                <div class="w-16 h-1.5 bg-emerald-400 mb-6"></div>

                @if($post->excerpt)
                    <p class="text-base sm:text-lg text-emerald-50/90 leading-relaxed font-medium">
                        {{ $post->excerpt }}
                    </p>
                @endif

                <div class="mt-7 pt-5 border-t border-white/15 flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-[#FCA900] text-[#14231B] font-black text-sm flex items-center justify-center shrink-0" aria-hidden="true">
                            {{ strtoupper(substr($post->author_name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="text-sm font-extrabold text-white">{{ $post->author_name }}</p>
                            <p class="text-xs text-emerald-100/80">Penulis · Matla Islamic Academy</p>
                        </div>
                    </div>

                    @if($post->external_link)
                        <a
                            href="{{ $post->external_link }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-lg bg-[#FCA900] hover:bg-[#E09600] text-[#14231B] font-black text-xs uppercase tracking-widest transition-colors"
                        >
                            Kunjungi Tautan Karya
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </header>

    {{-- ========== MAIN ARTICLE BODY ========== --}}
    <div class="container mx-auto px-6 lg:px-16 py-12 md:py-16">
        <div class="max-w-3xl mx-auto">
            @if($post->thumbnail_url)
                <figure class="mb-10">
                    <div class="rounded-2xl overflow-hidden border border-gray-200 bg-[#F4F8F6] aspect-[16/9]">
                        <img
                            src="{{ $post->thumbnail_url }}"
                            alt="{{ $post->title }}"
                            width="1200"
                            height="675"
                            fetchpriority="high"
                            class="w-full h-full object-cover"
                        >
                    </div>
                </figure>
            @endif

            <div class="blog-prose">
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

    {{-- ========== RELATED POSTS ========== --}}
    @if($relatedPosts->isNotEmpty())
        <section class="bg-gray-50 border-t border-gray-100 py-14 md:py-16">
            <div class="container mx-auto px-6 lg:px-16">
                <div class="flex items-center justify-between mb-8">
                    <h2 class="text-xl sm:text-2xl font-black text-[#14231B] tracking-tight uppercase">Tulisan Lainnya</h2>
                    <a href="{{ route('blog.index') }}" class="text-xs font-black uppercase tracking-wider text-[#006837] hover:underline">Lihat Semua</a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach($relatedPosts as $rel)
                        <article class="group bg-white border border-gray-200 rounded-xl overflow-hidden flex flex-col hover:border-[#006837] transition-colors">
                            <a href="{{ route('blog.show', $rel->slug) }}" class="block aspect-[16/10] bg-[#EEF7F2] overflow-hidden">
                                @if($rel->thumbnail_url)
                                    <img src="{{ $rel->thumbnail_url }}" alt="{{ $rel->title }}" width="480" height="300" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-[1.03]">
                                @else
                                    <div class="w-full h-full flex items-center justify-center">
                                        <img src="{{ asset('assets/logo-bulat.png') }}" alt="Logo MATLA" width="40" height="40" class="w-10 h-10 object-contain opacity-80">
                                    </div>
                                @endif
                            </a>
                            <div class="p-6 flex-1 flex flex-col">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-[#006837]">
                                    {{ $rel->category->name ?? 'Artikel' }}
                                    <span class="text-[#52635B] font-semibold">&middot; {{ ($rel->published_at ?? $rel->created_at)->translatedFormat('d M Y') }}</span>
                                </p>
                                <h3 class="mt-2 text-base font-black text-[#14231B] leading-snug line-clamp-2 group-hover:text-[#006837] transition-colors">
                                    <a href="{{ route('blog.show', $rel->slug) }}">{{ $rel->title }}</a>
                                </h3>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</article>
@endsection
