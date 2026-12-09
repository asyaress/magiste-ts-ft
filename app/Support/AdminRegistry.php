<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Pusat konfigurasi admin: modul konten, kolom gambar (untuk Media Library),
 * dan key cache halaman depan yang harus dibersihkan setiap ada perubahan.
 */
class AdminRegistry
{
    /** Modul yang mendukung toggle status & urut drag-and-drop. */
    public const MODULES = [
        'gallery'  => ['model' => \App\Models\GalleryItem::class,      'active' => 'is_active'],
        'teacher'  => ['model' => \App\Models\Teacher::class,          'active' => 'is_active'],
        'research' => ['model' => \App\Models\ResearchTopic::class,    'active' => 'is_active'],
        'video'    => ['model' => \App\Models\VideoGalleryItem::class, 'active' => 'is_active'],
        'blog'     => ['model' => \App\Models\BlogPost::class,         'active' => 'is_published'],
        'hero'     => ['model' => \App\Models\HeroSlide::class,        'active' => 'is_active'],
        'faq'      => ['model' => \App\Models\Faq::class,              'active' => 'is_active'],
        'publication' => ['model' => \App\Models\Publication::class,  'active' => 'is_active'],
        'popup'    => ['model' => \App\Models\AdmissionAnnouncement::class, 'active' => 'is_active'],
    ];

    /** Kolom tabel yang menyimpan path gambar: dipakai untuk mendeteksi file yang masih dipakai. */
    public const IMAGE_COLUMNS = [
        'gallery_items'          => ['label' => 'Galeri',       'title' => 'title', 'cols' => ['image_path', 'overlay_link_path']],
        'teachers'               => ['label' => 'Dosen',        'title' => 'name',  'cols' => ['photo_path']],
        'blog_posts'             => ['label' => 'Berita/Blog',  'title' => 'title', 'cols' => ['image_path']],
        'research_topics'        => ['label' => 'Riset',        'title' => 'title', 'cols' => ['image_path', 'gallery_image_path']],
        'video_gallery_sections' => ['label' => 'Section Video', 'title' => 'title', 'cols' => ['background_image_path']],
        'hero_slides'            => ['label' => 'Slider',       'title' => 'title', 'cols' => ['image_path']],
        'page_blocks'            => ['label' => 'Halaman',      'title' => 'title', 'cols' => ['file_path']],
        'pages'                  => ['label' => 'Banner halaman', 'title' => 'title', 'cols' => ['banner_path']],
        'admission_announcements' => ['label' => 'Popup',     'title' => 'title', 'cols' => ['image_path']],
    ];

    public const CACHE_KEYS = [
        'sitemap:index',
        'site:capaian',
        'sitemap:images',
        'research:section:riset-tesis',
        'video:section:video-gallery',
        'gallery:section:galeri',
        'teacher:section:dosen-pengajar',
        'blog:section:blog-latest',
        'site:settings',
        'site:hero',
        'site:faq',
        'site:popup',
    ];

    public static function flushFrontendCache(): void
    {
        foreach (self::CACHE_KEYS as $key) {
            Cache::forget($key);
        }
    }

    /** Daftar pemakaian sebuah path gambar: [['label'=>..,'title'=>..], ...]. */
    public static function usages(string $publicPath): array
    {
        $found = [];
        foreach (self::IMAGE_COLUMNS as $table => $cfg) {
            $q = DB::table($table)->where(function ($q) use ($cfg, $publicPath) {
                foreach ($cfg['cols'] as $col) {
                    $q->orWhere($col, $publicPath);
                }
            });
            foreach ($q->limit(20)->get([$cfg['title']]) as $row) {
                $found[] = ['label' => $cfg['label'], 'title' => $row->{$cfg['title']}];
            }
        }
        foreach (DB::table('site_settings')->get() as $row) {
            if (str_contains((string) $row->value, str_replace('/', '\/', $publicPath)) || str_contains((string) $row->value, $publicPath)) {
                $found[] = ['label' => 'Pengaturan Situs', 'title' => $row->key];
            }
        }
        return $found;
    }

    /** Peta path => jumlah pemakaian untuk seluruh tabel (sekali query per tabel). */
    public static function usageMap(): array
    {
        $map = [];
        foreach (self::IMAGE_COLUMNS as $table => $cfg) {
            foreach (DB::table($table)->get($cfg['cols']) as $row) {
                foreach ($cfg['cols'] as $col) {
                    if ($row->{$col}) {
                        $map[$row->{$col}][] = $cfg['label'];
                    }
                }
            }
        }
        foreach (DB::table('site_settings')->get() as $row) {
            $decoded = json_decode((string) $row->value, true);
            if (!is_array($decoded)) {
                $decoded = [(string) $row->value]; // baris pengaturan lama berisi teks biasa
            }
            array_walk_recursive($decoded, function ($v) use (&$map) {
                if (is_string($v) && str_starts_with($v, 'storage/')) {
                    $map[$v][] = 'Pengaturan Situs';
                }
            });
        }
        return $map;
    }
}
