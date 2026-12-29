@extends('layouts.backend')

@section('title', 'Manajemen Quiz')
@section('breadcrumb', 'Quiz / Daftar Quiz')

@section('content')
<div class="space-y-5">
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="min-w-0">
            <h1 class="text-[22px] font-bold text-[#111915] tracking-[-0.02em] leading-tight">Manajemen Quiz</h1>
            <p class="mt-1 text-[13px] text-[#5F7068]">
                Kelola quiz publik untuk landing page dan halaman <a href="{{ route('quiz.index') }}" target="_blank" rel="noopener noreferrer" class="text-[#0B4F30] font-semibold hover:underline">/quiz</a>.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a href="{{ route('backend.admin.promo-quiz.attempts') }}" class="admin-btn-secondary">
                Riwayat &amp; Statistik
            </a>
            @if($tablesReady)
                <a href="{{ route('backend.admin.promo-quiz.create') }}" class="admin-btn-primary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m6-6H6" />
                    </svg>
                    <span>Buat Quiz Baru</span>
                </a>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="admin-alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="admin-alert-danger">{{ session('error') }}</div>
    @endif

    @if(!$tablesReady)
        <div class="admin-panel p-6 border-[#F2D694] bg-[#FEF7E6] text-[#854D0E]">
            <h2 class="text-[15px] font-semibold">Tabel Database Quiz Belum Dimigrasi</h2>
            <p class="mt-1 text-[13px]">
                Jalankan migration terlebih dahulu melalui menu <a href="{{ route('backend.admin.maintenance') }}" class="font-bold underline">Maintenance Tools &rarr; Jalankan Migration</a> agar fitur Quiz Promosi dapat digunakan.
            </p>
        </div>
    @else
        <div class="admin-panel overflow-hidden">
            {{-- Filter & Search Bar --}}
            <div class="px-5 py-3.5 border-b border-[#EAEFED] bg-[#FAFBFB] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-5 overflow-x-auto overflow-y-hidden">
                    <a href="{{ route('backend.admin.promo-quiz.index', array_filter(['q' => $search])) }}"
                       class="py-1 text-[12.5px] font-medium whitespace-nowrap border-b-2 transition-colors {{ $statusFilter === 'all' ? 'border-[#0B4F30] text-[#0B4F30] font-semibold' : 'border-transparent text-[#43524B] hover:text-[#111915]' }}">
                        Semua
                    </a>
                    <a href="{{ route('backend.admin.promo-quiz.index', array_filter(['status' => 'active', 'q' => $search])) }}"
                       class="py-1 text-[12.5px] font-medium whitespace-nowrap border-b-2 transition-colors {{ $statusFilter === 'active' ? 'border-[#0B4F30] text-[#0B4F30] font-semibold' : 'border-transparent text-[#43524B] hover:text-[#111915]' }}">
                        Aktif
                    </a>
                    <a href="{{ route('backend.admin.promo-quiz.index', array_filter(['status' => 'inactive', 'q' => $search])) }}"
                       class="py-1 text-[12.5px] font-medium whitespace-nowrap border-b-2 transition-colors {{ $statusFilter === 'inactive' ? 'border-[#0B4F30] text-[#0B4F30] font-semibold' : 'border-transparent text-[#43524B] hover:text-[#111915]' }}">
                        Nonaktif
                    </a>
                </div>

                <form method="GET" action="{{ route('backend.admin.promo-quiz.index') }}" class="flex items-center gap-2">
                    @if($statusFilter !== 'all')
                        <input type="hidden" name="status" value="{{ $statusFilter }}">
                    @endif
                    <input type="search" name="q" value="{{ $search }}" placeholder="Cari judul atau topik..." aria-label="Cari quiz" class="admin-input w-full sm:w-56 px-3">
                    <button type="submit" class="admin-btn-primary h-[34px]">Cari</button>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>Quiz &amp; Topik</th>
                            <th class="text-center">Soal</th>
                            <th class="text-center">Pengerjaan</th>
                            <th class="text-center">Landing Page</th>
                            <th class="text-center">Status</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($quizzes as $quiz)
                        <tr>
                            <td class="max-w-md">
                                <div class="font-semibold text-[#111915] text-[13px]">{{ $quiz->title }}</div>
                                <div class="mt-0.5 flex flex-wrap items-center gap-1.5 text-[11.5px] text-[#5F7068]">
                                    <span class="font-semibold text-[#0B4F30]">{{ $quiz->topic }}</span>
                                    <span>&middot;</span>
                                    <span class="tabular-nums">{{ $quiz->estimated_minutes }} menit</span>
                                    <span>&middot;</span>
                                    <a href="{{ route('quiz.show', $quiz->slug) }}" target="_blank" class="font-mono hover:underline">/quiz/{{ $quiz->slug }}</a>
                                </div>
                            </td>
                            <td class="text-center whitespace-nowrap tabular-nums">
                                <a href="{{ route('backend.admin.promo-quiz.questions', $quiz) }}" class="ui-badge {{ $quiz->questions_count > 0 ? 'ui-badge-mhs' : 'ui-badge-warning' }} hover:underline">
                                    {{ $quiz->questions_count }} soal
                                </a>
                            </td>
                            <td class="text-center whitespace-nowrap tabular-nums text-[12.5px]">
                                <div class="font-semibold text-[#111915]">{{ number_format($quiz->attempts_count) }}x</div>
                                @if($quiz->attempts_count > 0)
                                    <div class="text-[11px] text-[#5F7068]">Rata-rata {{ round((float) $quiz->attempts_avg_score, 1) }}</div>
                                @endif
                            </td>
                            <td class="text-center whitespace-nowrap">
                                @if($quiz->is_featured_home)
                                    <span class="ui-badge ui-badge-success">Utama Home</span>
                                @else
                                    <form action="{{ route('backend.admin.promo-quiz.set-featured', $quiz) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="h-7 px-2.5 rounded-[5px] border border-[#DCE2DF] bg-[#FFFFFF] text-[11.5px] font-medium text-[#43524B] hover:bg-[#EDF7F1] hover:border-[#B7DEC6] hover:text-[#0B4F30] transition-colors cursor-pointer">
                                            Jadikan Utama
                                        </button>
                                    </form>
                                @endif
                            </td>
                            <td class="text-center whitespace-nowrap">
                                <form action="{{ route('backend.admin.promo-quiz.toggle-active', $quiz) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="ui-badge cursor-pointer {{ $quiz->is_active ? 'ui-badge-success' : 'ui-badge-neutral' }}" title="Klik untuk ubah status">
                                        {{ $quiz->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </form>
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <a href="{{ route('backend.admin.promo-quiz.questions', $quiz) }}" class="h-7 px-2.5 rounded-[5px] border border-[#DCE2DF] bg-[#FFFFFF] text-[12px] font-medium text-[#111915] hover:bg-[#157347] hover:border-[#157347] hover:text-white inline-flex items-center transition-colors">
                                        Kelola Soal
                                    </a>
                                    <a href="{{ route('backend.admin.promo-quiz.edit', $quiz) }}" class="admin-icon-btn" title="Edit Quiz">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                    </a>
                                    <form action="{{ route('backend.admin.promo-quiz.destroy', $quiz) }}" method="POST" onsubmit="return confirm('Hapus quiz ini beserta seluruh soal dan riwayat pengerjaannya?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="admin-icon-btn is-danger" title="Hapus Quiz">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-[13px] text-[#5F7068]">
                                Belum ada quiz promosi. <a href="{{ route('backend.admin.promo-quiz.create') }}" class="text-[#0B4F30] font-semibold hover:underline">Buat quiz pertama</a>.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($quizzes->hasPages())
            <div class="px-5 py-3.5 bg-[#FAFBFB] border-t border-[#EAEFED]">
                {{ $quizzes->links() }}
            </div>
            @endif
        </div>
    @endif
</div>
@endsection
