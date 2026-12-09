<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Pengaturan situs per grup (disimpan sebagai JSON).
 * DEFAULTS = konten lama yang dulu ditulis di Blade, jadi situs tetap tampil sama sebelum diedit.
 */
class SiteSetting extends Model
{
    protected $primaryKey = 'key';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['key', 'value'];
    protected $casts = ['value' => 'array'];

    public const CACHE_KEY = 'site:settings';

    public const DEFAULTS = [
        'kontak' => [
            'institution' => 'Fakultas Teknik UNMUL',
            'address_line1' => 'Gedung Fakultas Teknik, Jl. Sambaliung No.9',
            'address_line2' => 'Kampus Gunung Kelua, Samarinda',
            'whatsapp' => '',
            'email' => 'magistertekniksipil@ft.unmul.ac.id',
            'ruang_kuliah' => 'Ruang Vicon, Gedung Fakultas Teknik',
            'ruang_akademik' => 'Dekanat Lama Lantai 2, Gedung Fakultas Teknik',
            'maps_url' => '',
        ],
        'sosial' => [
            'instagram' => '',
            'facebook' => '',
            'youtube' => '',
            'linkedin' => '',
            'twitter' => '',
        ],
        'tentang' => [
            'subtitle' => 'Tentang Program',
            'title' => "Magister (S2) Teknik Sipil\nUniversitas Mulawarman",
            'lead' => 'Mencetak pemimpin rekayasa sipil berintegritas untuk infrastruktur berkelanjutan di Kalimantan Timur dan Indonesia.',
            'image_path' => 'assets/images/depan4.webp',
            'stats' => [
                ['value' => '24', 'label' => 'Dosen', 'auto' => ''],
                ['value' => '180+', 'label' => 'Mahasiswa Aktif', 'auto' => ''],
                ['value' => '6', 'label' => 'Laboratorium', 'auto' => ''],
            ],
        ],
        'visi_misi' => [
            'subtitle' => 'Visi & Misi',
            'title' => 'Program Magister (S2) Teknik Sipil',
            'title_highlight' => 'Universitas Mulawarman',
            'visi' => 'Menjadi program studi Magister (S2) Teknik Sipil yang menghasilkan lulusan berintegritas, inovatif, adaptif dan profesional, yang mampu mengembangkan rekayasa teknik sipil berbasis keberlanjutan untuk mendukung pengelolaan hutan tropis lembab dan pembangunan yang berwawasan lingkungan.',
            'misi_intro' => 'Untuk mewujudkan visi tersebut, Program S2 Teknik Sipil Universitas Mulawarman melaksanakan misi sebagai berikut.',
            'misi' => [
                ['icon' => 'flaticon-architect', 'title' => 'Pendidikan Berkualitas', 'text' => 'Menyelenggarakan pendidikan magister teknik sipil yang berkualitas, berdaya saing global, dan berstandar internasional.'],
                ['icon' => 'flaticon-chemical', 'title' => 'Riset Keilmuan', 'text' => 'Mengaplikasikan dan menganalisis keilmuan bidang teknik sipil melalui kegiatan penelitian pada bidang teknik sipil.'],
                ['icon' => 'flaticon-garage-owner', 'title' => 'Pengabdian & Kemitraan', 'text' => 'Melaksanakan kegiatan pengabdian kepada masyarakat dengan menjalin kerjasama strategis dengan lembaga pemerintah maupun swasta tingkat regional, nasional, maupun internasional.'],
            ],
        ],
        'alur' => [
            'subtitle' => 'Alur Pendaftaran & Ketentuan',
            'title' => 'Langkah-langkah Pendaftaran',
            'title_highlight' => '- S2 Teknik Sipil UNMUL',
            'image_path' => 'assets/images/depan5.jpg',
        ],
        'beranda' => [
            'info_show' => '1',
            'info' => [
                ['icon' => 'fa-certificate', 'value' => 'Terakreditasi', 'label' => 'Status akreditasi program', 'url' => '/akreditasi'],
                ['icon' => 'fa-book', 'value' => '54 SKS', 'label' => 'Total beban studi, min. 4 semester', 'url' => '/kurikulum'],
                ['icon' => 'fa-calendar', 'value' => 'Jumat & Sabtu', 'label' => 'Jadwal kuliah ramah pekerja', 'url' => '/jadwal'],
                ['icon' => 'fa-laptop', 'value' => 'Hybrid', 'label' => 'Luring & daring (maks. 50%)', 'url' => ''],
            ],
            'capaian_show' => '1',
            'capaian_subtitle' => 'Capaian Tri Dharma',
            'capaian_title' => 'Riset, Pengabdian & Publikasi',
            'cta_show' => '1',
            'cta_title' => 'Siap melanjutkan studi Magister Teknik Sipil?',
            'cta_text' => 'Pendaftaran dilakukan melalui portal PMB Universitas Mulawarman. Tanyakan persyaratan dan jadwal seleksi langsung ke admin prodi.',
            'cta_btn_text' => 'Daftar di PMB UNMUL',
            'cta_btn_url' => 'https://pmb.unmul.ac.id/',
            'wa_float' => '1',
            'wa_message' => 'Halo admin S2 Teknik Sipil UNMUL, saya ingin bertanya tentang pendaftaran.',
        ],
        'footer' => [
            'about' => 'Program Studi Magister (S2) Teknik Sipil Universitas Mulawarman berfokus pada infrastruktur berkelanjutan di wilayah tropis & pedalaman, serta berkontribusi pada proyek nasional strategis (mis. IKN). Kurikulum dirancang mendukung inovasi, teknologi mutakhir, dan keberlanjutan.',
            'note' => 'Sistem kuliah: 16x pertemuan (14 materi, 2 UTS/UAS), metode luring & daring (maks. 50% daring).',
            'copyright' => 'Teknik Sipil S2 Universitas Mulawarman',
        ],
    ];

    /** Sumber angka otomatis untuk statistik. */
    public const AUTO_STATS = [
        '' => 'Manual (isi sendiri)',
        'dosen' => 'Otomatis: jumlah dosen tampil',
        'riset' => 'Otomatis: jumlah topik riset',
        'galeri' => 'Otomatis: jumlah foto galeri',
        'berita' => 'Otomatis: jumlah berita terbit',
    ];

    /** Semua grup (default + tersimpan), di-cache. */
    public static function all_groups(): array
    {
        $all = self::loadGroups();
        // Cache lama (sebelum ada grup baru) → lengkapi dengan default agar tidak error setelah update
        foreach (self::DEFAULTS as $group => $defaults) {
            $all[$group] = isset($all[$group]) && is_array($all[$group]) ? $all[$group] + $defaults : $defaults;
        }
        return $all;
    }

    private static function loadGroups(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, function () {
            $stored = Schema::hasTable('site_settings') ? static::query()->pluck('value', 'key')->all() : [];
            $out = [];
            foreach (self::DEFAULTS as $group => $defaults) {
                $val = $stored[$group] ?? [];
                $val = is_string($val) ? (json_decode($val, true) ?: []) : $val;
                $out[$group] = array_replace($defaults, array_filter($val, fn ($v) => $v !== null));
            }
            $out['tentang']['stats'] = self::resolveStats($out['tentang']['stats'] ?? []);
            return $out;
        });
    }

    public static function group(string $group): array
    {
        return self::all_groups()[$group] ?? [];
    }

    public static function saveGroup(string $group, array $value): void
    {
        static::updateOrCreate(['key' => $group], ['value' => $value]);
        Cache::forget(self::CACHE_KEY);
    }

    private static function resolveStats(array $stats): array
    {
        return array_map(function ($s) {
            $s['display'] = match ($s['auto'] ?? '') {
                'dosen' => (string) Teacher::where('is_active', true)->count(),
                'riset' => (string) ResearchTopic::where('is_active', true)->count(),
                'galeri' => (string) GalleryItem::where('is_active', true)->count(),
                'berita' => (string) BlogPost::where('is_published', true)->count(),
                default => $s['value'] ?? '',
            };
            return $s;
        }, $stats);
    }

    public static function asset(?string $path): ?string
    {
        if (!$path) {
            return null;
        }
        return Str::startsWith($path, ['http://', 'https://', '/']) ? $path : asset($path);
    }

    /** Nomor WA → format wa.me (08xx → 628xx). */
    public static function waLink(?string $number): ?string
    {
        $n = preg_replace('/\D/', '', (string) $number);
        if (!$n) {
            return null;
        }
        if (Str::startsWith($n, '0')) {
            $n = '62' . substr($n, 1);
        }
        return 'https://wa.me/' . $n;
    }
}
