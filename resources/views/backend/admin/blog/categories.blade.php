@extends('layouts.backend')

@section('title', 'Kategori Blog')
@section('breadcrumb', 'Manajemen Konten > Blog & Karya > Kategori Blog')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div>
        <h1 class="text-2xl md:text-3xl font-extrabold text-[var(--text-heading)] tracking-tight">Kategori Blog</h1>
        <p class="mt-1 text-xs md:text-sm text-[var(--text-muted)]">Atur kategori yang muncul sebagai filter di halaman publik <a href="{{ route('blog.index') }}" target="_blank" rel="noopener noreferrer" class="text-[var(--primary-500)] font-semibold hover:underline">/blog</a>.</p>
    </div>
    <a href="{{ route('backend.admin.blog.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[var(--text-muted)] hover:text-[var(--primary-500)] transition-colors">
        <span aria-hidden="true">&larr;</span>
        <span>Kembali ke Daftar Postingan</span>
    </a>
</div>

@if(session('success'))
<div class="mb-6 p-3.5 md:p-4 bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800 text-emerald-900 dark:text-emerald-200 rounded-xl font-medium text-sm">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="mb-6 p-3.5 md:p-4 bg-red-50 dark:bg-red-950/50 border border-red-200 dark:border-red-800 text-red-800 dark:text-red-200 rounded-xl font-medium text-sm">
    {{ session('error') }}
</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Category List (7 cols) -->
    <div class="lg:col-span-7 space-y-3">
        @forelse($categories as $category)
        <div class="bg-[var(--surface)] border border-[var(--border)] rounded-2xl p-5" x-data="{ editing: false }">
            <div x-show="!editing" class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2 py-0.5 rounded-md bg-[var(--bg-page)] border border-[var(--border)] text-[11px] font-bold text-[var(--text-muted)]">#{{ $category->order }}</span>
                        <h2 class="text-base font-extrabold text-[var(--text-heading)]">{{ $category->name }}</h2>
                        <span class="px-2 py-0.5 rounded-md text-[11px] font-bold {{ $category->is_active ? 'bg-[#EEF7F2] text-[#004D28]' : 'bg-slate-200 text-slate-700' }}">
                            {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                    <p class="mt-1 text-xs text-[var(--text-muted)]">{{ $category->description ?: 'Belum ada deskripsi kategori.' }}</p>
                    <p class="mt-1.5 text-[11px] font-semibold text-[var(--primary-500)]">
                        Slug: /blog?kategori={{ $category->slug }} &middot; {{ $category->posts_count }} postingan
                    </p>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <button type="button" @click="editing = true" class="px-3.5 py-2 rounded-lg bg-[var(--bg-page)] hover:bg-[var(--primary-50)] border border-[var(--border)] text-xs font-bold text-[var(--text-heading)] cursor-pointer">
                        Edit
                    </button>
                    <form action="{{ route('backend.admin.blog.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Hapus kategori {{ $category->name }}?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3.5 py-2 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 text-xs font-bold cursor-pointer">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>

            <!-- Inline Edit Form -->
            <form x-show="editing" x-cloak action="{{ route('backend.admin.blog.categories.update', $category) }}" method="POST" class="space-y-3">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                    <div class="sm:col-span-3">
                        <label class="block text-xs font-bold text-[var(--text-heading)] mb-1">Nama Kategori</label>
                        <input type="text" name="name" value="{{ $category->name }}" required class="w-full px-3 py-2 rounded-lg bg-[var(--bg-page)] border border-[var(--border)] text-sm text-[var(--text-heading)]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[var(--text-heading)] mb-1">Urutan</label>
                        <input type="number" name="order" value="{{ $category->order }}" min="0" required class="w-full px-3 py-2 rounded-lg bg-[var(--bg-page)] border border-[var(--border)] text-sm text-[var(--text-heading)]">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-[var(--text-heading)] mb-1">Deskripsi Singkat</label>
                    <input type="text" name="description" value="{{ $category->description }}" class="w-full px-3 py-2 rounded-lg bg-[var(--bg-page)] border border-[var(--border)] text-sm text-[var(--text-heading)]">
                </div>
                <div class="flex items-center justify-between pt-1">
                    <label class="inline-flex items-center gap-2 text-xs font-bold text-[var(--text-heading)] cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ $category->is_active ? 'checked' : '' }} class="w-4 h-4 rounded text-[var(--primary-500)] cursor-pointer">
                        <span>Tampilkan di Blog Publik</span>
                    </label>
                    <div class="flex items-center gap-2">
                        <button type="button" @click="editing = false" class="px-3.5 py-2 rounded-lg border border-[var(--border)] text-xs font-bold text-[var(--text-muted)] cursor-pointer">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-[var(--primary-500)] hover:bg-[var(--primary-600)] text-white text-xs font-bold cursor-pointer">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
        @empty
        <div class="bg-[var(--surface)] border border-[var(--border)] rounded-2xl p-8 text-center text-sm text-[var(--text-muted)]">
            Belum ada kategori blog.
        </div>
        @endforelse
    </div>

    <!-- Add New Category Form (5 cols) -->
    <div class="lg:col-span-5">
        <form action="{{ route('backend.admin.blog.categories.store') }}" method="POST" class="bg-[var(--surface)] border border-[var(--border)] rounded-2xl p-5 sm:p-6 space-y-4">
            @csrf
            <h2 class="text-base font-extrabold text-[var(--text-heading)] border-b border-[var(--border)] pb-3">Tambah Kategori Baru</h2>

            <div>
                <label for="cat-name" class="block text-xs font-bold text-[var(--text-heading)] mb-1.5">Nama Kategori <span class="text-red-600">*</span></label>
                <input id="cat-name" type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Prestasi Mahasiswa" class="w-full px-3.5 py-2.5 rounded-xl bg-[var(--bg-page)] border border-[var(--border)] text-sm text-[var(--text-heading)]">
                @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="cat-desc" class="block text-xs font-bold text-[var(--text-heading)] mb-1.5">Deskripsi Singkat</label>
                <textarea id="cat-desc" name="description" rows="2" placeholder="Penjelasan singkat tentang isi kategori ini..." class="w-full px-3.5 py-2.5 rounded-xl bg-[var(--bg-page)] border border-[var(--border)] text-sm text-[var(--text-heading)]">{{ old('description') }}</textarea>
            </div>

            <div>
                <label for="cat-order" class="block text-xs font-bold text-[var(--text-heading)] mb-1.5">Urutan Tampil</label>
                <input id="cat-order" type="number" name="order" value="{{ old('order', $nextOrder) }}" min="0" required class="w-full px-3.5 py-2.5 rounded-xl bg-[var(--bg-page)] border border-[var(--border)] text-sm text-[var(--text-heading)]">
            </div>

            <label class="flex items-center gap-2.5 text-xs font-bold text-[var(--text-heading)] cursor-pointer pt-1">
                <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 rounded text-[var(--primary-500)] cursor-pointer">
                <span>Aktifkan kategori ini di publik</span>
            </label>

            <button type="submit" class="w-full min-h-[44px] px-4 py-2.5 rounded-xl bg-[var(--primary-500)] hover:bg-[var(--primary-600)] text-white font-bold text-sm transition-colors cursor-pointer">
                Tambah Kategori
            </button>
        </form>
    </div>
</div>
@endsection

