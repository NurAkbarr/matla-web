<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('promo_quizzes')) {
            Schema::create('promo_quizzes', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->string('topic', 100);
                $table->string('promo_tagline', 255);
                $table->text('description')->nullable();
                $table->unsignedSmallInteger('estimated_minutes')->default(3);
                $table->boolean('is_active')->default(true);
                $table->boolean('is_featured_home')->default(false);
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();

                $table->index(['is_active', 'is_featured_home']);
            });
        }

        if (!Schema::hasTable('promo_quiz_questions')) {
            Schema::create('promo_quiz_questions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('promo_quiz_id')->constrained('promo_quizzes')->cascadeOnDelete();
                $table->text('question_text');
                $table->string('option_a', 500);
                $table->string('option_b', 500);
                $table->string('option_c', 500);
                $table->string('option_d', 500);
                $table->enum('correct_option', ['a', 'b', 'c', 'd']);
                $table->text('explanation');
                $table->unsignedInteger('sort_order')->default(1);
                $table->timestamps();

                $table->index(['promo_quiz_id', 'sort_order']);
            });
        }

        if (!Schema::hasTable('promo_quiz_attempts')) {
            Schema::create('promo_quiz_attempts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('promo_quiz_id')->constrained('promo_quizzes')->cascadeOnDelete();
                $table->string('result_token', 64)->unique();
                $table->unsignedTinyInteger('score');
                $table->string('predicate', 50);
                $table->unsignedSmallInteger('correct_count');
                $table->unsignedSmallInteger('total_questions');
                $table->unsignedInteger('duration_seconds')->default(0);
                $table->json('answers_json')->nullable();
                $table->string('ip_hash', 64)->nullable();
                $table->string('session_id', 100)->nullable();
                $table->timestamp('completed_at')->nullable();
                $table->timestamps();

                $table->index(['promo_quiz_id', 'completed_at']);
                $table->index(['promo_quiz_id', 'session_id']);
            });
        }

        // Seed 1 contoh quiz promosi aktif jika tabel masih kosong (agar langsung siap di cPanel tanpa terminal)
        if (Schema::hasTable('promo_quizzes') && DB::table('promo_quizzes')->count() === 0) {
            $now = now();
            $quizId = DB::table('promo_quizzes')->insertGetId([
                'title' => 'Uji Pemahaman Dasar Bahasa Arab & Ilmu Syar\'i',
                'slug' => 'uji-pemahaman-bahasa-arab-ilmu-syari',
                'topic' => 'Bahasa Arab & Ilmu Syar\'i',
                'promo_tagline' => 'Ingin mengetahui sejauh mana pemahaman dasar Anda? Uji kemampuan lewat 5 soal singkat ini dan lihat pembahasan lengkapnya.',
                'description' => 'Quiz singkat ini dirancang untuk membantu Anda mengukur pemahaman dasar Bahasa Arab dan ilmu keislaman sebagai gambaran awal sebelum mengikuti perkuliahan di Matla Islamic Academy.',
                'estimated_minutes' => 3,
                'is_active' => true,
                'is_featured_home' => true,
                'created_by' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('promo_quiz_questions')->insert([
                [
                    'promo_quiz_id' => $quizId,
                    'question_text' => 'Dalam ilmu Nahwu dasar, pembagian kata (الكَلِمَة) dalam Bahasa Arab terbagi menjadi tiga jenis utama, yaitu...',
                    'option_a' => 'Isim, Fi\'il, dan Harf',
                    'option_b' => 'Mubtada\', Khabar, dan Fa\'il',
                    'option_c' => 'Madhi, Mudhari\', dan Amr',
                    'option_d' => 'Marfu\', Manshub, dan Majrur',
                    'correct_option' => 'a',
                    'explanation' => 'Menurut kaidah dasar ilmu Nahwu (seperti dalam Matan Al-Ajurrumiyah), Al-Kalimah (kata) dalam Bahasa Arab terbagi menjadi tiga: Isim (kata benda/sifat), Fi\'il (kata kerja), dan Harf (kata penghubung/partikel).',
                    'sort_order' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'promo_quiz_id' => $quizId,
                    'question_text' => 'Manakah dari kata berikut ini yang termasuk Fi\'il Madhi (kata kerja lampau) dengan arti "telah menulis"?',
                    'option_a' => 'يَكْتُبُ (Yaktubu)',
                    'option_b' => 'كَتَبَ (Kataba)',
                    'option_c' => 'اُكْتُبْ (Uktub)',
                    'option_d' => 'كَاتِبٌ (Katibun)',
                    'correct_option' => 'b',
                    'explanation' => 'كَتَبَ (Kataba) adalah Fi\'il Madhi yang menunjukkan perbuatan di masa lampau ("dia laki-laki telah menulis"). Sedangkan يَكْتُبُ adalah Fi\'il Mudhari\', اُكْتُبْ adalah Fi\'il Amr, dan كَاتِبٌ adalah Isim Fa\'il.',
                    'sort_order' => 2,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'promo_quiz_id' => $quizId,
                    'question_text' => 'Dalam pembagian Tauhid menurut ulama Ahlus Sunnah, mengesakan Allah dalam segala bentuk ibadah seperti doa, shalat, dan tawakal disebut...',
                    'option_a' => 'Tauhid Rububiyah',
                    'option_b' => 'Tauhid Uluhiyah',
                    'option_c' => 'Tauhid Asma\' wa Shifat',
                    'option_d' => 'Tauhid Mulkiyah',
                    'correct_option' => 'b',
                    'explanation' => 'Tauhid Uluhiyah (atau Tauhid Ibadah) adalah mengesakan Allah dalam seluruh amal ibadah hamba. Inilah inti dakwah seluruh para nabi dan rasul sebagaimana dijelaskan dalam QS. An-Nahl ayat 36.',
                    'sort_order' => 3,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'promo_quiz_id' => $quizId,
                    'question_text' => 'Dua syarat utama agar suatu amal ibadah diterima oleh Allah Ta\'ala menurut Al-Qur\'an dan As-Sunnah adalah...',
                    'option_a' => 'Dilakukan berjamaah dan di masjid',
                    'option_b' => 'Memiliki hafalan panjang dan suara merdu',
                    'option_c' => 'Ikhlas karena Allah dan Mutaba\'ah (sesuai tuntunan Rasulullah ﷺ)',
                    'option_d' => 'Dilakukan secara sembunyi-sembunyi dan terus-menerus',
                    'correct_option' => 'c',
                    'explanation' => 'Para ulama sepakat bahwa diterimanya amal ibadah bergantung pada dua syarat: Ikhlas semata-mata mengharap wajah Allah (QS. Al-Bayyinah: 5) dan Mutaba\'ah yakni mengikuti tuntunan Nabi Muhammad ﷺ (HR. Bukhari & Muslim).',
                    'sort_order' => 4,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'promo_quiz_id' => $quizId,
                    'question_text' => 'Susunan kalimat Bahasa Arab "الطَّالِبُ مُجْتَهِدٌ" (At-Thalibu Mujtahidun) yang diawali oleh Isim disebut dengan...',
                    'option_a' => 'Jumlah Fi\'liyah',
                    'option_b' => 'Jumlah Ismiyah',
                    'option_c' => 'Idhafah',
                    'option_d' => 'Jar wa Majrur',
                    'correct_option' => 'b',
                    'explanation' => 'Kalimat yang diawali oleh Isim (seperti الطَّالِبُ sebagai Mubtada\' dan مُجْتَهِدٌ sebagai Khabar) disebut Jumlah Ismiyah. Adapun kalimat yang diawali kata kerja (Fi\'il) disebut Jumlah Fi\'liyah.',
                    'sort_order' => 5,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('promo_quiz_attempts');
        Schema::dropIfExists('promo_quiz_questions');
        Schema::dropIfExists('promo_quizzes');
    }
};
