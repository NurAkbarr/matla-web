@extends('layouts.backend')

@section('title', 'Riwayat & Statistik Quiz')
@section('breadcrumb', 'Quiz / Riwayat & Statistik')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="min-w-0">
            <h1 class="text-[22px] font-bold text-[#111915] tracking-[-0.02em] leading-tight">Riwayat &amp; Statistik Quiz</h1>
            <p class="mt-1 text-[13px] text-[#5F7068]">Pantau partisipasi publik, rata-rata nilai, dan distribusi predikat Skala HSI.</p>
        </div>
        <a href="{{ route('backend.admin.promo-quiz.index') }}" class="admin-btn-secondary shrink-0">&larr; Daftar Quiz</a>
    </div>

    @if(!$tablesReady)
        <div class="admin-panel p-6 border-[#F2D694] bg-[#FEF7E6] text-[#854D0E]">
            <p class="text-[13px]">Tabel database Quiz belum dimigrasi. Jalankan Migration di <a href="{{ route('backend.admin.maintenance') }}" class="font-bold underline">Maintenance Tools</a>.</p>
        </div>
    @else
        {{-- Unified KPI Strip --}}
        <div class="admin-panel overflow-hidden">
            <div class="grid grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-[#EAEFED]">
                <div class="px-5 py-4">
                    <span class="block text-[11.5px] font-semibold text-[#5F7068] uppercase tracking-[0.02em]">Total Pengerjaan</span>
                    <span class="mt-1.5 block text-[26px] font-bold text-[#111915] tabular-nums leading-none">{{ number_format($stats['total']) }}</span>
                </div>
                <div class="px-5 py-4">
                    <span class="block text-[11.5px] font-semibold text-[#5F7068] uppercase tracking-[0.02em]">Hari Ini</span>
                    <span class="mt-1.5 block text-[26px] font-bold text-[#0B4F30] tabular-nums leading-none">{{ number_format($stats['today']) }}</span>
                </div>
                <div class="px-5 py-4">
                    <span class="block text-[11.5px] font-semibold text-[#5F7068] uppercase tracking-[0.02em]">Rata-rata Nilai</span>
                    <span class="mt-1.5 block text-[26px] font-bold text-[#111915] tabular-nums leading-none">{{ $stats['avg_score'] }}</span>
                </div>
                <div class="px-5 py-4">
                    <span class="block text-[11.5px] font-semibold text-[#5F7068] uppercase tracking-[0.02em]">Durasi Rata-rata</span>
                    <span class="mt-1.5 block text-[26px] font-bold text-[#111915] tabular-nums leading-none">{{ $stats['avg_duration'] }} <span class="text-[13px] font-medium text-[#5F7068]">dtk</span></span>
                </div>
            </div>
        </div>

        {{-- Distribusi Predikat HSI --}}
        <div class="admin-panel p-5">
            <h2 class="text-[14px] font-semibold text-[#111915] mb-3.5">Distribusi Predikat (Skala HSI)</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-2.5">
                @foreach($predicateDistribution as $dist)
                    <div class="p-3 rounded-[6px] border border-[#EAEFED] bg-[#FAFBFB]">
                        <div class="text-[11.5px] font-semibold text-[#43524B] truncate" title="{{ $dist['predicate'] }}">{{ $dist['predicate'] }}</div>
                        <div class="mt-1.5 flex items-baseline justify-between gap-1 tabular-nums">
                            <span class="text-[18px] font-bold text-[#111915]">{{ $dist['count'] }}</span>
                            <span class="text-[11px] text-[#5F7068]">{{ $dist['percent'] }}%</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Filter + Attempts Table --}}
        <div class="admin-panel overflow-hidden">
            <div class="px-5 py-3.5 border-b border-[#EAEFED] bg-[#FAFBFB]">
                <form method="GET" action="{{ route('backend.admin.promo-quiz.attempts') }}" class="flex flex-col sm:flex-row sm:items-center gap-2.5">
                    <select name="quiz_id" onchange="this.form.submit()" class="admin-select px-3 min-w-[220px] cursor-pointer">
                        <option value="">Semua Quiz</option>
                        @foreach($quizzes as $q)
                            <option value="{{ $q->id }}" {{ $selectedQuizId === (string) $q->id ? 'selected' : '' }}>{{ $q->title }}</option>
                        @endforeach
                    </select>

                    <select name="predicate" onchange="this.form.submit()" class="admin-select px-3 min-w-[180px] cursor-pointer">
                        <option value="">Semua Predikat</option>
                        @foreach(\App\Services\PromoQuizService::allPredicatesOrder() as $pred)
                            <option value="{{ $pred }}" {{ $selectedPredicate === $pred ? 'selected' : '' }}>{{ $pred }}</option>
                        @endforeach
                    </select>

                    @if($selectedQuizId !== '' || $selectedPredicate !== '')
                        <a href="{{ route('backend.admin.promo-quiz.attempts') }}" class="admin-btn-secondary h-[34px]">Reset</a>
                    @endif
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Quiz</th>
                            <th class="text-center">Nilai</th>
                            <th>Predikat</th>
                            <th class="text-center">Benar</th>
                            <th class="text-center">Durasi</th>
                            <th class="text-right">Hasil</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attempts as $att)
                        @php
                            $meta = \App\Services\PromoQuizService::predicateMeta($att->score);
                        @endphp
                        <tr>
                            <td class="text-[12.5px] text-[#5F7068] tabular-nums whitespace-nowrap">
                                {{ $att->completed_at ? $att->completed_at->format('d M Y, H:i') : $att->created_at->format('d M Y, H:i') }}
                            </td>
                            <td>
                                <div class="font-semibold text-[#111915] text-[13px]">{{ $att->quiz->title ?? 'Quiz Dihapus' }}</div>
                                @if($att->quiz)
                                    <div class="text-[11.5px] text-[#5F7068]">{{ $att->quiz->topic }}</div>
                                @endif
                            </td>
                            <td class="text-center font-bold text-[#111915] tabular-nums">{{ $att->score }}</td>
                            <td class="whitespace-nowrap">
                                <span class="ui-badge {{ $meta['badge_class'] }}">{{ $att->predicate }}</span>
                            </td>
                            <td class="text-center text-[12.5px] text-[#43524B] tabular-nums whitespace-nowrap">
                                {{ $att->correct_count }} / {{ $att->total_questions }}
                            </td>
                            <td class="text-center text-[12.5px] text-[#5F7068] tabular-nums whitespace-nowrap">
                                {{ $att->duration_formatted }}
                            </td>
                            <td class="text-right whitespace-nowrap">
                                @if($att->quiz)
                                    <a href="{{ route('quiz.result', ['slug' => $att->quiz->slug, 'token' => $att->result_token]) }}" target="_blank" class="h-7 px-2.5 rounded-[5px] border border-[#DCE2DF] bg-[#FFFFFF] text-[12px] font-medium text-[#43524B] hover:bg-[#157347] hover:border-[#157347] hover:text-white inline-flex items-center transition-colors">
                                        Lihat
                                    </a>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-[13px] text-[#5F7068]">Belum ada riwayat pengerjaan quiz.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($attempts->hasPages())
            <div class="px-5 py-3.5 bg-[#FAFBFB] border-t border-[#EAEFED]">
                {{ $attempts->links() }}
            </div>
            @endif
        </div>
    @endif
</div>
@endsection
