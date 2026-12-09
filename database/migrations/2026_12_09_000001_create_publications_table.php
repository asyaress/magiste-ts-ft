<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Kinerja & Publikasi: penelitian, pengabdian, kerjasama, jurnal (sitasi), buku, HKI.
 * Menggantikan embed Google Sheets di halaman publik dengan tabel dari database.
 */
return new class extends Migration
{
    /** gid sheet lama → jenis data (untuk mengganti blok embed menjadi blok tabel data). */
    private const GID_TYPES = [
        '1445544095' => 'penelitian',
        '1963231062' => 'pengabdian',
        '131723672' => 'kerjasama',
        '1253389187' => 'jurnal',
        '1773888539' => 'buku',
        '463419090' => 'hki',
    ];

    public function up(): void
    {
        Schema::create('publications', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20)->index();          // penelitian|pengabdian|kerjasama|jurnal|buku|hki
            $table->text('title');                        // judul / nama mitra (kerjasama)
            $table->text('authors')->nullable();          // penulis / tim (satu nama per baris)
            $table->unsignedSmallInteger('year')->nullable()->index();
            $table->string('funding_source')->nullable(); // sumber dana
            $table->unsignedBigInteger('funding_amount')->nullable(); // rupiah
            $table->text('students')->nullable();         // mahasiswa terlibat (satu per baris)
            $table->text('activity')->nullable();         // bentuk kegiatan (kerjasama)
            $table->string('field')->nullable();          // bidang (kerjasama)
            $table->string('level', 30)->nullable();      // tingkat: Lokal/Wilayah/Nasional/Internasional
            $table->text('benefit')->nullable();          // manfaat (kerjasama)
            $table->unsignedInteger('citations')->nullable(); // jumlah sitasi (jurnal)
            $table->string('link', 2048)->nullable();     // link bukti
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::table('page_blocks', function (Blueprint $table) {
            $table->string('source', 30)->nullable()->after('type'); // jenis data untuk blok "data"
        });

        // Blok embed Google Sheets → blok tabel data
        foreach (DB::table('page_blocks')->where('type', 'embed')->get() as $b) {
            if (preg_match('~[?&]gid=(\d+)~', (string) $b->url, $m) && isset(self::GID_TYPES[$m[1]])) {
                DB::table('page_blocks')->where('id', $b->id)->update(['type' => 'data', 'source' => self::GID_TYPES[$m[1]]]);
            }
        }

        // Teks bawaan template yang masih tampil di beranda
        DB::table('blog_sections')->where('title', 'Letest News')->update([
            'title' => 'Berita Terbaru',
            'subtitle' => 'Kabar terbaru kegiatan Program Magister (S2) Teknik Sipil Universitas Mulawarman.',
            'button_text' => 'Lihat Semua Berita',
        ]);
        DB::table('blog_sections')->update(['button_url' => '/berita']);
        DB::table('research_sections')->update(['button_url' => '/riset']);
        DB::table('gallery_sections')->update(['button_url' => '/galeri']);
        DB::table('video_gallery_sections')->where('title', 'Company Video')->update(['title' => 'Video Profil Program', 'background_image_alt' => 'Latar video profil']);
    }

    public function down(): void
    {
        DB::table('page_blocks')->where('type', 'data')->update(['type' => 'embed']);
        Schema::table('page_blocks', fn (Blueprint $table) => $table->dropColumn('source'));
        Schema::dropIfExists('publications');
    }
};
