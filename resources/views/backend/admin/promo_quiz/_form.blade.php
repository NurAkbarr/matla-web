<div class="p-5 space-y-4">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="md:col-span-2">
            <label for="quiz-title" class="block text-[12px] font-semibold text-[#43524B] mb-1">Judul / Headline Quiz (Opsional)</label>
            <input id="quiz-title" type="text" name="title" value="{{ old('title', $quiz->title) }}" placeholder="Contoh: Sejauh Mana Skill Bahasa Arab Anda?" class="admin-input w-full px-3">
            <p class="mt-1 text-[11.5px] text-[#5F7068]">Tampil besar di banner pembuka quiz. Jika dikosongkan, otomatis dibuatkan judul dinamis dari topik.</p>
            @error('title') <p class="mt-1 text-[11.5px] text-[#B42318]">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="quiz-topic" class="block text-[12px] font-semibold text-[#43524B] mb-1">Topik Quiz (Ketik Manual) <span class="text-[#B42318]">*</span></label>
            <input id="quiz-topic" type="text" name="topic" list="topic-suggestions" value="{{ old('topic', $quiz->topic) }}" required placeholder="Misal: Bahasa Arab, Tauhid, Fiqih, Siroh, Umum..." class="admin-input w-full px-3">
            <datalist id="topic-suggestions">
                @foreach($existingTopics as $t)
                    <option value="{{ $t }}"></option>
                @endforeach
            </datalist>
            <p class="mt-1 text-[11.5px] text-[#5F7068]">Bebas ketik topik apa saja sesuai kebutuhan promosi.</p>
            @error('topic') <p class="mt-1 text-[11.5px] text-[#B42318]">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="quiz-minutes" class="block text-[12px] font-semibold text-[#43524B] mb-1">Estimasi Waktu (Menit) <span class="text-[#B42318]">*</span></label>
            <input id="quiz-minutes" type="number" name="estimated_minutes" value="{{ old('estimated_minutes', $quiz->estimated_minutes ?: 3) }}" min="1" max="120" required class="admin-input w-full px-3 tabular-nums">
            @error('estimated_minutes') <p class="mt-1 text-[11.5px] text-[#B42318]">{{ $message }}</p> @enderror
        </div>

        <div class="md:col-span-2">
            <label for="quiz-tagline" class="block text-[12px] font-semibold text-[#43524B] mb-1">Tagline Promosi Landing Page <span class="text-[#B42318]">*</span></label>
            <input id="quiz-tagline" type="text" name="promo_tagline" value="{{ old('promo_tagline', $quiz->promo_tagline) }}" required placeholder="Contoh: Ingin mengetahui sejauh mana pemahaman Anda? Uji kemampuan lewat 5 soal singkat ini." class="admin-input w-full px-3">
            <p class="mt-1 text-[11.5px] text-[#5F7068]">Tampil di kolom kiri section promosi quiz pada halaman depan.</p>
            @error('promo_tagline') <p class="mt-1 text-[11.5px] text-[#B42318]">{{ $message }}</p> @enderror
        </div>

        <div class="md:col-span-2">
            <label for="quiz-desc" class="block text-[12px] font-semibold text-[#43524B] mb-1">Deskripsi &amp; Info Quiz (Halaman Hasil)</label>
            <textarea id="quiz-desc" name="description" rows="3" placeholder="Penjelasan singkat tentang tujuan quiz dan relevansinya dengan perkuliahan di Matla Islamic Academy..." class="w-full px-3 py-2 rounded-[6px] bg-[#FFFFFF] border border-[#CFD7D2] text-[12.5px] text-[#111915] focus:outline-none focus:border-[#157347]">{{ old('description', $quiz->description) }}</textarea>
            @error('description') <p class="mt-1 text-[11.5px] text-[#B42318]">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="pt-3 border-t border-[#EAEFED] flex flex-col sm:flex-row sm:items-center gap-4">
        <label class="inline-flex items-center gap-2 text-[13px] font-medium text-[#111915] cursor-pointer">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $quiz->is_active ?? true) ? 'checked' : '' }} class="w-4 h-4 accent-[#0B4F30] cursor-pointer">
            <span>Aktifkan Quiz di Publik</span>
        </label>

        <label class="inline-flex items-center gap-2 text-[13px] font-medium text-[#111915] cursor-pointer">
            <input type="checkbox" name="is_featured_home" value="1" {{ old('is_featured_home', $quiz->is_featured_home ?? false) ? 'checked' : '' }} class="w-4 h-4 accent-[#0B4F30] cursor-pointer">
            <span>Tampilkan sebagai Quiz Utama di Landing Page</span>
        </label>
    </div>
</div>
