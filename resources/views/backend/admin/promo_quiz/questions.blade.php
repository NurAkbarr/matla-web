@extends('layouts.backend')

@section('title', 'Kelola Soal - ' . $quiz->title)
@section('breadcrumb', 'Quiz / Kelola Soal')

@section('content')
<div class="space-y-5">
    {{-- Page Header --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
        <div class="min-w-0">
            <div class="flex flex-wrap items-center gap-2 mb-1">
                <span class="ui-badge ui-badge-mhs">{{ $quiz->topic }}</span>
                @if($quiz->is_featured_home)
                    <span class="ui-badge ui-badge-success">Utama Landing Page</span>
                @endif
            </div>
            <h1 class="text-[22px] font-bold text-[#111915] tracking-[-0.02em] leading-tight">{{ $quiz->title }}</h1>
            <p class="mt-1 text-[13px] text-[#5F7068]">Soal urutan #1 otomatis ditampilkan sebagai kartu interaktif di halaman depan jika quiz ini menjadi quiz utama.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a href="{{ route('quiz.show', $quiz->slug) }}" target="_blank" class="admin-btn-secondary">Pratinjau Quiz</a>
            <a href="{{ route('backend.admin.promo-quiz.edit', $quiz) }}" class="admin-btn-secondary">Edit Info Quiz</a>
            <a href="{{ route('backend.admin.promo-quiz.index') }}" class="admin-btn-secondary">&larr; Daftar Quiz</a>
        </div>
    </div>

    @if(session('success'))
        <div class="admin-alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="admin-alert-danger">
            <span>Periksa kembali input soal: {{ $errors->first() }}</span>
        </div>
    @endif

    @if(session('import_errors'))
        <div class="px-4 py-3.5 rounded-[6px] bg-[#FEF2F2] border border-[#F5C2C2] text-[#B42318]">
            <p class="text-[13px] font-semibold">Import Excel gagal. Tidak ada soal yang disimpan:</p>
            <ul class="mt-1.5 list-disc pl-5 space-y-0.5 text-[12.5px]">
                @foreach(session('import_errors') as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Import Soal dari Excel --}}
    <div class="admin-panel overflow-hidden" x-data="{ open: {{ ($questions->isEmpty() || session('import_errors') || $errors->has('excel_file')) ? 'true' : 'false' }}, mode: 'append' }">
        <div class="px-5 py-3.5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="min-w-0">
                <h2 class="text-[14px] font-semibold text-[#111915]">Import Soal dari Excel</h2>
                <p class="text-[12.5px] text-[#5F7068] mt-0.5">Unggah banyak soal sekaligus menggunakan template resmi (<code class="font-mono text-[11.5px]">.xlsx</code>, <code class="font-mono text-[11.5px]">.xls</code>, atau <code class="font-mono text-[11.5px]">.csv</code>, maks 5 MB).</p>
            </div>
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <a href="{{ route('backend.admin.promo-quiz.questions.template') }}" class="admin-btn-secondary h-[34px]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4" />
                    </svg>
                    <span>Download Template (.xlsx)</span>
                </a>
                <button type="button" @click="open = !open" class="admin-btn-primary h-[34px]" x-text="open ? 'Tutup Form' : 'Upload Excel'"></button>
            </div>
        </div>

        <div x-show="open" x-cloak class="px-5 py-4 border-t border-[#EAEFED] bg-[#FAFBFB] space-y-3.5">
            <div class="text-[12px] text-[#43524B]">
                <span class="font-semibold text-[#111915] mr-1.5">Urutan kolom baris 1:</span>
                <div class="mt-1.5 flex flex-wrap gap-1.5">
                    @foreach(['no_urut (opsional)', 'pertanyaan', 'opsi_a', 'opsi_b', 'opsi_c', 'opsi_d', 'kunci_jawaban (A-D)', 'pembahasan'] as $colLabel)
                        <code class="px-2 py-0.5 rounded-[4px] bg-[#FFFFFF] border border-[#DCE2DF] text-[11.5px] font-mono text-[#111915]">{{ $colLabel }}</code>
                    @endforeach
                </div>
            </div>

            <form action="{{ route('backend.admin.promo-quiz.questions.import', $quiz) }}"
                  method="POST"
                  enctype="multipart/form-data"
                  @submit="if (mode === 'replace' && !confirm('Mode ganti akan menghapus seluruh soal yang ada di quiz ini lalu menggantinya dengan isi file Excel. Lanjutkan?')) { $event.preventDefault(); }"
                  class="grid grid-cols-1 md:grid-cols-12 gap-3 md:items-end">
                @csrf
                <div class="md:col-span-6">
                    <label for="excel-file" class="block text-[12px] font-semibold text-[#43524B] mb-1">File Soal (.xlsx / .xls / .csv) <span class="text-[#B42318]">*</span></label>
                    <input id="excel-file"
                           type="file"
                           name="excel_file"
                           accept=".xlsx,.xls,.csv"
                           required
                           class="block w-full text-[12.5px] text-[#43524B] bg-[#FFFFFF] border border-[#CFD7D2] rounded-[6px] file:mr-3 file:py-1.5 file:px-3 file:border-0 file:border-r file:border-[#DCE2DF] file:bg-[#F2F5F3] file:text-[12px] file:font-semibold file:text-[#111915] hover:file:bg-[#EDF7F1] hover:file:text-[#0B4F30] cursor-pointer">
                </div>

                <div class="md:col-span-4">
                    <label for="import-mode" class="block text-[12px] font-semibold text-[#43524B] mb-1">Mode Import</label>
                    <select id="import-mode" name="import_mode" x-model="mode" class="admin-select w-full px-3">
                        <option value="append">Tambahkan ke soal yang ada</option>
                        <option value="replace">Ganti seluruh soal quiz ini</option>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <button type="submit" class="admin-btn-primary w-full h-[34px]">Import Soal</button>
                </div>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-[minmax(0,1fr)_390px] gap-5 items-start">
        {{-- Left: Existing Questions List --}}
        <div class="admin-panel divide-y divide-[#EAEFED] overflow-hidden">
            <div class="px-5 py-3.5 border-b border-[#EAEFED] flex items-center justify-between">
                <h2 class="text-[14px] font-semibold text-[#111915]">Daftar Soal</h2>
                <span class="ui-badge ui-badge-neutral tabular-nums">{{ $questions->count() }} soal</span>
            </div>

            @forelse($questions as $q)
            <div class="p-5" x-data="{ editing: false }">
                {{-- Read View --}}
                <div x-show="!editing">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono text-[12px] font-bold text-[#0B4F30] bg-[#ECF7F0] border border-[#B7DEC6] px-2 py-0.5 rounded-[4px]">
                                #{{ $q->sort_order }}
                            </span>
                            @if($loop->first)
                                <span class="ui-badge ui-badge-warning">Tampil di Landing Page</span>
                            @endif
                            <span class="ui-badge ui-badge-success">Kunci: {{ strtoupper($q->correct_option) }}</span>
                        </div>

                        <div class="flex items-center gap-1.5 shrink-0">
                            <button type="button" @click="editing = true" class="admin-btn-secondary h-7 px-2.5 text-[12px]">Edit</button>
                            <form action="{{ route('backend.admin.promo-quiz.questions.destroy', [$quiz, $q]) }}" method="POST" onsubmit="return confirm('Hapus soal #{{ $q->sort_order }}?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="admin-icon-btn is-danger w-7 h-7" title="Hapus soal">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                </button>
                            </form>
                        </div>
                    </div>

                    <p class="mt-3 text-[13.5px] font-semibold text-[#111915] leading-relaxed whitespace-pre-line">{{ $q->question_text }}</p>

                    <div class="mt-3 grid grid-cols-1 sm:grid-cols-2 gap-2 text-[12.5px]">
                        @foreach($q->publicOptions() as $optKey => $optVal)
                            <div class="px-3 py-2 rounded-[6px] border {{ $optKey === strtolower($q->correct_option) ? 'bg-[#ECF7F0] border-[#86C9A1] text-[#0B4F30] font-semibold' : 'bg-[#FAFBFB] border-[#EAEFED] text-[#43524B]' }}">
                                <span class="font-bold mr-1.5">{{ strtoupper($optKey) }}.</span>{{ $optVal }}
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-3 px-3.5 py-2.5 rounded-[6px] bg-[#FAF8F3] border border-[#E8E2D5] text-[12.5px] text-[#43524B]">
                        <strong class="text-[#0B4F30]">Pembahasan:</strong> {{ $q->explanation }}
                    </div>
                </div>

                {{-- Inline Edit Form --}}
                <form x-show="editing" x-cloak action="{{ route('backend.admin.promo-quiz.questions.update', [$quiz, $q]) }}" method="POST" class="space-y-3">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                        <div class="sm:col-span-3">
                            <label class="block text-[12px] font-semibold text-[#43524B] mb-1">Pertanyaan</label>
                            <textarea name="question_text" rows="2" required class="w-full px-3 py-2 rounded-[6px] bg-[#FFFFFF] border border-[#CFD7D2] text-[12.5px] text-[#111915] focus:outline-none focus:border-[#157347]">{{ $q->question_text }}</textarea>
                        </div>
                        <div>
                            <label class="block text-[12px] font-semibold text-[#43524B] mb-1">Urutan</label>
                            <input type="number" name="sort_order" value="{{ $q->sort_order }}" min="1" required class="admin-input w-full px-3 tabular-nums">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <div>
                            <label class="block text-[11.5px] font-semibold text-[#43524B] mb-1">Opsi A</label>
                            <input type="text" name="option_a" value="{{ $q->option_a }}" required class="admin-input w-full px-3">
                        </div>
                        <div>
                            <label class="block text-[11.5px] font-semibold text-[#43524B] mb-1">Opsi B</label>
                            <input type="text" name="option_b" value="{{ $q->option_b }}" required class="admin-input w-full px-3">
                        </div>
                        <div>
                            <label class="block text-[11.5px] font-semibold text-[#43524B] mb-1">Opsi C</label>
                            <input type="text" name="option_c" value="{{ $q->option_c }}" required class="admin-input w-full px-3">
                        </div>
                        <div>
                            <label class="block text-[11.5px] font-semibold text-[#43524B] mb-1">Opsi D</label>
                            <input type="text" name="option_d" value="{{ $q->option_d }}" required class="admin-input w-full px-3">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                        <div>
                            <label class="block text-[12px] font-semibold text-[#43524B] mb-1">Kunci Jawaban</label>
                            <select name="correct_option" required class="admin-select w-full px-3">
                                @foreach(['a' => 'A', 'b' => 'B', 'c' => 'C', 'd' => 'D'] as $k => $lbl)
                                    <option value="{{ $k }}" {{ strtolower($q->correct_option) === $k ? 'selected' : '' }}>Opsi {{ $lbl }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="sm:col-span-3">
                            <label class="block text-[12px] font-semibold text-[#43524B] mb-1">Pembahasan</label>
                            <textarea name="explanation" rows="2" required class="w-full px-3 py-2 rounded-[6px] bg-[#FFFFFF] border border-[#CFD7D2] text-[12.5px] text-[#111915] focus:outline-none focus:border-[#157347]">{{ $q->explanation }}</textarea>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2">
                        <button type="button" @click="editing = false" class="admin-btn-secondary h-8">Batal</button>
                        <button type="submit" class="admin-btn-primary h-8">Simpan Soal</button>
                    </div>
                </form>
            </div>
            @empty
            <div class="py-12 px-5 text-center text-[13px] text-[#5F7068]">
                Belum ada soal pada quiz ini. Tambahkan minimal 1 soal menggunakan formulir di sebelah kanan.
            </div>
            @endforelse
        </div>

        {{-- Right: Add New Question Form --}}
        <form action="{{ route('backend.admin.promo-quiz.questions.store', $quiz) }}" method="POST" class="admin-panel overflow-hidden xl:sticky xl:top-6">
            @csrf
            <div class="px-5 py-3.5 border-b border-[#EAEFED]">
                <h2 class="text-[14px] font-semibold text-[#111915]">Tambah Soal Baru</h2>
            </div>

            <div class="p-5 space-y-3.5">
                <div>
                    <label for="new-question" class="block text-[12px] font-semibold text-[#43524B] mb-1">Teks Pertanyaan <span class="text-[#B42318]">*</span></label>
                    <textarea id="new-question" name="question_text" rows="3" required placeholder="Tulis pertanyaan soal di sini..." class="w-full px-3 py-2 rounded-[6px] bg-[#FFFFFF] border border-[#CFD7D2] text-[12.5px] text-[#111915] focus:outline-none focus:border-[#157347]">{{ old('question_text') }}</textarea>
                </div>

                <div class="space-y-2.5">
                    <div>
                        <label for="opt-a" class="block text-[11.5px] font-semibold text-[#43524B] mb-1">Pilihan A <span class="text-[#B42318]">*</span></label>
                        <input id="opt-a" type="text" name="option_a" value="{{ old('option_a') }}" required class="admin-input w-full px-3">
                    </div>
                    <div>
                        <label for="opt-b" class="block text-[11.5px] font-semibold text-[#43524B] mb-1">Pilihan B <span class="text-[#B42318]">*</span></label>
                        <input id="opt-b" type="text" name="option_b" value="{{ old('option_b') }}" required class="admin-input w-full px-3">
                    </div>
                    <div>
                        <label for="opt-c" class="block text-[11.5px] font-semibold text-[#43524B] mb-1">Pilihan C <span class="text-[#B42318]">*</span></label>
                        <input id="opt-c" type="text" name="option_c" value="{{ old('option_c') }}" required class="admin-input w-full px-3">
                    </div>
                    <div>
                        <label for="opt-d" class="block text-[11.5px] font-semibold text-[#43524B] mb-1">Pilihan D <span class="text-[#B42318]">*</span></label>
                        <input id="opt-d" type="text" name="option_d" value="{{ old('option_d') }}" required class="admin-input w-full px-3">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="new-correct" class="block text-[12px] font-semibold text-[#43524B] mb-1">Kunci Jawaban <span class="text-[#B42318]">*</span></label>
                        <select id="new-correct" name="correct_option" required class="admin-select w-full px-3">
                            <option value="a" {{ old('correct_option') === 'a' ? 'selected' : '' }}>Opsi A</option>
                            <option value="b" {{ old('correct_option') === 'b' ? 'selected' : '' }}>Opsi B</option>
                            <option value="c" {{ old('correct_option') === 'c' ? 'selected' : '' }}>Opsi C</option>
                            <option value="d" {{ old('correct_option') === 'd' ? 'selected' : '' }}>Opsi D</option>
                        </select>
                    </div>
                    <div>
                        <label for="new-order" class="block text-[12px] font-semibold text-[#43524B] mb-1">Nomor Urut</label>
                        <input id="new-order" type="number" name="sort_order" value="{{ old('sort_order', $nextOrder) }}" min="1" required class="admin-input w-full px-3 tabular-nums">
                    </div>
                </div>

                <div>
                    <label for="new-explanation" class="block text-[12px] font-semibold text-[#43524B] mb-1">Pembahasan <span class="text-[#B42318]">*</span></label>
                    <textarea id="new-explanation" name="explanation" rows="3" required placeholder="Jelaskan alasan jawaban yang benar agar edukatif bagi peserta..." class="w-full px-3 py-2 rounded-[6px] bg-[#FFFFFF] border border-[#CFD7D2] text-[12.5px] text-[#111915] focus:outline-none focus:border-[#157347]">{{ old('explanation') }}</textarea>
                </div>

                <button type="submit" class="admin-btn-primary w-full">Tambah Soal</button>
            </div>
        </form>
    </div>
</div>
@endsection
