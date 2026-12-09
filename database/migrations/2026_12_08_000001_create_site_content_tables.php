<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Konten situs yang sebelumnya ditulis langsung di Blade:
 * pengaturan (kontak, tentang, visi-misi, footer), slider beranda, alur pendaftaran (FAQ),
 * dan halaman statis beserta blok isinya. Data awal = konten lama, jadi tampilan tidak berubah.
 */
return new class extends Migration {
    public function up(): void
    {
        // Server lama sudah punya site_settings (id, key unik, value text) — strukturnya cocok, cukup dipakai ulang.
        if (!Schema::hasTable('site_settings')) {
            Schema::create('site_settings', function (Blueprint $table) {
                $table->string('key')->primary();
                $table->json('value')->nullable();
                $table->timestamps();
            });
        }

        Schema::create('hero_slides', function (Blueprint $table) {
            $table->id();
            $table->string('sub_title')->nullable();
            $table->string('title');
            $table->text('text')->nullable();
            $table->string('image_path')->nullable();
            $table->string('btn1_text')->nullable();
            $table->string('btn1_url', 2048)->nullable();
            $table->string('btn2_text')->nullable();
            $table->string('btn2_url', 2048)->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('question');
            $table->text('answer')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');              // judul di breadcrumb & tab browser
            $table->string('heading')->nullable(); // judul besar di isi halaman
            $table->text('intro')->nullable();    // paragraf pembuka (HTML sederhana)
            $table->string('meta_description', 300)->nullable();
            $table->string('banner_path')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('page_blocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_id')->constrained()->cascadeOnDelete();
            $table->string('type', 20);           // pdf | image | embed | text
            $table->string('title')->nullable();
            $table->string('subtitle')->nullable();
            $table->text('body')->nullable();
            $table->string('file_path')->nullable();
            $table->string('url', 2048)->nullable();
            $table->unsignedSmallInteger('height')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        $this->seed();
    }

    public function down(): void
    {
        Schema::dropIfExists('page_blocks');
        Schema::dropIfExists('pages');
        Schema::dropIfExists('faqs');
        Schema::dropIfExists('hero_slides');
        // site_settings sengaja tidak dihapus: tabel ini juga dipakai versi sebelumnya.
    }

    private function seed(): void
    {
        $now = now();

        DB::table('hero_slides')->insert([
            [
                'sub_title' => null,
                'title' => "Magister (S2) Teknik Sipil\nUniversitas Mulawarman",
                'text' => 'Fokus pada infrastruktur berkelanjutan wilayah tropis & pedalaman, dengan keterlibatan langsung pada proyek nasional seperti IKN. Kurikulum dirancang untuk kebutuhan Kalimantan & Indonesia.',
                'image_path' => 'assets/images/depan1.webp',
                'btn1_text' => 'Daftar PMB', 'btn1_url' => 'https://pmb.unmul.ac.id/',
                'btn2_text' => 'Lihat Alur Pendaftaran', 'btn2_url' => '#alur-pendaftaran-s2-sipil',
                'is_active' => true, 'sort_order' => 1, 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'sub_title' => 'S2 Teknik Sipil UNMUL',
                'title' => 'Fokus Riset: Struktur • Transportasi • Keairan & Geoteknik',
                'text' => 'Kuliah Jumat–Sabtu • 16× pertemuan • Hybrid (maks. 50% daring) • Total 54 SKS.',
                'image_path' => 'assets/images/depan2.webp',
                'btn1_text' => 'Kurikulum 54 SKS', 'btn1_url' => '/kurikulum',
                'btn2_text' => 'Sistem Perkuliahan', 'btn2_url' => '/jadwal',
                'is_active' => true, 'sort_order' => 2, 'created_at' => $now, 'updated_at' => $now,
            ],
        ]);

        $faqs = [
            ['Cek persyaratan & biaya', '<ul><li>Kelulusan S1 bidang terkait (mis. Teknik Sipil, Lingkungan, Pertambangan, Geologi, Arsitektur, Mesin, dll.).</li><li>Biaya pendaftaran: <strong>Rp 1.265.000</strong>.</li><li>UKT/biaya pendidikan per semester: <strong>Rp 10.000.000</strong>.</li></ul><p><em>Rujuk pengumuman PMB untuk ketentuan paling mutakhir.</em></p>'],
            ['Buat akun di laman PMB UNMUL', '<p>Kunjungi <a href="https://pmb.unmul.ac.id" target="_blank" rel="noopener">pmb.unmul.ac.id</a>, pilih <em>Menu → Account → Account Magister</em>, isi formulir pembuatan akun, lalu klik <em>Daftar</em>.</p><p>Setelah akun diverifikasi, kamu akan mendapat total biaya &amp; kode pembayaran.</p>'],
            ['Lakukan pembayaran biaya pendaftaran', '<p>Bayar sesuai <strong>kode pembayaran</strong> pada bank mitra. Simpan bukti pembayaran.</p><p>Kamu akan menerima <strong>No. Peserta</strong> dan <strong>PIN</strong> pada bukti pembayaran.</p>'],
            ['Login ke portal PMB', '<p>Masuk ke laman PMB menggunakan <strong>No. Peserta</strong> dan <strong>PIN</strong> untuk melanjutkan proses pendaftaran.</p>'],
            ['Isi formulir pendaftaran online', '<p>Akses Formulir Pendaftaran Magister melalui <em>barcode</em> yang disediakan atau melalui tautan: <a href="https://tiny.cc/form_MS2TS/" target="_blank" rel="noopener">https://tiny.cc/form_MS2TS/</a></p><p>Lengkapi semua isian sesuai petunjuk.</p>'],
            ['Unggah berkas pendaftaran', '<ul><li>Formulir pendaftaran</li><li>Ijazah &amp; Transkrip S1</li><li>Daftar Riwayat Hidup (CV)</li><li>Pas Foto</li><li>Surat Rekomendasi Kuliah</li><li>Surat Rekomendasi Pimpinan (bila bekerja)</li><li>Surat Pernyataan Bersedia Menyelesaikan Pendidikan</li><li>Surat Keabsahan Dokumen</li></ul>'],
            ['Verifikasi & seleksi', '<p>Berkas akan diverifikasi. Ikuti tahapan seleksi/tes sesuai ketentuan PMB (termasuk skema yang diberlakukan seperti UTBK–SMMPTN bila relevan).</p><p>Pantau pengumuman resmi pada portal PMB.</p>'],
            ['Pengumuman hasil & registrasi ulang', '<p>Jika dinyatakan lulus, lanjutkan ke <strong>registrasi ulang</strong> dan pembayaran <strong>UKT</strong>.</p><p>Ikuti instruksi email/SMS/portal untuk jadwal dan langkah administrasi berikutnya.</p>'],
            ['Aktivasi akademik & mulai kuliah', '<ul><li>Input KRS sesuai kalender akademik.</li><li>Sistem perkuliahan: 16× pertemuan (14 materi, 2 UTS/UAS), jadwal utama <strong>Jumat &amp; Sabtu</strong>.</li><li>Metode: <strong>hybrid</strong> (luring &amp; daring) dengan proporsi daring maks. <strong>50%</strong>.</li></ul><p><em>Lokasi utama: Gedung Fakultas Teknik, Jl. Sambaliung No.9, Kampus Gunung Kelua, Kota Samarinda.</em></p>'],
            ['Kontak admin prodi', '<p>Hubungi admin prodi melalui WhatsApp atau email yang tercantum di bagian Kontak di bawah halaman.</p>'],
        ];
        foreach ($faqs as $i => [$q, $a]) {
            DB::table('faqs')->insert(['question' => $q, 'answer' => $a, 'is_active' => true, 'sort_order' => $i + 1, 'created_at' => $now, 'updated_at' => $now]);
        }

        $sheet = 'https://docs.google.com/spreadsheets/d/e/2PACX-1vTFDQZ5DI-Q2ptRsZ-Vi1XQJuiGn74ox81uyNuIt0Qe0xnzwZm0T0qkkn5LkWxCiGJkguWPgx-1jDZM/pubhtml?single=true&widget=true&headers=false&gid=';
        $scroll = 'Gunakan scroll di dalam tabel untuk melihat lebih banyak data.';
        $pages = [
            'akreditasi' => ['Akreditasi', 'Akreditasi Program Studi', '<p>Program Studi Magister (S2) Teknik Sipil Universitas Mulawarman telah memperoleh akreditasi dari lembaga akreditasi yang berwenang. Berikut adalah sertifikat akreditasi program studi.</p>', [
                ['pdf', 'Sertifikat Akreditasi', null, null, 'assets/pdf/akreditasi/akreditasi-s2-ts.pdf', null, 600],
            ]],
            'kurikulum' => ['Kurikulum', 'Kurikulum Program Studi', '<p>Kurikulum Program Studi Magister (S2) Teknik Sipil Universitas Mulawarman disusun untuk mendukung pengembangan kompetensi di bidang Struktur, Transportasi, serta Keairan &amp; Geoteknik, dengan total beban studi <strong>54 SKS</strong> yang dapat ditempuh dalam minimal empat semester. Rincian lengkap mata kuliah dan distribusi SKS dapat dilihat pada dokumen berikut.</p>', [
                ['pdf', 'SK Kurikulum', 'Surat Keputusan penetapan kurikulum Program Studi Magister (S2) Teknik Sipil Universitas Mulawarman.', null, 'assets/pdf/kurikulum/sk-kurikulum-s2-ts.pdf', null, 450],
                ['pdf', 'Dokumen Kurikulum', 'Dokumen lengkap kurikulum, berisi struktur mata kuliah, distribusi SKS, serta deskripsi pembelajaran.', null, 'assets/pdf/kurikulum/dokumen-kurikulum-s2-ts.pdf', null, 450],
            ]],
            'mata-kuliah' => ['Mata Kuliah', 'Mata Kuliah', '<p>Daftar mata kuliah Program Studi Magister (S2) Teknik Sipil Universitas Mulawarman mencakup mata kuliah wajib dan pilihan pada peminatan Struktur, Transportasi, serta Keairan &amp; Geoteknik, yang dirancang untuk mendukung pencapaian capaian pembelajaran lulusan secara komprehensif.</p>', [
                ['pdf', 'Dokumen Mata Kuliah', null, null, 'assets/pdf/mata-kuliah/mata-kuliah-s2-ts.pdf', null, 600],
            ]],
            'jadwal' => ['Jadwal Perkuliahan', 'Jadwal Perkuliahan', '<p>Jadwal perkuliahan Program Studi Magister (S2) Teknik Sipil Universitas Mulawarman disusun dengan mempertimbangkan fleksibilitas bagi mahasiswa, terutama yang telah bekerja, dengan pelaksanaan kuliah pada hari <strong>Jumat</strong> dan <strong>Sabtu</strong> dalam format <strong>luring dan daring (hybrid)</strong>.</p>', [
                ['image', null, null, 'Jadwal Perkuliahan Program Studi Magister (S2) Teknik Sipil Universitas Mulawarman', 'assets/images/akademik/jadwal-kuliah-s2-ts.png', null, null],
            ]],
            'kalender' => ['Kalender Akademik', 'Kalender Akademik', '<p>Kalender akademik Program Studi Magister (S2) Teknik Sipil Universitas Mulawarman memuat informasi penting terkait periode perkuliahan, registrasi, ujian, libur akademik, dan kegiatan akademik lainnya pada setiap semester.</p>', [
                ['pdf', 'Kalender Akademik', null, null, 'assets/pdf/akademik/kalender-akademik.pdf', null, 600],
            ]],
            'struktur-organisasi' => ['Struktur Organisasi', 'Struktur Organisasi', null, [
                ['image', null, null, 'Struktur Organisasi Program Studi Magister (S2) Teknik Sipil Universitas Mulawarman', 'assets/images/struktur-organisasi/struktur-organisasi-s2-ts.png', null, null],
            ]],
            'penelitian-pengabdian' => ['Penelitian & Pengabdian', 'Database Riset & Pengabdian', '<p>Berikut adalah rekapitulasi data Penelitian dan Pengabdian kepada Masyarakat yang dilakukan oleh Dosen dan Mahasiswa Program Studi Magister Teknik Sipil Universitas Mulawarman.</p>', [
                ['embed', 'Data Penelitian', 'Rekapitulasi judul dan status penelitian', $scroll, null, $sheet . '1445544095', 800],
                ['embed', 'Data Pengabdian', 'Kegiatan pengabdian kepada masyarakat (PKM)', $scroll, null, $sheet . '1963231062', 800],
            ]],
            'kerjasama' => ['Kerjasama', 'Data Kerjasama & Mitra', '<p>Berikut adalah daftar Kerjasama (MoU/MoA) yang terjalin antara Program Studi Magister Teknik Sipil Universitas Mulawarman dengan berbagai instansi pemerintah, perusahaan swasta, dan institusi pendidikan lainnya.</p>', [
                ['embed', 'Data Kerjasama', 'Daftar mitra kerjasama dalam dan luar negeri', $scroll, null, $sheet . '131723672', 800],
            ]],
            'jurnal' => ['Jurnal & Publikasi', 'Database Jurnal & Publikasi', '<p>Berikut adalah daftar Jurnal dan Publikasi Ilmiah yang dihasilkan oleh Dosen dan Mahasiswa Program Studi Magister Teknik Sipil Universitas Mulawarman, mencakup artikel jurnal nasional terakreditasi hingga jurnal internasional bereputasi.</p>', [
                ['embed', 'Data Jurnal', 'Rekapitulasi publikasi ilmiah', $scroll, null, $sheet . '1253389187', 800],
            ]],
            'buku' => ['Buku Ajar & Referensi', 'Database Buku', '<p>Berikut adalah daftar Buku Ajar, Monograf, dan Buku Referensi yang ditulis oleh Dosen Program Studi Magister Teknik Sipil Universitas Mulawarman sebagai pendukung kegiatan akademik dan penyebaran ilmu pengetahuan.</p>', [
                ['embed', 'Data Buku', 'Koleksi buku ajar dan referensi dosen', $scroll, null, $sheet . '1773888539', 800],
            ]],
            'hki' => ['Hak Kekayaan Intelektual (HKI)', 'Database HKI', '<p>Berikut adalah daftar perolehan Hak Kekayaan Intelektual (HKI) yang meliputi Paten, Hak Cipta, dan Desain Industri karya Dosen dan Mahasiswa Program Studi Magister Teknik Sipil Universitas Mulawarman.</p>', [
                ['embed', 'Data HKI', 'Daftar Paten, Hak Cipta, dan Kekayaan Intelektual', $scroll, null, $sheet . '463419090', 800],
            ]],
        ];

        foreach ($pages as $slug => [$title, $heading, $intro, $blocks]) {
            $pageId = DB::table('pages')->insertGetId([
                'slug' => $slug, 'title' => $title, 'heading' => $heading, 'intro' => $intro,
                'meta_description' => $intro ? \Illuminate\Support\Str::limit(strip_tags(html_entity_decode($intro)), 155) : null,
                'is_active' => true, 'created_at' => $now, 'updated_at' => $now,
            ]);
            foreach ($blocks as $i => [$type, $bTitle, $sub, $body, $file, $url, $height]) {
                DB::table('page_blocks')->insert([
                    'page_id' => $pageId, 'type' => $type, 'title' => $bTitle, 'subtitle' => $sub, 'body' => $body,
                    'file_path' => $file, 'url' => $url, 'height' => $height, 'sort_order' => $i + 1,
                    'created_at' => $now, 'updated_at' => $now,
                ]);
            }
        }
    }
};
