@extends('layouts.backend')

@section('title', 'Tulis Postingan Blog')
@section('breadcrumb', 'Manajemen Konten > Blog & Karya > Tulis Postingan')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div>
        <h1 class="text-2xl md:text-3xl font-extrabold text-[var(--text-heading)] tracking-tight">Tulis Postingan Baru</h1>
        <p class="mt-1 text-xs md:text-sm text-[var(--text-muted)]">Tambahkan artikel, karya dosen, karya mahasiswa, atau dokumentasi galeri untuk tampil di halaman Blog publik.</p>
    </div>
    <a href="{{ route('backend.admin.blog.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[var(--text-muted)] hover:text-[var(--primary-500)] transition-colors">
        <span aria-hidden="true">&larr;</span>
        <span>Kembali ke Daftar</span>
    </a>
</div>

<form action="{{ route('backend.admin.blog.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @include('backend.admin.blog._form')
</form>
@endsection

