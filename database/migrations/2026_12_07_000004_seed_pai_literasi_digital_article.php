<?php

use App\Models\BlogCategory;
use App\Models\BlogPost;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('blog_categories') && Schema::hasTable('blog_posts')) {
            $category = BlogCategory::firstOrCreate(
                ['slug' => 'artikel'],
                [
                    'name' => 'Artikel',
                    'description' => 'Artikel keislaman, panduan kuliah, dan kabar kegiatan resmi Matla Islamic Academy.',
                    'order' => 1,
                    'is_active' => true,
                ]
            );

            $slug = 'kenapa-lulusan-pai-perlu-menguasai-literasi-digital-dan-teknologi';

            $content = <<<'HTML'
<p>Sebagian orang masih memandang jurusan Pendidikan Agama Islam (PAI) secara sempit: belajar kitab, menghafal dalil, lalu mengajar di ruang kelas dengan papan tulis. Padahal, realitas ruang kelas hari ini sudah berubah drastis. Siswa sekolah dasar hingga remaja tumbuh bersama layar gawai, algoritma media sosial, dan mesin pencari yang setiap hari menyodorkan ribuan informasi keagamaan tanpa penyaringan.</p>

<p>Di tengah perubahan ini, lulusan PAI yang hanya kuat di penguasaan materi tetapi gagap terhadap teknologi akan kesulitan menjangkau generasi yang mereka didik. Sebaliknya, lulusan PAI yang memadukan kedalaman ilmu syar'i dengan literasi digital serta keterampilan teknologi justru menjadi figur yang paling dibutuhkan oleh sekolah, madrasah, pesantren, maupun ekosistem pendidikan modern.</p>

<h2>1. Pergeseran Sumber Belajar dan Peran Baru Pendidik PAI</h2>

<p>Dahulu, guru dan kitab cetak menjadi hampir satu-satunya pintu rujukan belajar agama bagi pelajar. Kini, seorang siswa bisa mengetik pertanyaan fikih atau akidah di internet dan mendapatkan jawaban dalam hitungan detik dari potongan video pendek yang belum tentu jelas sumber keilmuannya.</p>

<p>Berbagai penelitian pendidikan di Indonesia menyoroti bahwa arus informasi keagamaan digital menuntut peran guru PAI bergeser dari sekadar penyampai materi menjadi fasilitator sekaligus pembimbing moral digital (Sunita dkk., Jurnal P4I). Tanpa pemahaman terhadap cara kerja media digital, pendidik akan tertinggal dalam membimbing peserta didik membedakan rujukan yang shahih dari konten instan yang menyesatkan.</p>

<blockquote>Ilmu agama yang kokoh memberi arah dan kompas nilai, sedangkan literasi digital memberi kendaraan agar nilai tersebut sampai dengan relevan ke generasi hari ini.</blockquote>

<h2>2. Empat Pilar Literasi Digital dalam Perspektif Lulusan PAI</h2>

<p>Kementerian Komunikasi dan Informatika RI bersama Siberkreasi (2021) merumuskan empat pilar utama literasi digital yang sangat selaras dengan tugas dakwah dan pendidikan seorang sarjana PAI:</p>

<ul>
  <li><strong>Cakap Digital (<em>Digital Skills</em>):</strong> Kemampuan mengoperasikan perangkat lunak pembelajaran, mengelola <em>Learning Management System</em> (LMS), menyusun slide interaktif, merekam video edukasi, serta memanfaatkan aplikasi evaluasi daring untuk membuat kelas PAI lebih hidup dan tidak monoton.</li>
  <li><strong>Etika Digital (<em>Digital Ethics</em>):</strong> Penerapan akhlak mulia di ruang maya, termasuk menjaga adab berdiskusi, menghargai hak cipta karya orang lain, dan menanamkan prinsip <em>tabayyun</em> (QS. Al-Hujurat: 6) sebelum menyebarkan informasi keagamaan.</li>
  <li><strong>Aman Digital (<em>Digital Safety</em>):</strong> Kesadaran melindungi privasi data siswa, menghindari penipuan daring, serta mendampingi remaja agar terhindar dari paparan konten berbahaya di internet.</li>
  <li><strong>Budaya Digital (<em>Digital Culture</em>):</strong> Kemampuan menghadirkan nilai-nilai Islam yang santun, moderat, dan mencerdaskan dalam budaya komunikasi masyarakat Indonesia di ruang digital.</li>
</ul>

<h2>3. Peluang Karier yang Jauh Lebih Luas dari Kelas Konvensional</h2>

<p>Dalam kerangka <em>UNESCO ICT Competency Framework for Teachers</em> (2018), pendidik abad ke-21 didorong naik kelas dari sekadar melek perangkat menuju penciptaan pengetahuan (<em>knowledge creation</em>) berbasis teknologi. Bagi lulusan S1 PAI, kombinasi ilmu agama dan keterampilan teknologi membuka pintu kontribusi yang jauh lebih luas:</p>

<ol>
  <li><strong>Pendidik PAI Modern di Sekolah &amp; Madrasah Unggulan:</strong> Lembaga pendidikan masa kini memprioritaskan guru yang mampu merancang pembelajaran berbasis proyek digital, kuis interaktif, dan materi audio-visual yang menarik bagi Gen Z dan Gen Alpha.</li>
  <li><strong>Pengembang Kurikulum &amp; Media Pembelajaran Islami:</strong> Kebutuhan modul e-learning, video kajian terstruktur, hingga buku digital interaktif untuk lembaga tahfidz, pesantren, dan platform edutech terus bertumbuh setiap tahun.</li>
  <li><strong>Pengelola Sistem Akademik &amp; Edukator Digital:</strong> Banyak sekolah Islam dan yayasan dakwah membutuhkan SDM yang paham dunia pendidikan Islam sekaligus cakap mengelola website, LMS, publikasi digital, dan komunikasi publik lembaga.</li>
  <li><strong>Penulis &amp; Kreator Konten Edukasi Keislaman:</strong> Dengan bekal metodologi penelitian dan dasar syar'i yang benar, lulusan PAI dapat mengisi ruang digital dengan artikel, infografis, dan video edukatif yang bertanggung jawab secara ilmiah.</li>
</ol>

<h2>4. Memadukan Ilmu Syar'i dan Skill Industri di Matla Islamic Academy</h2>

<p>Undang-Undang Nomor 14 Tahun 2005 tentang Guru dan Dosen menegaskan bahwa pendidik profesional wajib menguasai empat kompetensi utama: pedagogik, kepribadian, sosial, dan profesional. Di era sekarang, kompetensi profesional tersebut tidak dapat dilepaskan dari kecakapan memanfaatkan teknologi secara bijak dan produktif.</p>

<p>Semangat inilah yang menjadi perhatian utama dalam perkuliahan S1 Pendidikan Agama Islam di Matla Islamic Academy. Mahasiswa tidak hanya dibekali fondasi ilmu syar'i, metodologi pengajaran, dan adab penuntut ilmu, tetapi juga dibiasakan berinteraksi dengan ekosistem kuliah daring, literasi digital, serta pengembangan keterampilan industri yang aplikatif. Harapannya, setiap lulusan lahir dengan agama yang kokoh sekaligus siap menjawab kebutuhan nyata dunia kerja dan pendidikan modern.</p>

<h2>Penutup</h2>

<p>Penguasaan teknologi bagi lulusan PAI bukanlah tren sesaat, melainkan kebutuhan strategis agar pesan kebaikan tidak kalah suara di ruang digital. Semakin kuat ilmu syar'i yang dipadukan dengan kecakapan digital, semakin luas pula manfaat yang bisa dihadirkan seorang sarjana PAI bagi keluarga, sekolah, dan umat.</p>

<h2>Daftar Referensi</h2>

<ol>
  <li>Al-Qur'an Al-Karim: QS. Al-Mujadilah (58): 11 (keutamaan orang beriman dan berilmu pengetahuan) dan QS. Al-Hujurat (49): 6 (kewajiban <em>tabayyun</em> dalam menerima informasi).</li>
  <li>UNESCO. (2018). <em>UNESCO ICT Competency Framework for Teachers (Version 3)</em>. Paris: United Nations Educational, Scientific and Cultural Organization.</li>
  <li>Kementerian Komunikasi dan Informatika RI &amp; Siberkreasi. (2021). <em>Modul Empat Pilar Literasi Digital (Cakap, Aman, Budaya, dan Etis Bermedia Digital)</em>. Jakarta: Kemenkominfo RI.</li>
  <li>Republik Indonesia. (2005). <em>Undang-Undang Nomor 14 Tahun 2005 tentang Guru dan Dosen</em>. Jakarta: Lembaran Negara Republik Indonesia.</li>
  <li>Sunita, Wiwin, dkk. <em>Implementasi Literasi Digital Guru Pendidikan Agama Islam dalam Meningkatkan Kualitas Pembelajaran di Sekolah Dasar</em>. Jurnal P4I.</li>
</ol>
HTML;

            BlogPost::updateOrCreate(
                ['slug' => $slug],
                [
                    'blog_category_id' => $category->id,
                    'title' => 'Kenapa Lulusan Pendidikan Agama Islam (PAI) Perlu Menguasai Literasi Digital & Teknologi?',
                    'author_name' => 'Nurul Akbar, S.Kom',
                    'excerpt' => 'Mengapa lulusan S1 PAI masa kini perlu memadukan kedalaman ilmu syar\'i dengan literasi digital dan keterampilan teknologi agar tetap relevan di dunia pendidikan modern.',
                    'content' => BlogPost::sanitizeContent($content),
                    'thumbnail' => 'pai-literasi-digital-matla.jpg',
                    'external_link' => null,
                    'is_featured' => false,
                    'is_published' => true,
                    'published_at' => now(),
                ]
            );
        }

        // Sync cover image to cPanel public_html if deployed in split-root layout
        $sourceImage = public_path('blog-images/pai-literasi-digital-matla.jpg');
        $cpanelPublicHtml = '/home/cnnelcmz/public_html';

        if (is_file($sourceImage) && is_dir($cpanelPublicHtml)) {
            $destDir = $cpanelPublicHtml . '/blog-images';
            $destImage = $destDir . '/pai-literasi-digital-matla.jpg';

            if (realpath($sourceImage) !== realpath($destImage)) {
                try {
                    File::ensureDirectoryExists($destDir);
                    File::copy($sourceImage, $destImage);
                } catch (\Throwable $e) {
                    // Ignore filesystem permission issues
                }
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('blog_posts')) {
            BlogPost::where('slug', 'kenapa-lulusan-pai-perlu-menguasai-literasi-digital-dan-teknologi')->delete();
        }
    }
};
