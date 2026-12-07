<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use Illuminate\Database\Seeder;

class BlogInitialArticleSeeder extends Seeder
{
    public function run(): void
    {
        $category = BlogCategory::firstOrCreate(
            ['slug' => 'artikel'],
            [
                'name' => 'Artikel',
                'description' => 'Artikel keislaman, panduan kuliah, dan kabar kegiatan resmi Matla Islamic University.',
                'order' => 1,
                'is_active' => true,
            ]
        );

        $slug = 'pemanfaatan-ai-untuk-dakwah-di-era-digital';

        $content = <<<'HTML'
<p>Kecerdasan buatan atau <em>Artificial Intelligence</em> (AI) kini hadir hampir di setiap gawai yang kita pegang setiap hari. Mulai dari mesin pencari, penerjemah bahasa, penyunting video, hingga asisten penulisan. Bagi para pendakwah, pendidik, dan mahasiswa Islam, kehadiran teknologi ini memunculkan satu pertanyaan penting: bagaimana cara memanfaatkan AI untuk memperluas syiar Islam tanpa mengorbankan keaslian ilmu dan adab?</p>

<p>Dalam tradisi keilmuan Islam, sarana dakwah (<em>wasilah</em>) bersifat fleksibel selama tidak menyelisihi prinsip syariat. Al-Qur'an memerintahkan agar dakwah disampaikan dengan <em>hikmah</em> dan <em>mau'izhah hasanah</em> (QS. An-Nahl: 125). Di tengah masyarakat yang banyak menghabiskan waktunya di layar ponsel, pemanfaatan perangkat AI yang terarah dapat membantu pesan kebaikan hadir lebih rapi, cepat, dan mudah dipahami lintas usia.</p>

<h2>1. Peluang Nyata AI dalam Aktivitas Dakwah</h2>

<p>Berdasarkan berbagai kajian akademik mengenai dakwah digital, teknologi AI menawarkan sejumlah manfaat praktis yang sangat membantu tim dakwah maupun lembaga pendidikan Islam (Waseu, 2025; Ramadhani dkk., 2026):</p>

<ul>
  <li><strong>Produksi dan alih format konten lebih efisien:</strong> Rekaman kajian berdurasi satu jam kini dapat ditranskripsi secara otomatis menjadi teks ringkas, artikel bacaan, atau potongan video pendek bersubtitel sehingga dapat menjangkau audiens yang sibuk bekerja maupun ibu rumah tangga.</li>
  <li><strong>Akses terjemahan dan literasi bahasa:</strong> Alat bantu bahasa berbasis AI mempermudah penerjemahan teks dakwah dasar ke berbagai bahasa serta membantu penuntut ilmu pemula memahami kosa kata Arab sebagai alat bantu awal, sebelum mendalami kitab langsung bersama guru.</li>
  <li><strong>Desain visual dan media edukasi yang ramah awam:</strong> Dai dan pengelola masjid yang tidak memiliki tim desain besar kini terbantu menyusun infografis jadwal kajian, poster pengingat ibadah, hingga materi presentasi yang lebih tertata.</li>
  <li><strong>Personalisasi pengingat kebaikan:</strong> Aplikasi Islami modern dapat membantu pengguna menjaga rutinitas harian seperti jadwal shalat, target tilawah, dan pengingat kajian sesuai waktu luang masing-masing.</li>
</ul>

<h2>2. Batasan Syar'i dan Risiko yang Wajib Diwaspadai</h2>

<p>Meski menawarkan banyak kemudahan, AI tetaplah perangkat komputasi berbasis probabilitas data, bukan ahli ilmu yang memiliki takwa, pemahaman fikih mendalam, ataupun sanad keilmuan. Sejumlah peneliti mengingatkan adanya risiko serius apabila AI diperlakukan sebagai rujukan utama agama tanpa pengawasan manusia (Syukur &amp; Aridan, 2025).</p>

<blockquote>AI sangat membantu sebagai asisten teknis produksi dakwah, tetapi AI tidak boleh menggantikan peran ulama, ustadz, dan rujukan kitab mu'tabar sebagai sumber otoritas hukum syar'i.</blockquote>

<p>Setidaknya ada empat risiko utama yang perlu diantisipasi oleh setiap pegiat dakwah digital:</p>

<ol>
  <li><strong>Halusinasi dalil (ayat dan hadits keliru):</strong> Model bahasa AI kerap mengarang nomor ayat, salah menuliskan harakat Al-Qur'an, atau mencampuradukkan redaksi dan derajat hadits yang sebenarnya lemah maupun palsu.</li>
  <li><strong>Fatwa tanpa konteks fikih:</strong> Jawaban hukum Islam menuntut pemahaman mendalam terhadap kondisi penanya (<em>fiqhul waqi'</em>) serta kaidah ushul fikih. Mengambil keputusan hukum agama mentah-mentah dari chatbot berisiko melahirkan kekeliruan fatal.</li>
  <li><strong>Hilangnya ruh dan keikhlasan interaksi:</strong> Dakwah bukan sekadar distribusi informasi, melainkan sentuhan hati, keteladanan akhlak, dan doa. Ketergantungan penuh pada teks buatan mesin dapat membuat pesan terasa hambar dan seragam.</li>
  <li><strong>Bias data dan pelanggaran hak cipta:</strong> Tanpa penyaringan, AI bisa mereproduksi sudut pandang yang tidak sesuai prinsip Ahlussunnah wal Jama'ah atau mengambil karya orang lain tanpa atribusi yang jujur.</li>
</ol>

<h2>3. Adab dan Panduan Praktis Menggunakan AI untuk Dakwah</h2>

<p>Sejalan dengan prinsip <em>tabayyun</em> dalam QS. Al-Hujurat ayat 6 serta rekomendasi etika AI global dari UNESCO (2021) mengenai pentingnya pengawasan manusia (<em>human oversight</em>) dan transparansi, berikut beberapa adab praktis yang bisa diterapkan mahasiswa dan pegiat dakwah:</p>

<ul>
  <li><strong>Posisikan AI sebagai asisten, bukan mufti:</strong> Gunakan AI untuk menyusun kerangka tulisan, merapikan tata bahasa, membuat transkrip, atau membantu teknis desain. Untuk isi ilmu syar'i, tetap rujuk Al-Qur'an, kitab hadits shahih, serta bimbingan dosen atau ustadz yang kredibel.</li>
  <li><strong>Wajib verifikasi setiap ayat, hadits, dan kutipan ulama:</strong> Jangan pernah menyalin-tempel (<em>copy-paste</em>) ayat atau hadits dari jawaban AI sebelum mengeceknya ulang di mushaf resmi dan kitab rujukan yang terpercaya.</li>
  <li><strong>Jaga kejujuran dan hindari manipulasi visual:</strong> Hindari penggunaan <em>deepfake</em> suara atau wajah tokoh/ulama untuk seolah-olah menyampaikan pernyataan yang tidak pernah mereka ucapkan.</li>
  <li><strong>Padukan ilmu syar'i dengan literasi teknologi:</strong> Semakin kuat fondasi tauhid, aqidah, dan fikih seseorang, semakin bijak pula ia mengendalikan teknologi untuk kemaslahatan umat.</li>
</ul>

<h2>Penutup</h2>

<p>Teknologi kecerdasan buatan pada dasarnya netral. Ia dapat menjadi sarana yang mempercepat tersebarnya kebaikan apabila berada di tangan muslim yang berilmu dan beradab. Semangat memadukan kekuatan ilmu syar'i yang bersanad dengan keterampilan teknologi industri inilah yang terus kami bangun di lingkungan Matla Islamic Academy, agar lahir generasi muslim yang kokoh agamanya sekaligus cakap memanfaatkan perkembangan zaman.</p>

<h2>Daftar Referensi</h2>

<ol>
  <li>Al-Qur'an Al-Karim: QS. An-Nahl (16): 125 (prinsip dakwah dengan hikmah dan nasihat yang baik) dan QS. Al-Hujurat (49): 6 (kewajiban <em>tabayyun</em> dan verifikasi informasi).</li>
  <li>UNESCO. (2021). <em>Recommendation on the Ethics of Artificial Intelligence</em>. Paris: United Nations Educational, Scientific and Cultural Organization.</li>
  <li>Waseu, Ibnu. (2025). <em>Peran Teknologi Artificial Intelligence (AI) dalam Memperkuat Dakwah Islam di Era Digital</em>. Dialogika: Jurnal Penelitian Komunikasi dan Sosialisasi.</li>
  <li>Ramadhani, Suci., Sazali, Hasan., &amp; Ritonga, Elfi Yanti. (2026). <em>The Use of Artificial Intelligence in Contemporary Da'wah Activities in the Digital Age</em>. Anida (Aktualisasi Nuansa Ilmu Dakwah).</li>
  <li>Syukur, Abdul., &amp; Aridan, Muhammad. (2025). <em>Integrasi Media Sosial dan AI dalam Perspektif Sosiologi Dakwah</em>. WISE Pendidikan Indonesia Publishing.</li>
</ol>
HTML;

        BlogPost::where('slug', '!=', $slug)
            ->where('is_featured', true)
            ->update(['is_featured' => false]);

        BlogPost::updateOrCreate(
            ['slug' => $slug],
            [
                'blog_category_id' => $category->id,
                'title' => 'Pemanfaatan AI untuk Dakwah di Era Digital: Peluang, Adab, dan Batasannya',
                'author_name' => 'Nurul Akbar, S.Kom',
                'excerpt' => 'Bagaimana dai, pendidik, dan mahasiswa memanfaatkan kecerdasan buatan untuk memperluas syiar Islam secara cerdas tanpa mengorbankan validitas dalil dan otoritas ilmu yang bersanad.',
                'content' => BlogPost::sanitizeContent($content),
                'thumbnail' => 'ai-untuk-dakwah-matla.jpg',
                'external_link' => null,
                'is_featured' => true,
                'is_published' => true,
                'published_at' => now(),
            ]
        );
    }
}

