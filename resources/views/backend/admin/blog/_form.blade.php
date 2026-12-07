@php
    $isEdit = isset($post);
    $initialContent = old('content', $isEdit ? $post->content : '');
    $initialThumbnail = $isEdit ? $post->thumbnail_url : null;
@endphp

@if($errors->any())
<div class="mb-6 p-4 rounded-xl bg-red-50 dark:bg-red-950/40 border border-red-200 dark:border-red-900 text-red-700 dark:text-red-300 text-sm">
    <p class="font-bold mb-1">Periksa kembali isian formulir:</p>
    <ul class="list-disc pl-5 space-y-0.5 text-xs">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div
    class="grid grid-cols-1 lg:grid-cols-12 gap-6"
    x-data="{
        previewUrl: @js($initialThumbnail),
        removeThumb: false,
        handleFile(event) {
            const file = event.target.files[0];
            if (file) {
                this.previewUrl = URL.createObjectURL(file);
                this.removeThumb = false;
            }
        },
        clearThumb() {
            this.previewUrl = null;
            this.removeThumb = true;
            if (this.$refs.thumbInput) this.$refs.thumbInput.value = '';
        },
        insertTag(openTag, closeTag, placeholder) {
            const el = this.$refs.contentArea;
            if (!el) return;
            const start = el.selectionStart;
            const end = el.selectionEnd;
            const selected = el.value.substring(start, end) || placeholder;
            const replacement = openTag + selected + closeTag;
            el.value = el.value.substring(0, start) + replacement + el.value.substring(end);
            el.focus();
            el.selectionStart = start + openTag.length;
            el.selectionEnd = start + openTag.length + selected.length;
        },
        insertLink() {
            const url = prompt('Masukkan URL tautan (contoh: https://matla.id):', 'https://');
            if (!url) return;
            this.insertTag('<a href=&quot;' + url.replace(/&quot;/g, '') + '&quot; target=&quot;_blank&quot; rel=&quot;noopener noreferrer&quot;>', '</a>', 'teks tautan');
        }
    }"
>
    <!-- Left Column: Main Editorial Content (8 cols) -->
    <div class="lg:col-span-8 space-y-6">
        <div class="bg-[var(--surface)] border border-[var(--border)] rounded-2xl p-5 sm:p-6 space-y-5">
            <div>
                <label for="blog-title" class="block text-xs font-bold text-[var(--text-heading)] mb-2">Judul Postingan <span class="text-red-600">*</span></label>
                <input
                    id="blog-title"
                    type="text"
                    name="title"
                    required
                    value="{{ old('title', $isEdit ? $post->title : '') }}"
                    placeholder="Contoh: Panduan Adab Menuntut Ilmu di Era Digital"
                    class="w-full px-4 py-3 rounded-xl bg-[var(--bg-page)] border border-[var(--border)] text-sm font-semibold text-[var(--text-heading)] placeholder:text-[var(--text-muted)] focus:bg-[var(--surface)] focus:border-[var(--primary-500)] transition-colors"
                >
            </div>

            <div>
                <label for="blog-excerpt" class="block text-xs font-bold text-[var(--text-heading)] mb-2">Ringkasan Singkat (Opsional)</label>
                <textarea
                    id="blog-excerpt"
                    name="excerpt"
                    rows="2"
                    maxlength="500"
                    placeholder="Ringkasan 1-2 kalimat yang tampil di kartu halaman Blog. Jika dikosongkan, sistem akan mengambil otomatis dari paragraf awal."
                    class="w-full px-4 py-3 rounded-xl bg-[var(--bg-page)] border border-[var(--border)] text-sm text-[var(--text-body)] placeholder:text-[var(--text-muted)] focus:bg-[var(--surface)] focus:border-[var(--primary-500)] transition-colors"
                >{{ old('excerpt', $isEdit ? $post->excerpt : '') }}</textarea>
            </div>

            <div>
                <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                    <label for="blog-content" class="block text-xs font-bold text-[var(--text-heading)]">Isi Konten / Deskripsi Karya <span class="text-red-600">*</span></label>
                    <div class="flex flex-wrap items-center gap-1" role="toolbar" aria-label="Alat format teks">
                        <button type="button" @click="insertTag('<strong>', '</strong>', 'teks tebal')" class="px-2.5 py-1 rounded-lg border border-[var(--border)] bg-[var(--bg-page)] hover:bg-[var(--primary-50)] text-xs font-extrabold text-[var(--text-heading)] cursor-pointer" title="Tebal">B</button>
                        <button type="button" @click="insertTag('<em>', '</em>', 'teks miring')" class="px-2.5 py-1 rounded-lg border border-[var(--border)] bg-[var(--bg-page)] hover:bg-[var(--primary-50)] text-xs italic font-semibold text-[var(--text-heading)] cursor-pointer" title="Miring">I</button>
                        <button type="button" @click="insertTag('\n<h2>', '</h2>\n', 'Subjudul Bagian')" class="px-2.5 py-1 rounded-lg border border-[var(--border)] bg-[var(--bg-page)] hover:bg-[var(--primary-50)] text-xs font-bold text-[var(--text-heading)] cursor-pointer" title="Subjudul H2">H2</button>
                        <button type="button" @click="insertTag('\n<h3>', '</h3>\n', 'Subjudul Kecil')" class="px-2.5 py-1 rounded-lg border border-[var(--border)] bg-[var(--bg-page)] hover:bg-[var(--primary-50)] text-xs font-bold text-[var(--text-heading)] cursor-pointer" title="Subjudul H3">H3</button>
                        <button type="button" @click="insertTag('\n<ul>\n  <li>', '</li>\n</ul>\n', 'Poin pertama')" class="px-2.5 py-1 rounded-lg border border-[var(--border)] bg-[var(--bg-page)] hover:bg-[var(--primary-50)] text-xs font-semibold text-[var(--text-heading)] cursor-pointer" title="Daftar Poin">List</button>
                        <button type="button" @click="insertTag('\n<blockquote>', '</blockquote>\n', 'Kutipan penting')" class="px-2.5 py-1 rounded-lg border border-[var(--border)] bg-[var(--bg-page)] hover:bg-[var(--primary-50)] text-xs font-semibold text-[var(--text-heading)] cursor-pointer" title="Kutipan">Kutipan</button>
                        <button type="button" @click="insertLink()" class="px-2.5 py-1 rounded-lg border border-[var(--border)] bg-[var(--bg-page)] hover:bg-[var(--primary-50)] text-xs font-semibold text-[var(--text-heading)] cursor-pointer" title="Sisipkan Tautan">Link</button>
                    </div>
                </div>
                <textarea
                    id="blog-content"
                    x-ref="contentArea"
                    name="content"
                    rows="14"
                    required
                    placeholder="Tulis artikel, resensi karya dosen/mahasiswa, atau cerita dokumentasi galeri di sini. Anda dapat memisahkan paragraf dengan baris kosong atau menggunakan tombol format di atas."
                    class="w-full px-4 py-3.5 rounded-xl bg-[var(--bg-page)] border border-[var(--border)] text-sm text-[var(--text-heading)] leading-relaxed placeholder:text-[var(--text-muted)] focus:bg-[var(--surface)] focus:border-[var(--primary-500)] transition-colors font-sans"
                >{{ $initialContent }}</textarea>
                <p class="mt-2 text-xs text-[var(--text-muted)]">
                    Mendukung paragraf biasa maupun tag format dasar (`&lt;h2&gt;`, `&lt;strong&gt;`, `&lt;ul&gt;`, `&lt;blockquote&gt;`, `&lt;a&gt;`).
                </p>
            </div>
        </div>
    </div>

    <!-- Right Column: Metadata, Category, Thumbnail & Publish Controls (4 cols) -->
    <div class="lg:col-span-4 space-y-6">
        <!-- Category & Metadata -->
        <div class="bg-[var(--surface)] border border-[var(--border)] rounded-2xl p-5 space-y-4">
            <h2 class="text-sm font-extrabold text-[var(--text-heading)] border-b border-[var(--border)] pb-3">Pengaturan Postingan</h2>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="blog-category" class="text-xs font-bold text-[var(--text-heading)]">Kategori <span class="text-red-600">*</span></label>
                    <a href="{{ route('backend.admin.blog.categories.index') }}" class="text-[11px] font-semibold text-[var(--primary-500)] hover:underline">Kelola Kategori</a>
                </div>
                <select
                    id="blog-category"
                    name="blog_category_id"
                    required
                    class="w-full px-3.5 py-2.5 rounded-xl bg-[var(--bg-page)] border border-[var(--border)] text-sm font-semibold text-[var(--text-heading)] focus:bg-[var(--surface)] focus:border-[var(--primary-500)] cursor-pointer"
                >
                    <option value="">Pilih Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ (string) old('blog_category_id', $isEdit ? $post->blog_category_id : '') === (string) $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="blog-author" class="block text-xs font-bold text-[var(--text-heading)] mb-1.5">Penulis / Kreator <span class="text-red-600">*</span></label>
                <input
                    id="blog-author"
                    type="text"
                    name="author_name"
                    required
                    value="{{ old('author_name', $isEdit ? $post->author_name : (Auth::user()->name ?? 'Redaksi MATLA')) }}"
                    placeholder="Contoh: Ust. Ahmad / Mahasiswa PAI"
                    class="w-full px-3.5 py-2.5 rounded-xl bg-[var(--bg-page)] border border-[var(--border)] text-sm font-medium text-[var(--text-heading)] focus:bg-[var(--surface)] focus:border-[var(--primary-500)]"
                >
            </div>

            <div>
                <label for="blog-external-link" class="block text-xs font-bold text-[var(--text-heading)] mb-1.5">Tautan Karya / Sumber (Opsional)</label>
                <input
                    id="blog-external-link"
                    type="url"
                    name="external_link"
                    value="{{ old('external_link', $isEdit ? $post->external_link : '') }}"
                    placeholder="https://contoh-proyek-atau-jurnal.com"
                    class="w-full px-3.5 py-2.5 rounded-xl bg-[var(--bg-page)] border border-[var(--border)] text-sm text-[var(--text-heading)] placeholder:text-[var(--text-muted)] focus:bg-[var(--surface)] focus:border-[var(--primary-500)]"
                >
                <p class="mt-1 text-[11px] text-[var(--text-muted)]">Cocok untuk link jurnal dosen, portofolio/demo karya mahasiswa, atau album foto.</p>
            </div>

            <div>
                <label for="blog-published-at" class="block text-xs font-bold text-[var(--text-heading)] mb-1.5">Tanggal Publikasi</label>
                <input
                    id="blog-published-at"
                    type="datetime-local"
                    name="published_at"
                    value="{{ old('published_at', $isEdit && $post->published_at ? $post->published_at->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}"
                    class="w-full px-3.5 py-2.5 rounded-xl bg-[var(--bg-page)] border border-[var(--border)] text-sm text-[var(--text-heading)] focus:bg-[var(--surface)] focus:border-[var(--primary-500)]"
                >
            </div>

            <div class="pt-2 space-y-3 border-t border-[var(--border)]">
                <label class="flex items-start gap-3 cursor-pointer">
                    <input
                        type="checkbox"
                        name="is_published"
                        value="1"
                        {{ old('is_published', $isEdit ? $post->is_published : true) ? 'checked' : '' }}
                        class="mt-0.5 w-4 h-4 rounded border-[var(--border)] text-[var(--primary-500)] cursor-pointer"
                    >
                    <span class="text-xs leading-snug">
                        <strong class="block text-[var(--text-heading)]">Publikasikan sekarang</strong>
                        <span class="text-[var(--text-muted)]">Hilangkan centang untuk menyimpan sebagai draft.</span>
                    </span>
                </label>

                <label class="flex items-start gap-3 cursor-pointer">
                    <input
                        type="checkbox"
                        name="is_featured"
                        value="1"
                        {{ old('is_featured', $isEdit ? $post->is_featured : false) ? 'checked' : '' }}
                        class="mt-0.5 w-4 h-4 rounded border-[var(--border)] text-[var(--primary-500)] cursor-pointer"
                    >
                    <span class="text-xs leading-snug">
                        <strong class="block text-[var(--text-heading)]">Jadikan Sorotan Utama</strong>
                        <span class="text-[var(--text-muted)]">Tampil sebagai kartu utama besar di bagian atas halaman Blog.</span>
                    </span>
                </label>
            </div>
        </div>

        <!-- Thumbnail Upload -->
        <div class="bg-[var(--surface)] border border-[var(--border)] rounded-2xl p-5 space-y-3">
            <label for="blog-thumbnail" class="block text-sm font-extrabold text-[var(--text-heading)]">Gambar Sampul / Foto Galeri</label>
            <input type="hidden" name="remove_thumbnail" :value="removeThumb ? '1' : ''">
            <input
                id="blog-thumbnail"
                x-ref="thumbInput"
                type="file"
                name="thumbnail"
                accept="image/jpeg,image/png,image/jpg,image/webp"
                @change="handleFile($event)"
                class="sr-only"
            >

            <div
                @click="$refs.thumbInput.click()"
                @keydown.enter.prevent="$refs.thumbInput.click()"
                @keydown.space.prevent="$refs.thumbInput.click()"
                tabindex="0"
                role="button"
                aria-label="Pilih gambar sampul"
                class="relative aspect-[16/10] w-full rounded-xl border-2 border-dashed border-[var(--border)] hover:border-[var(--primary-500)] bg-[var(--bg-page)] overflow-hidden flex flex-col items-center justify-center p-4 text-center cursor-pointer transition-colors"
            >
                <template x-if="!previewUrl">
                    <div class="space-y-1.5">
                        <svg class="w-8 h-8 mx-auto text-[var(--text-muted)]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p class="text-xs font-bold text-[var(--text-heading)]">Klik untuk pilih gambar</p>
                        <p class="text-[11px] text-[var(--text-muted)]">JPG, PNG, WEBP · Maks. 5 MB (rasio 16:10)</p>
                    </div>
                </template>
                <template x-if="previewUrl">
                    <img :src="previewUrl" alt="Pratinjau gambar sampul" class="w-full h-full object-cover">
                </template>
            </div>

            <div x-show="previewUrl" x-cloak class="flex items-center justify-between gap-2 pt-1">
                <button type="button" @click="$refs.thumbInput.click()" class="text-xs font-bold text-[var(--primary-500)] hover:underline cursor-pointer">Ganti Gambar</button>
                <button type="button" @click="clearThumb()" class="text-xs font-bold text-red-600 hover:underline cursor-pointer">Hapus Gambar</button>
            </div>
        </div>

        <!-- Submit Actions -->
        <div class="flex flex-col sm:flex-row lg:flex-col gap-2.5">
            <button
                type="submit"
                class="w-full min-h-[46px] px-5 py-3 rounded-xl bg-[var(--primary-500)] hover:bg-[var(--primary-600)] text-white font-bold text-sm transition-colors cursor-pointer"
            >
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Postingan' }}
            </button>
            <a
                href="{{ route('backend.admin.blog.index') }}"
                class="w-full min-h-[46px] px-5 py-3 rounded-xl bg-[var(--surface)] border border-[var(--border)] hover:bg-[var(--bg-page)] text-[var(--text-heading)] font-bold text-sm text-center flex items-center justify-center transition-colors"
            >
                Batal
            </a>
        </div>
    </div>
</div>

