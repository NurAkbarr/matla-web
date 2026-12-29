@extends('layouts.backend')

@section('title', 'Buat Quiz')
@section('breadcrumb', 'Quiz / Buat Baru')

@section('content')
<div class="max-w-3xl space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-[22px] font-bold text-[#111915] tracking-[-0.02em] leading-tight">Buat Quiz Baru</h1>
            <p class="mt-1 text-[13px] text-[#5F7068]">Setelah quiz dibuat, Anda akan langsung diarahkan untuk menambahkan soal-soalnya.</p>
        </div>
        <a href="{{ route('backend.admin.promo-quiz.index') }}" class="admin-btn-secondary shrink-0">&larr; Kembali</a>
    </div>

    <form action="{{ route('backend.admin.promo-quiz.store') }}" method="POST" class="admin-panel overflow-hidden">
        @csrf
        @include('backend.admin.promo_quiz._form')
        <div class="px-5 py-3.5 bg-[#FAFBFB] border-t border-[#EAEFED] flex items-center justify-end gap-2">
            <a href="{{ route('backend.admin.promo-quiz.index') }}" class="admin-btn-secondary">Batal</a>
            <button type="submit" class="admin-btn-primary">Simpan &amp; Tambah Soal</button>
        </div>
    </form>
</div>
@endsection
