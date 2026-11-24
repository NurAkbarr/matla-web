@extends('layouts.backend')

@section('title', 'Tambah Informasi PMB')
@section('breadcrumb', 'PMB > Informasi PMB > Tambah')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="mb-6 md:mb-8 flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">Tambah Informasi PMB</h1>
            <p class="mt-1 text-xs md:text-sm text-slate-500">Unggah gambar atau poster beserta judul dan keterangan singkat untuk galeri halaman PMB.</p>
        </div>
        <a href="{{ route('backend.admin.pmb.informasi.index') }}"
           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-semibold transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            <span>Kembali</span>
        </a>
    </div>

    <form action="{{ route('backend.admin.pmb.informasi.store') }}" method="POST" enctype="multipart/form-data"
          x-data="{
              category: @js(old('category', 'Biaya Kuliah')),
              previewUrl: null,
              handleFile(event) {
                  const file = event.target.files[0];
                  if (!file) { this.previewUrl = null; return; }
                  this.previewUrl = URL.createObjectURL(file);
              }
          }">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Left Column: Content Fields -->
            <div class="lg:col-span-7 bg-white rounded-2xl p-5 md:p-7 border border-slate-200 space-y-5">
                <div>
                    <label for="title" class="block text-xs md:text-sm font-bold text-slate-800 mb-1.5">Judul Informasi <span class="text-red-500">*</span></label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" required
                           placeholder="Contoh: Rincian Biaya Kuliah & SPP TA 2026/2027"
                           class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white text-sm text-slate-800 font-medium">
                    @error('title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="category" class="block text-xs md:text-sm font-bold text-slate-800 mb-1.5">Kategori <span class="text-red-500">*</span></label>
                    <input type="text" id="category" name="category" x-model="category" required
                           placeholder="Contoh: Biaya Kuliah"
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white text-sm text-slate-800 font-medium">
                    <div class="mt-2 flex flex-wrap gap-1.5">
                        @foreach($categories as $cat)
                        <button type="button" @click="category = @js($cat)"
                                :class="category === @js($cat) ? 'bg-primary text-white border-primary' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50'"
                                class="px-2.5 py-1 rounded-lg border text-xs font-semibold transition-colors cursor-pointer">
                            {{ $cat }}
                        </button>
                        @endforeach
                    </div>
                    @error('category') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="tahun_akademik" class="block text-xs md:text-sm font-bold text-slate-800 mb-1.5">Tahun Akademik / Periode</label>
                        <input type="text" id="tahun_akademik" name="tahun_akademik" value="{{ old('tahun_akademik', $defaultTahun) }}"
                               placeholder="Contoh: 2026/2027"
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white text-sm text-slate-800 font-medium">
                        @error('tahun_akademik') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="order" class="block text-xs md:text-sm font-bold text-slate-800 mb-1.5">Urutan Tampil</label>
                        <input type="number" id="order" name="order" value="{{ old('order', $nextOrder) }}" min="0" required
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white text-sm text-slate-800 font-medium">
                        <p class="mt-1 text-[11px] text-slate-400">Angka lebih kecil tampil lebih awal.</p>
                        @error('order') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-xs md:text-sm font-bold text-slate-800 mb-1.5">Keterangan / Deskripsi Singkat</label>
                    <textarea id="description" name="description" rows="5"
                              placeholder="Tuliskan ringkasan informasi penting (biaya pendaftaran, rincian SPP, syarat berkas, atau catatan penting lainnya)..."
                              class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white text-sm text-slate-800 leading-relaxed">{{ old('description') }}</textarea>
                    <p class="mt-1 text-[11px] text-slate-400">Ringkasan akan tampil di bawah gambar kartu galeri, dan teks lengkap muncul saat kartu diklik.</p>
                    @error('description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="pt-2">
                    <label class="flex items-start gap-3 p-4 rounded-xl bg-slate-50 border border-slate-200 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                               class="mt-0.5 w-4 h-4 text-primary border-slate-300 rounded focus:ring-primary">
                        <div>
                            <span class="block text-sm font-bold text-slate-800">Aktifkan informasi ini</span>
                            <span class="block text-xs text-slate-500 mt-0.5">Jika aktif, item ini akan tampil di galeri halaman /pmb selama periode PMB sedang dibuka.</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Right Column: Image Upload & Preview -->
            <div class="lg:col-span-5 flex flex-col gap-5">
                <div class="bg-white rounded-2xl p-5 md:p-6 border border-slate-200 flex-1 flex flex-col">
                    <label for="image" class="block text-xs md:text-sm font-bold text-slate-800 mb-3">Gambar / Poster Informasi <span class="text-red-500">*</span></label>

                    <div class="relative aspect-[4/3] rounded-xl bg-slate-100 border-2 border-dashed border-slate-300 overflow-hidden flex items-center justify-center mb-4">
                        <template x-if="previewUrl">
                            <img :src="previewUrl" alt="Preview gambar" class="w-full h-full object-contain bg-slate-900/5">
                        </template>
                        <template x-if="!previewUrl">
                            <div class="text-center p-6">
                                <svg class="w-10 h-10 text-slate-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <p class="text-xs font-semibold text-slate-500">Preview gambar akan tampil di sini</p>
                            </div>
                        </template>
                    </div>

                    <input type="file" id="image" name="image" required accept="image/jpeg,image/png,image/webp"
                           @change="handleFile($event)"
                           class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-primary/10 file:text-primary hover:file:bg-primary/20 cursor-pointer">
                    <p class="mt-2.5 text-[11px] text-slate-400 leading-relaxed">
                        Format JPEG, PNG, atau WEBP (maks. 5 MB). Gambar dapat berupa poster vertikal, persegi, atau lanskap — pengunjung bisa klik kartu untuk melihat gambar penuh dan mengunduhnya.
                    </p>
                    @error('image') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col sm:flex-row gap-3">
                    <button type="submit"
                            class="flex-1 px-6 py-3.5 bg-primary hover:bg-primary-dark text-white rounded-xl font-bold text-sm shadow-sm transition-colors cursor-pointer">
                        Simpan Informasi PMB
                    </button>
                    <a href="{{ route('backend.admin.pmb.informasi.index') }}"
                       class="px-6 py-3.5 bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 rounded-xl font-bold text-sm text-center transition-colors">
                        Batal
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

