@extends('layouts.app')

@section('title', 'Quiz Pemahaman - Matla Islamic Academy')

@section('content')
{{-- Hero Header matching Program Studi & Blog --}}
<div class="pt-28 pb-16 relative overflow-hidden" style="background-image: url('{{ asset('assets/bg-aksen.png') }}'); background-size: cover; background-position: center;">
    <div class="container mx-auto px-6 lg:px-16 relative z-10">
        <div class="max-w-3xl">
            <h1 class="text-3xl sm:text-5xl font-black text-white mb-4 tracking-tight uppercase">
                Quiz Pemahaman
            </h1>
            <div class="w-20 h-1.5 bg-[#FCA900] mb-6"></div>
            <p class="text-base sm:text-lg text-emerald-50/90 max-w-2xl leading-relaxed font-medium">
                Uji pemahaman Anda di berbagai topik pilihan melalui soal singkat lengkap dengan penilaian predikat dan pembahasan dari Matla Islamic Academy.
            </p>
        </div>
    </div>
</div>

<section class="py-12 sm:py-16 bg-[#FAF8F3] min-h-[50vh]">
    <div class="container mx-auto px-5 sm:px-6 lg:px-16">

        @if($topics->isNotEmpty())
        <div class="mb-8 flex flex-wrap items-center gap-2 border-b border-[#E4DED1] pb-5">
            <a href="{{ route('quiz.index') }}"
               class="px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold transition-colors {{ $activeTopic === '' ? 'bg-[#006837] text-white' : 'bg-white border border-[#DCE2DF] text-[#43524B] hover:border-[#006837] hover:text-[#006837]' }}">
                Semua Topik
            </a>
            @foreach($topics as $topic)
                <a href="{{ route('quiz.index', ['topik' => $topic]) }}"
                   class="px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold transition-colors {{ mb_strtolower($activeTopic) === mb_strtolower($topic) ? 'bg-[#006837] text-white' : 'bg-white border border-[#DCE2DF] text-[#43524B] hover:border-[#006837] hover:text-[#006837]' }}">
                    {{ $topic }}
                </a>
            @endforeach
        </div>
        @endif

        @if($quizzes->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($quizzes as $quiz)
                <article class="bg-white rounded-xl border border-[#DCE2DF] hover:border-[#006837] transition-colors flex flex-col overflow-hidden">
                    <div class="p-6 flex-1 flex flex-col">
                        <div class="flex items-center justify-between gap-2 text-xs font-bold uppercase tracking-wider text-[#006837]">
                            <span>{{ $quiz->topic }}</span>
                            @if($quiz->is_featured_home)
                                <span class="px-2 py-0.5 rounded bg-[#FEF7E6] border border-[#F2D694] text-[#854D0E] text-[11px] font-semibold normal-case tracking-normal">Pilihan Utama</span>
                            @endif
                        </div>

                        <h2 class="mt-2.5 text-lg font-extrabold text-[#111915] leading-snug">
                            {{ $quiz->display_title }}
                        </h2>

                        <p class="mt-2 text-sm text-[#43524B] leading-relaxed line-clamp-3 flex-1">
                            {{ $quiz->promo_tagline }}
                        </p>

                        <div class="mt-5 pt-4 border-t border-[#EEF2F0] flex items-center justify-between gap-3 text-xs font-semibold text-[#5F7068] tabular-nums">
                            <span>{{ $quiz->questions_count }} Soal</span>
                            <span>Estimasi {{ $quiz->estimated_minutes }} Menit</span>
                        </div>
                    </div>

                    <div class="px-6 pb-6">
                        <a href="{{ route('quiz.show', $quiz->slug) }}"
                           class="w-full inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2.5 rounded-lg bg-[#006837] hover:bg-[#004d29] text-white text-sm font-bold transition-colors">
                            <span>Mulai Quiz</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </a>
                    </div>
                </article>
                @endforeach
            </div>
        @else
            <div class="max-w-xl mx-auto bg-white rounded-xl border border-[#DCE2DF] p-8 sm:p-10 text-center">
                <h2 class="text-xl font-extrabold text-[#111915]">Quiz Sedang Disiapkan</h2>
                <p class="mt-2 text-sm text-[#5F7068] leading-relaxed">
                    Saat ini belum ada quiz yang aktif dipublikasikan. Silakan kembali lagi nanti atau jelajahi program studi resmi Matla Islamic Academy.
                </p>
                <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                    <a href="{{ route('informasi.prodi') }}" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-lg bg-[#006837] hover:bg-[#004d29] text-white text-sm font-bold transition-colors">
                        Lihat Program Studi
                    </a>
                    <a href="{{ route('pmb') }}" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-lg bg-white border border-[#DCE2DF] hover:border-[#006837] text-[#111915] text-sm font-semibold transition-colors">
                        Info Pendaftaran PMB
                    </a>
                </div>
            </div>
        @endif

    </div>
</section>
@endsection
