@extends('layouts.backend')

@section('title', 'Edit Postingan Blog')
@section('breadcrumb', 'Manajemen Konten > Blog & Karya > Edit Postingan')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div>
        <h1 class="text-2xl md:text-3xl font-extrabold text-[var(--text-heading)] tracking-tight">Edit Postingan</h1>
        <p class="mt-1 text-xs md:text-sm text-[var(--text-muted)]">Perbarui isi, kategori, atau gambar sampul untuk "{{ $post->title }}".</p>
    </div>
    <div class="flex items-center gap-4">
        @if($post->is_published)
            <a href="{{ route('blog.show', $post->slug) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-bold text-[var(--primary-500)] hover:underline">
                <span>Lihat di Publik</span>
            </a>
        @endif
        <a href="{{ route('backend.admin.blog.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[var(--text-muted)] hover:text-[var(--primary-500)] transition-colors">
            <span aria-hidden="true">&larr;</span>
            <span>Kembali ke Daftar</span>
        </a>
    </div>
</div>

<form action="{{ route('backend.admin.blog.update', $post) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('backend.admin.blog._form')
</form>
@endsection

