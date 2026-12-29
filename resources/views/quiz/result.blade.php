@extends('layouts.app')

@section('title', $quiz->display_title . ' - Matla Islamic Academy')

@section('content')
<section class="py-10 sm:py-14 bg-[#FAF8F3] min-h-screen">
    <div class="container mx-auto px-4 sm:px-6 max-w-4xl space-y-6">

        {{-- 1. Kartu Ringkasan Predikat & Nilai (Judul Quiz TANPA awalan kata "Hasil") --}}
        <div class="bg-white rounded-xl border border-[#DCE2DF] overflow-hidden">
            <div class="px-6 sm:px-8 pt-7 pb-6 border-b border-[#EEF2F0]">
                <div class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.12em] text-[#006837] mb-2">
                    <span class="w-4 h-0.5 bg-[#FCA900]" aria-hidden="true"></span>
                    <span>{{ $quiz->topic }}</span>
                </div>

                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#111915] leading-tight tracking-tight">
                    {{ $quiz->display_title }}
                </h1>

                @if($quiz->description)
                <p class="mt-2.5 text-sm sm:text-base text-[#43524B] leading-relaxed">
                    {{ $quiz->description }}
                </p>
                @endif
            </div>

            {{-- Medali Predikat HSI + Nilai X di bawahnya --}}
            <div class="p-6 sm:p-8 grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
                <div class="md:col-span-6 flex flex-col items-center text-center p-6 rounded-xl border {{ $predicateMeta['medal_bg'] }} {{ $predicateMeta['medal_border'] }}">
                    <div class="w-16 h-16 rounded-full bg-white border {{ $predicateMeta['medal_border'] }} ring-4 {{ $predicateMeta['medal_ring'] }} flex items-center justify-center mb-3.5" aria-hidden="true">
                        <svg class="w-8 h-8 {{ $predicateMeta['medal_text'] }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                        </svg>
                    </div>

                    <p class="text-2xl sm:text-[1.75rem] font-extrabold {{ $predicateMeta['medal_text'] }} leading-tight">
                        {{ $attempt->predicate }}
                    </p>
                    <p class="mt-1.5 text-lg font-bold text-[#111915] tabular-nums">
                        Nilai {{ $attempt->score }}
                    </p>
                    <p class="mt-2 text-xs sm:text-sm text-[#43524B] max-w-xs leading-relaxed">
                        {{ $predicateMeta['tagline'] }}
                    </p>
                </div>

                {{-- Metrik Pengerjaan & Tombol Aksi Cepat --}}
                <div class="md:col-span-6 space-y-4">
                    <div class="grid grid-cols-2 border border-[#DCE2DF] rounded-lg divide-x divide-[#EAEFED] bg-[#FAFBFB]">
                        <div class="p-4">
                            <span class="block text-[11px] font-semibold uppercase tracking-wider text-[#5F7068]">Jawaban Benar</span>
                            <span class="mt-1 block text-2xl font-extrabold text-[#111915] tabular-nums">
                                {{ $attempt->correct_count }} <span class="text-sm font-semibold text-[#5F7068]">/ {{ $attempt->total_questions }}</span>
                            </span>
                        </div>
                        <div class="p-4">
                            <span class="block text-[11px] font-semibold uppercase tracking-wider text-[#5F7068]">Durasi</span>
                            <span class="mt-1 block text-lg sm:text-xl font-extrabold text-[#111915] tabular-nums">
                                {{ $attempt->duration_formatted }}
                            </span>
                        </div>
                    </div>

                    {{-- CTA Bagikan & Ulangi --}}
                    <div class="flex flex-col sm:flex-row gap-2.5">
                        <a href="{{ $waShareUrl }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="flex-1 inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2.5 rounded-lg bg-[#006837] hover:bg-[#004d29] text-white text-sm font-bold transition-colors">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                            </svg>
                            <span>Bagikan ke WhatsApp</span>
                        </a>

                        <a href="{{ route('quiz.show', $quiz->slug) }}"
                           class="inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 rounded-lg bg-white border border-[#DCE2DF] hover:border-[#006837] text-sm font-semibold text-[#111915] hover:text-[#006837] transition-colors">
                            Ulangi Quiz
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- 2. CTA Promosi Kampus MATLA --}}
        <div class="bg-[#006837] rounded-xl p-6 sm:p-8 text-white">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                <div class="max-w-xl">
                    <p class="text-xs font-bold uppercase tracking-[0.12em] text-[#FCA900]">Matla Islamic Academy</p>
                    <h2 class="mt-1.5 text-xl sm:text-2xl font-extrabold text-white leading-snug">
                        Ingin Memperdalam Ilmu Syar'i &amp; Bahasa Arab Secara Terarah?
                    </h2>
                    <p class="mt-2 text-sm text-emerald-50/90 leading-relaxed">
                        Pelajari kurikulum lengkap program I'dad Lughowi dan S1 Pendidikan Agama Islam secara online bersama pengajar berpengalaman, atau konsultasikan hasil quiz Anda langsung dengan admin kami.
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row lg:flex-col gap-2.5 shrink-0 lg:min-w-[240px]">
                    <a href="{{ route('pmb') }}"
                       class="inline-flex items-center justify-center gap-2 min-h-[46px] px-5 py-2.5 rounded-lg bg-[#FCA900] hover:bg-amber-400 text-[#0B3B24] text-sm font-extrabold transition-colors">
                        <span>Info Pendaftaran (PMB)</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>

                    <a href="{{ $waAdminUrl }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center justify-center gap-2 min-h-[46px] px-5 py-2.5 rounded-lg bg-white hover:bg-emerald-50 text-[#0B4F30] text-sm font-bold transition-colors">
                        <span>Tanya Admin via WhatsApp</span>
                    </a>

                    <a href="{{ route('informasi.prodi') }}"
                       class="inline-flex items-center justify-center min-h-[42px] px-5 py-2 rounded-lg border border-white/30 hover:bg-white/10 text-white text-xs sm:text-sm font-semibold transition-colors">
                        Lihat Program Studi
                    </a>
                </div>
            </div>
        </div>

        {{-- 3. Pembahasan Soal Lengkap (Terbuka Penuh Tanpa Login) --}}
        <div class="bg-white rounded-xl border border-[#DCE2DF] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#EEF2F0] bg-[#FAFBFB] flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="text-base sm:text-lg font-extrabold text-[#111915]">Pembahasan Lengkap</h2>
                    <p class="text-xs text-[#5F7068] mt-0.5">Bandingkan jawaban Anda dengan kunci jawaban dan penjelasan setiap nomor.</p>
                </div>
                <span class="text-xs font-semibold text-[#006837] tabular-nums">
                    {{ $attempt->correct_count }} Benar &middot; {{ max(0, $attempt->total_questions - $attempt->correct_count) }} Perlu Dipelajari
                </span>
            </div>

            <div class="divide-y divide-[#EEF2F0]">
                @foreach($reviewItems as $item)
                <article class="p-5 sm:p-6">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                        <span class="text-xs font-bold uppercase tracking-wider text-[#5F7068] tabular-nums">
                            Soal #{{ $item['number'] }}
                        </span>
                        @if($item['is_correct'])
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded bg-[#ECF7F0] border border-[#B7DEC6] text-[#0F5132] text-xs font-bold">
                                Benar
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded bg-[#FEF2F2] border border-[#F5C2C2] text-[#B42318] text-xs font-bold">
                                Kurang Tepat
                            </span>
                        @endif
                    </div>

                    <p class="text-sm sm:text-base font-bold text-[#111915] leading-relaxed whitespace-pre-line">
                        {{ $item['question']->question_text }}
                    </p>

                    <div class="mt-4 space-y-2">
                        @foreach($item['options'] as $optKey => $optText)
                            @php
                                $isCorrectOption = $optKey === $item['correct'];
                                $isChosenOption = $optKey === $item['chosen'];

                                $rowClass = 'bg-[#FAFBFB] border-[#E5EAE7] text-[#43524B]';
                                $letterClass = 'bg-white border-[#C6D0CA] text-[#43524B]';

                                if ($isCorrectOption) {
                                    $rowClass = 'bg-[#ECF7F0] border-[#86C9A1] text-[#0B4F30] font-semibold';
                                    $letterClass = 'bg-[#006837] border-[#006837] text-white';
                                } elseif ($isChosenOption && !$isCorrectOption) {
                                    $rowClass = 'bg-[#FEF2F2] border-[#F5C2C2] text-[#B42318] font-semibold';
                                    $letterClass = 'bg-[#B42318] border-[#B42318] text-white';
                                }
                            @endphp
                            <div class="flex items-start justify-between gap-3 px-3.5 py-2.5 rounded-lg border text-sm {{ $rowClass }}">
                                <div class="flex items-start gap-2.5 min-w-0">
                                    <span class="w-6 h-6 rounded border text-xs font-bold inline-flex items-center justify-center shrink-0 mt-0.5 {{ $letterClass }}">
                                        {{ strtoupper($optKey) }}
                                    </span>
                                    <span class="leading-snug pt-0.5">{{ $optText }}</span>
                                </div>

                                <div class="shrink-0 text-[11px] font-bold uppercase tracking-wide pt-1">
                                    @if($isCorrectOption && $isChosenOption)
                                        Jawaban Anda
                                    @elseif($isCorrectOption)
                                        Kunci Benar
                                    @elseif($isChosenOption)
                                        Pilihan Anda
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4 p-4 rounded-lg bg-[#FAF8F3] border border-[#E8E2D5]">
                        <p class="text-xs font-bold uppercase tracking-wider text-[#006837] mb-1">Pembahasan</p>
                        <p class="text-sm text-[#2B3932] leading-relaxed whitespace-pre-line">
                            {{ $item['question']->explanation }}
                        </p>
                    </div>
                </article>
                @endforeach
            </div>
        </div>

        {{-- 4. Quiz Lainnya (Jika Ada) --}}
        @if($otherQuizzes->isNotEmpty())
        <div class="bg-white rounded-xl border border-[#DCE2DF] p-5 sm:p-6">
            <h2 class="text-base font-extrabold text-[#111915] mb-4">Coba Quiz Lainnya</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                @foreach($otherQuizzes as $other)
                <a href="{{ route('quiz.show', $other->slug) }}" class="block p-4 rounded-lg border border-[#DCE2DF] hover:border-[#006837] hover:bg-[#FAFBFB] transition-colors">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#006837]">{{ $other->topic }}</span>
                    <p class="mt-1 text-sm font-bold text-[#111915] line-clamp-2">{{ $other->title }}</p>
                    <span class="mt-2 inline-block text-xs text-[#5F7068] tabular-nums">{{ $other->questions_count }} soal &middot; {{ $other->estimated_minutes }} menit</span>
                </a>
                @endforeach
            </div>
        </div>
        @endif

    </div>
</section>
@endsection
