@extends('layouts.app')

@php
    $displayTitle = $quiz->display_title;
    $skipIntro = !empty($prefillAnswers) || !empty(old('answers', [])) || session()->has('error');
    $firstQuestion = $questions->first();
    $totalQuestions = $questions->count();
    $totalPadded = str_pad((string) $totalQuestions, 2, '0', STR_PAD_LEFT);
    $firstProgressWidth = $totalQuestions > 0 ? max(10, (int) round((1 / $totalQuestions) * 100)) : 20;
@endphp

@section('title', $displayTitle . ' - Quiz MATLA')

@section('content')
<div
    x-data="promoQuizRunner({
        questions: @js($clientQuestions),
        prefill: @js($prefillAnswers),
        initialStep: {{ (int) $initialStep }},
        oldAnswers: @js(old('answers', [])),
        autoStart: {{ $skipIntro ? 'true' : 'false' }}
    })"
>
    {{-- ========== 1. INTRO HERO 2-KOLOM (Sebelum Soal Dimulai) ========== --}}
    <section
        x-show="!started"
        class="relative overflow-hidden bg-[#0E5332] text-white min-h-[calc(100vh-76px)] flex items-center"
        style="background-image: url('{{ asset('assets/bg-aksen.png') }}'); background-size: cover; background-position: center;"
    >
        <div class="absolute inset-0 bg-[#0B4A2B]/80 pointer-events-none" aria-hidden="true"></div>

        <div class="container mx-auto px-5 sm:px-6 lg:px-14 py-12 sm:py-16 lg:py-20 relative z-10">
            <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">

                {{-- Kolom Kiri: Topik + Headline Dinamis Besar + Teks Permanen + CTA --}}
                <div class="lg:col-span-6 space-y-6">
                    @if(filled(trim((string) ($quiz->topic ?? ''))))
                    <div class="inline-flex items-center gap-2.5 text-xs sm:text-[13px] font-bold uppercase tracking-[0.14em] text-[#FCA900]">
                        <span class="w-6 h-0.5 bg-[#FCA900]" aria-hidden="true"></span>
                        <span>{{ $quiz->topic }}</span>
                    </div>
                    @endif

                    <h1 class="font-display text-3xl sm:text-5xl lg:text-[3.15rem] font-extrabold text-white leading-[1.12] tracking-[-0.02em]">
                        {{ $displayTitle }}
                    </h1>

                    <p class="text-base sm:text-lg text-emerald-50/90 max-w-xl leading-relaxed font-normal">
                        Coba kerjakan kuis dan lihat hasilnya dengan klik tombol di bawah.
                    </p>

                    <div class="pt-2 flex flex-col sm:flex-row sm:items-center gap-4">
                        <button
                            type="button"
                            @click="startQuiz()"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 min-h-[52px] px-7 py-3.5 rounded-xl bg-[#FCA900] hover:bg-amber-400 text-[#0B3B24] text-[15px] font-extrabold tracking-tight transition-colors cursor-pointer"
                        >
                            <span>Mulai Kerjakan Quiz</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </button>

                        <span class="inline-flex items-center gap-2 text-xs sm:text-sm font-medium text-emerald-100/85">
                            <svg class="w-4 h-4 text-[#86EFAC] shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Gratis &middot; Bisa diulang kapan saja</span>
                        </span>
                    </div>
                </div>

                {{-- Kolom Kanan: Kartu Pratinjau Soal #1 Dinamis --}}
                @if($firstQuestion)
                <div class="lg:col-span-6">
                    <div class="relative max-w-lg mx-auto lg:ml-auto lg:mr-0">
                        {{-- Efek Kertas Tumpuk Halus di Belakang --}}
                        <div class="hidden sm:block absolute inset-0 bg-[#E6EFEA]/85 rounded-2xl transform rotate-[2.2deg] translate-x-1.5 translate-y-1.5 pointer-events-none" aria-hidden="true"></div>

                        {{-- Kartu Utama Pratinjau --}}
                        <div class="relative bg-white rounded-2xl border border-[#DCE2DF] overflow-hidden text-[#111915]">
                            {{-- Header Pratinjau --}}
                            <div class="px-5 sm:px-6 pt-5 pb-3.5">
                                <div class="flex items-center justify-between gap-2 mb-3">
                                    <span class="text-[11px] sm:text-xs font-bold uppercase tracking-[0.08em] text-[#5F7068] tabular-nums whitespace-nowrap shrink-0">
                                        Pratinjau Soal &middot; 01 / {{ $totalPadded }}
                                    </span>
                                    @if(filled(trim((string) ($quiz->topic ?? ''))))
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-[#ECF7F0] text-[#0F5132] text-[11px] font-semibold max-w-[145px] sm:max-w-[190px] truncate" title="{{ $quiz->topic }}">
                                        {{ $quiz->topic }}
                                    </span>
                                    @endif
                                </div>

                                {{-- Progress Bar Mini --}}
                                <div class="w-full h-1.5 bg-[#E9EFEA] rounded-full overflow-hidden">
                                    <div class="h-full bg-[#006837] rounded-full" style="width: {{ $firstProgressWidth }}%"></div>
                                </div>
                            </div>

                            {{-- Isi Soal #1 Dinamis (Interaktif: Klik Opsi Langsung Mulai Quiz) --}}
                            <div class="px-5 sm:px-6 pb-5 pt-2">
                                <p class="text-[15px] sm:text-[17px] font-bold text-[#111915] leading-snug whitespace-pre-line">
                                    {{ $firstQuestion->question_text }}
                                </p>

                                <div class="mt-4 space-y-2.5">
                                    @foreach($firstQuestion->publicOptions() as $optKey => $optText)
                                        <button
                                            type="button"
                                            @click="pickPreviewOption({{ $firstQuestion->id }}, '{{ $optKey }}')"
                                            class="group w-full text-left flex items-center justify-between gap-3 min-h-[48px] px-3.5 py-2.5 rounded-xl border border-[#DCE2DF] bg-[#FFFFFF] hover:bg-[#EDF7F1] hover:border-[#006837] transition-colors cursor-pointer"
                                        >
                                            <span class="flex items-center gap-3 min-w-0">
                                                <span class="w-7 h-7 rounded-lg border border-[#D4DDD8] bg-[#FAFBFB] group-hover:bg-[#006837] group-hover:border-[#006837] group-hover:text-white text-[#43524B] text-xs font-bold inline-flex items-center justify-center shrink-0 transition-colors">
                                                    {{ strtoupper($optKey) }}
                                                </span>
                                                <span class="text-sm font-medium text-[#1F2937] group-hover:text-[#0B4F30] group-hover:font-semibold leading-snug">
                                                    {{ $optText }}
                                                </span>
                                            </span>
                                            <svg class="w-4 h-4 text-[#006837] opacity-0 group-hover:opacity-100 shrink-0 transition-opacity" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                            </svg>
                                        </button>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Footer Kartu Pratinjau --}}
                            <div class="px-5 sm:px-6 py-3.5 bg-[#FAFBFB] border-t border-[#EEF2F0] flex items-center gap-2 text-xs text-[#5F7068]">
                                <span class="w-4 h-4 rounded-full bg-[#006837] text-white inline-flex items-center justify-center shrink-0" aria-hidden="true">
                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </span>
                                <span>Skor &amp; pembahasan otomatis tampil setelah selesai</span>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

            </div>
        </div>
    </section>

    {{-- ========== 2. AREA PENGERJAAN QUIZ ========== --}}
    <section
        x-show="started"
        x-cloak
        class="py-8 sm:py-12 bg-[#FAF8F3] min-h-[82vh]"
    >
        <div class="container mx-auto px-4 sm:px-6 max-w-3xl">
            {{-- Breadcrumb & Quiz Meta --}}
            <div class="mb-5">
                <div class="flex flex-wrap items-center justify-between gap-2 text-xs font-semibold text-[#5F7068] mb-2">
                    @if(filled(trim((string) ($quiz->topic ?? ''))))
                    <span class="inline-flex items-center gap-1.5 text-[#006837] uppercase tracking-wider font-bold">
                        <span class="w-4 h-0.5 bg-[#FCA900]" aria-hidden="true"></span>
                        <span>{{ $quiz->topic }}</span>
                    </span>
                    @endif
                    <span class="tabular-nums ml-auto" x-text="'Waktu berjalan: ' + formattedElapsed"></span>
                </div>

                <h2 class="text-xl sm:text-2xl font-extrabold text-[#111915] leading-snug">
                    {{ $displayTitle }}
                </h2>
            </div>

            {{-- Prefill Notification when coming from Landing Page / Preview Soal #1 --}}
            <div x-show="pickedFromPreview" x-cloak class="mb-4 px-4 py-3 rounded-lg bg-[#ECF7F0] border border-[#B7DEC6] text-[#0F5132] text-xs sm:text-sm font-medium flex items-center justify-between gap-3">
                <span>Jawaban Anda untuk <strong>Soal #1</strong> sudah tersimpan. Lanjutkan pengerjaan atau klik nomor 1 jika ingin mengubahnya.</span>
            </div>

            {{-- Cooldown / Session Limit Warning --}}
            @if($sessionAttempts >= $maxSessionAttempts)
            <div class="mb-4 px-4 py-3 rounded-lg bg-[#FEF2F2] border border-[#F5C2C2] text-[#B42318] text-xs sm:text-sm font-medium">
                Anda telah mencapai batas pengerjaan untuk quiz ini pada sesi ini ({{ $maxSessionAttempts }} kali).
            </div>
            @elseif($cooldownRemaining > 0)
            <div class="mb-4 px-4 py-3 rounded-lg bg-[#FEF7E6] border border-[#F2D694] text-[#854D0E] text-xs sm:text-sm font-medium">
                Jeda pengiriman aktif. Mohon tunggu sekitar {{ $cooldownRemaining }} detik sebelum mengirimkan jawaban baru.
            </div>
            @endif

            {{-- Progress & Question Number Bar --}}
            <div class="bg-white rounded-xl border border-[#DCE2DF] p-4 sm:p-5 mb-5">
                <div class="flex items-center justify-between gap-3 text-xs sm:text-sm font-semibold text-[#111915] tabular-nums mb-2.5">
                    <span x-text="'Soal ' + (currentStep + 1) + ' dari ' + questions.length"></span>
                    <span class="text-[#006837]" x-text="answeredCount + ' / ' + questions.length + ' terjawab'"></span>
                </div>

                <div class="w-full h-2 bg-[#E9EFEA] rounded-full overflow-hidden mb-4" role="progressbar" :aria-valuenow="progressPercent" aria-valuemin="0" aria-valuemax="100">
                    <div class="h-full bg-[#006837] transition-all duration-200" :style="'width: ' + progressPercent + '%'"></div>
                </div>

                {{-- Numbered Quick Navigation --}}
                <div class="flex flex-wrap items-center gap-2" aria-label="Navigasi nomor soal">
                    <template x-for="(q, idx) in questions" :key="q.id">
                        <button
                            type="button"
                            @click="goTo(idx)"
                            :aria-label="'Ke soal nomor ' + q.number"
                            class="w-9 h-9 rounded-lg text-xs font-bold tabular-nums border transition-colors cursor-pointer"
                            :class="{
                                'bg-[#006837] border-[#006837] text-white': currentStep === idx,
                                'bg-[#ECF7F0] border-[#B7DEC6] text-[#0F5132]': currentStep !== idx && isAnswered(q.id),
                                'bg-[#FAFBFB] border-[#DCE2DF] text-[#5F7068] hover:border-[#006837] hover:text-[#111915]': currentStep !== idx && !isAnswered(q.id)
                            }"
                            x-text="q.number"
                        ></button>
                    </template>
                </div>
            </div>

            {{-- Quiz Form (Submit 100% Server-Side) --}}
            <form
                method="POST"
                action="{{ route('quiz.submit', $quiz->slug) }}"
                @submit="handleSubmit($event)"
                id="promo-quiz-form"
            >
                @csrf

                {{-- Hidden Anti-Spam Honeypot --}}
                <div class="sr-only" aria-hidden="true">
                    <label for="website_url_hp">Jangan isi kolom ini</label>
                    <input id="website_url_hp" type="text" name="website_url" value="" tabindex="-1" autocomplete="off">
                </div>

                {{-- Hidden Answer Inputs --}}
                <template x-for="q in questions" :key="'hidden-' + q.id">
                    <input type="hidden" :name="'answers[' + q.id + ']'" :value="answers[String(q.id)] || ''">
                </template>

                {{-- Active Question Card --}}
                <div class="bg-white rounded-xl border border-[#DCE2DF] overflow-hidden">
                    <div class="px-5 sm:px-7 py-4 border-b border-[#EEF2F0] bg-[#FAFBFB] flex items-center justify-between gap-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-[#006837] tabular-nums" x-text="'Pertanyaan #' + currentQuestion.number"></span>
                        <span class="text-xs font-medium text-[#5F7068]" x-text="isAnswered(currentQuestion.id) ? 'Sudah dipilih' : 'Pilih satu jawaban'"></span>
                    </div>

                    <div class="p-5 sm:p-7">
                        <p class="text-base sm:text-lg font-bold text-[#111915] leading-relaxed whitespace-pre-line" x-text="currentQuestion.text"></p>

                        <div class="mt-6 space-y-3" role="radiogroup" :aria-label="'Pilihan jawaban soal ' + currentQuestion.number">
                            <template x-for="opt in currentQuestion.options" :key="currentQuestion.id + '-' + opt.key">
                                <button
                                    type="button"
                                    role="radio"
                                    :aria-checked="answers[String(currentQuestion.id)] === opt.key"
                                    @click="selectOption(currentQuestion.id, opt.key)"
                                    class="w-full text-left flex items-start gap-3.5 min-h-[52px] px-4 py-3.5 rounded-lg border transition-colors cursor-pointer"
                                    :class="answers[String(currentQuestion.id)] === opt.key
                                        ? 'bg-[#EDF7F1] border-[#006837] ring-1 ring-[#006837]'
                                        : 'bg-[#FAFBFB] border-[#DCE2DF] hover:bg-[#EDF7F1]/60 hover:border-[#86C9A1]'"
                                >
                                    <span
                                        class="w-7 h-7 rounded-md border text-xs font-bold inline-flex items-center justify-center shrink-0 mt-0.5 transition-colors"
                                        :class="answers[String(currentQuestion.id)] === opt.key
                                            ? 'bg-[#006837] border-[#006837] text-white'
                                            : 'bg-white border-[#C6D0CA] text-[#111915]'"
                                        x-text="opt.label"
                                    ></span>
                                    <span
                                        class="text-sm sm:text-[15px] leading-snug pt-0.5"
                                        :class="answers[String(currentQuestion.id)] === opt.key ? 'font-semibold text-[#0B4F30]' : 'font-medium text-[#1F2937]'"
                                        x-text="opt.text"
                                    ></span>
                                </button>
                            </template>
                        </div>

                        {{-- Inline Validation Alert if trying to submit incomplete --}}
                        <div x-show="incompleteMessage" x-cloak class="mt-4 px-4 py-3 rounded-lg bg-[#FEF7E6] border border-[#F2D694] text-[#854D0E] text-xs sm:text-sm font-medium" x-text="incompleteMessage"></div>

                        {{-- Footer Action Buttons --}}
                        <div class="mt-7 pt-5 border-t border-[#EEF2F0] flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3">
                            <button
                                type="button"
                                @click="prevStep()"
                                :disabled="currentStep === 0"
                                class="inline-flex items-center justify-center gap-1.5 min-h-[44px] px-4 py-2.5 rounded-lg border border-[#DCE2DF] bg-white text-sm font-semibold text-[#43524B] hover:border-[#006837] hover:text-[#006837] disabled:opacity-40 disabled:cursor-not-allowed transition-colors cursor-pointer"
                            >
                                <span>&larr; Sebelumnya</span>
                            </button>

                            <div class="flex items-center gap-2.5">
                                <button
                                    type="button"
                                    x-show="currentStep < questions.length - 1"
                                    @click="nextStep()"
                                    class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 min-h-[44px] px-6 py-2.5 rounded-lg bg-[#006837] hover:bg-[#004d29] text-white text-sm font-bold transition-colors cursor-pointer"
                                >
                                    <span>Soal Berikutnya &rarr;</span>
                                </button>

                                <button
                                    type="submit"
                                    x-show="currentStep === questions.length - 1 || allAnswered"
                                    :disabled="submitting"
                                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 min-h-[44px] px-6 py-2.5 rounded-lg bg-[#0B4F30] hover:bg-[#157347] text-white text-sm font-bold disabled:opacity-60 transition-colors cursor-pointer"
                                >
                                    <span x-text="submitting ? 'Memeriksa Jawaban...' : 'Selesai & Lihat Nilai'"></span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
</div>

<script>
function promoQuizRunner(config) {
    const mergedAnswers = {};
    const hasPrefill = config.prefill && typeof config.prefill === 'object' && Object.keys(config.prefill).length > 0;
    if (hasPrefill) {
        Object.keys(config.prefill).forEach((k) => { mergedAnswers[String(k)] = config.prefill[k]; });
    }
    if (config.oldAnswers && typeof config.oldAnswers === 'object') {
        Object.keys(config.oldAnswers).forEach((k) => {
            if (config.oldAnswers[k]) mergedAnswers[String(k)] = config.oldAnswers[k];
        });
    }

    return {
        started: Boolean(config.autoStart),
        pickedFromPreview: hasPrefill,
        questions: config.questions || [],
        answers: mergedAnswers,
        currentStep: Math.min(Math.max(0, config.initialStep || 0), Math.max(0, (config.questions || []).length - 1)),
        elapsedSeconds: 0,
        timerHandle: null,
        incompleteMessage: '',
        submitting: false,

        init() {
            if (this.started) {
                this.beginTimer();
            }
        },

        startQuiz() {
            this.started = true;
            this.beginTimer();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },

        pickPreviewOption(questionId, optionKey) {
            this.answers[String(questionId)] = optionKey;
            this.pickedFromPreview = true;
            this.currentStep = this.questions.length > 1 ? 1 : 0;
            this.started = true;
            this.beginTimer();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },

        beginTimer() {
            if (this.timerHandle) return;
            this.timerHandle = setInterval(() => {
                this.elapsedSeconds += 1;
            }, 1000);
        },

        get currentQuestion() {
            return this.questions[this.currentStep] || { id: 0, number: 1, text: '', options: [] };
        },

        get answeredCount() {
            return this.questions.filter((q) => Boolean(this.answers[String(q.id)])).length;
        },

        get allAnswered() {
            return this.questions.length > 0 && this.answeredCount === this.questions.length;
        },

        get progressPercent() {
            if (!this.questions.length) return 0;
            return Math.round((this.answeredCount / this.questions.length) * 100);
        },

        get formattedElapsed() {
            const mins = Math.floor(this.elapsedSeconds / 60);
            const secs = this.elapsedSeconds % 60;
            return String(mins).padStart(2, '0') + ':' + String(secs).padStart(2, '0');
        },

        isAnswered(id) {
            return Boolean(this.answers[String(id)]);
        },

        selectOption(questionId, optionKey) {
            this.answers[String(questionId)] = optionKey;
            this.incompleteMessage = '';
        },

        goTo(index) {
            if (index >= 0 && index < this.questions.length) {
                this.currentStep = index;
                this.incompleteMessage = '';
            }
        },

        prevStep() {
            if (this.currentStep > 0) {
                this.currentStep -= 1;
                this.incompleteMessage = '';
            }
        },

        nextStep() {
            if (this.currentStep < this.questions.length - 1) {
                this.currentStep += 1;
                this.incompleteMessage = '';
            }
        },

        handleSubmit(event) {
            const missing = this.questions.filter((q) => !this.answers[String(q.id)]);
            if (missing.length > 0) {
                event.preventDefault();
                const numbers = missing.map((q) => q.number).join(', ');
                this.incompleteMessage = 'Masih ada soal yang belum dijawab (Nomor ' + numbers + '). Silakan lengkapi terlebih dahulu.';
                const firstMissingIdx = this.questions.findIndex((q) => q.id === missing[0].id);
                if (firstMissingIdx >= 0) {
                    this.currentStep = firstMissingIdx;
                }
                return;
            }
            this.submitting = true;
        }
    };
}
</script>
@endsection
