@extends('layouts.backend')

@section('title', 'Kategori Blog')
@section('breadcrumb', 'Blog & Karya / Kategori')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="min-w-0">
            <h1 class="text-[22px] font-bold text-[#111915] tracking-[-0.02em] leading-tight">Kategori Blog</h1>
            <p class="mt-1 text-[13px] text-[#5F7068]">Atur kategori filter yang tampil di halaman <a href="{{ route('blog.index') }}" target="_blank" rel="noopener noreferrer" class="text-[#0B4F30] font-semibold hover:underline">/blog</a>.</p>
        </div>
        <a href="{{ route('backend.admin.blog.index') }}" class="admin-btn-secondary shrink-0">
            &larr; Kembali ke Postingan
        </a>
    </div>

    @if(session('success'))
        <div class="admin-alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="admin-alert-danger">{{ session('error') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_340px] gap-5 items-start">
        {{-- Category List --}}
        <div class="admin-panel divide-y divide-[#EAEFED] overflow-hidden">
            <div class="px-5 py-3.5 border-b border-[#EAEFED] flex items-center justify-between">
                <h2 class="text-[14px] font-semibold text-[#111915]">Daftar Kategori</h2>
                <span class="text-[12px] text-[#5F7068] tabular-nums">{{ $categories->count() }} kategori</span>
            </div>

            @forelse($categories as $category)
            <div class="p-4 sm:px-5" x-data="{ editing: false }">
                <div x-show="!editing" class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono text-[11.5px] font-semibold text-[#5F7068]">#{{ $category->order }}</span>
                            <h3 class="text-[14px] font-semibold text-[#111915]">{{ $category->name }}</h3>
                            <span class="ui-badge {{ $category->is_active ? 'ui-badge-success' : 'ui-badge-neutral' }}">
                                {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                        <p class="mt-1 text-[12.5px] text-[#5F7068]">{{ $category->description ?: 'Belum ada deskripsi kategori.' }}</p>
                        <p class="mt-1 font-mono text-[11.5px] text-[#0B4F30]">
                            /blog?kategori={{ $category->slug }} &middot; {{ $category->posts_count }} postingan
                        </p>
                    </div>

                    <div class="flex items-center gap-1.5 shrink-0">
                        <button type="button" @click="editing = true" class="admin-btn-secondary h-7 px-2.5 text-[12px]">Edit</button>
                        <form action="{{ route('backend.admin.blog.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Hapus kategori {{ $category->name }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="admin-icon-btn is-danger w-7 h-7" title="Hapus kategori">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Inline Edit Form --}}
                <form x-show="editing" x-cloak action="{{ route('backend.admin.blog.categories.update', $category) }}" method="POST" class="space-y-3">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                        <div class="sm:col-span-3">
                            <label class="block text-[12px] font-semibold text-[#43524B] mb-1">Nama Kategori</label>
                            <input type="text" name="name" value="{{ $category->name }}" required class="admin-input w-full px-3">
                        </div>
                        <div>
                            <label class="block text-[12px] font-semibold text-[#43524B] mb-1">Urutan</label>
                            <input type="number" name="order" value="{{ $category->order }}" min="0" required class="admin-input w-full px-3 tabular-nums">
                        </div>
                    </div>
                    <div>
                        <label class="block text-[12px] font-semibold text-[#43524B] mb-1">Deskripsi Singkat</label>
                        <input type="text" name="description" value="{{ $category->description }}" class="admin-input w-full px-3">
                    </div>
                    <div class="flex items-center justify-between pt-1">
                        <label class="inline-flex items-center gap-2 text-[12.5px] font-medium text-[#111915] cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" {{ $category->is_active ? 'checked' : '' }} class="w-4 h-4 accent-[#0B4F30] cursor-pointer">
                            <span>Tampilkan di Blog Publik</span>
                        </label>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="editing = false" class="admin-btn-secondary h-8">Batal</button>
                            <button type="submit" class="admin-btn-primary h-8">Simpan</button>
                        </div>
                    </div>
                </form>
            </div>
            @empty
            <div class="py-10 text-center text-[13px] text-[#5F7068]">Belum ada kategori blog.</div>
            @endforelse
        </div>

        {{-- Add New Category Form --}}
        <form action="{{ route('backend.admin.blog.categories.store') }}" method="POST" class="admin-panel overflow-hidden">
            @csrf
            <div class="px-5 py-3.5 border-b border-[#EAEFED]">
                <h2 class="text-[14px] font-semibold text-[#111915]">Tambah Kategori Baru</h2>
            </div>

            <div class="p-5 space-y-4">
                <div>
                    <label for="cat-name" class="block text-[12px] font-semibold text-[#43524B] mb-1">Nama Kategori <span class="text-[#B42318]">*</span></label>
                    <input id="cat-name" type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Prestasi Mahasiswa" class="admin-input w-full px-3">
                    @error('name') <p class="mt-1 text-[11.5px] text-[#B42318]">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="cat-desc" class="block text-[12px] font-semibold text-[#43524B] mb-1">Deskripsi Singkat</label>
                    <textarea id="cat-desc" name="description" rows="2" placeholder="Penjelasan singkat isi kategori..." class="w-full px-3 py-2 rounded-[6px] bg-[#FFFFFF] border border-[#CFD7D2] text-[12.5px] text-[#111915] focus:outline-none focus:border-[#157347]">{{ old('description') }}</textarea>
                </div>

                <div>
                    <label for="cat-order" class="block text-[12px] font-semibold text-[#43524B] mb-1">Urutan Tampil</label>
                    <input id="cat-order" type="number" name="order" value="{{ old('order', $nextOrder) }}" min="0" required class="admin-input w-full px-3 tabular-nums">
                </div>

                <label class="flex items-center gap-2 text-[12.5px] font-medium text-[#111915] cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 accent-[#0B4F30] cursor-pointer">
                    <span>Aktifkan kategori di publik</span>
                </label>

                <button type="submit" class="admin-btn-primary w-full">Tambah Kategori</button>
            </div>
        </form>
    </div>
</div>
@endsection
