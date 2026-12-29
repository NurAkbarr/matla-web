@extends('layouts.backend')

@section('title', 'Edit Quiz')
@section('breadcrumb', 'Quiz / Edit')

@section('content')
<div class="max-w-3xl space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-[22px] font-bold text-[#111915] tracking-[-0.02em] leading-tight">Edit Quiz</h1>
            <p class="mt-1 text-[13px] text-[#5F7068]">Perbarui detail, topik, tagline landing page, atau status quiz.</p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('backend.admin.promo-quiz.questions', $quiz) }}" class="admin-btn-secondary">Kelola Soal</a>
            <a href="{{ route('backend.admin.promo-quiz.index') }}" class="admin-btn-secondary">&larr; Kembali</a>
        </div>
    </div>

    <form action="{{ route('backend.admin.promo-quiz.update', $quiz) }}" method="POST" class="admin-panel overflow-hidden">
        @csrf
        @method('PUT')
        @include('backend.admin.promo_quiz._form')
        <div class="px-5 py-3.5 bg-[#FAFBFB] border-t border-[#EAEFED] flex items-center justify-end gap-2">
            <a href="{{ route('backend.admin.promo-quiz.index') }}" class="admin-btn-secondary">Batal</a>
            <button type="submit" class="admin-btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
