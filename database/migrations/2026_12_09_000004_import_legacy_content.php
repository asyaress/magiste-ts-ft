<?php

use App\Support\HtmlSanitizer;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Memindahkan konten dari versi admin sebelumnya (tabel home_* dan pengaturan per-key di site_settings)
 * ke struktur baru (hero_slides, faqs, site_settings per-grup). Tidak menghapus data lama
 * kecuali tabel 2FA yang fiturnya sudah dihapus. Aman dijalankan di database yang tidak punya data lama.
 */
return new class extends Migration {
    public function up(): void
    {
        $now = now();

        // Slider beranda
        if (Schema::hasTable('home_hero_slides') && DB::table('home_hero_slides')->exists()) {
            DB::table('hero_slides')->delete();
            foreach (DB::table('home_hero_slides')->orderBy('sort_order')->orderBy('id')->get() as $i => $s) {
                DB::table('hero_slides')->insert([
                    'sub_title' => $s->kicker,
                    'title' => $s->title,
                    'text' => $s->description,
                    'image_path' => $s->background_image_path,
                    'btn1_text' => $s->primary_button_text,
                    'btn1_url' => $s->primary_button_url,
                    'btn2_text' => $s->secondary_button_text,
                    'btn2_url' => $s->secondary_button_url,
                    'is_active' => (bool) $s->is_active,
                    'sort_order' => $i + 1,
                    'created_at' => $s->created_at ?? $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // Alur pendaftaran
        if (Schema::hasTable('home_faq_items') && DB::table('home_faq_items')->exists()) {
            DB::table('faqs')->delete();
            foreach (DB::table('home_faq_items')->orderBy('sort_order')->orderBy('step_number')->orderBy('id')->get() as $i => $f) {
                DB::table('faqs')->insert([
                    'question' => $f->title,
                    'answer' => HtmlSanitizer::clean((string) $f->content_html),
                    'is_active' => (bool) $f->is_active,
                    'sort_order' => $i + 1,
                    'created_at' => $f->created_at ?? $now,
                    'updated_at' => $now,
                ]);
            }
        }

        $groups = [];

        // Misi
        if (Schema::hasTable('home_mission_items') && DB::table('home_mission_items')->where('is_active', true)->exists()) {
            $groups['visi_misi']['misi'] = DB::table('home_mission_items')->where('is_active', true)
                ->orderBy('sort_order')->orderBy('id')->get()
                ->map(fn ($m) => ['icon' => $m->icon_class ?: 'flaticon-architect', 'title' => $m->title, 'text' => (string) $m->description])
                ->all();
        }

        // Pengaturan lama: satu baris per key
        $old = Schema::hasTable('site_settings')
            ? DB::table('site_settings')->pluck('value', 'key')->map(fn ($v) => is_string($v) ? trim($v) : $v)->filter(fn ($v) => $v !== null && $v !== '')->all()
            : [];

        $map = [
            'contact_whatsapp' => ['kontak', 'whatsapp'],
            'contact_email' => ['kontak', 'email'],
            'social_facebook' => ['sosial', 'facebook'],
            'social_twitter' => ['sosial', 'twitter'],
            'social_linkedin' => ['sosial', 'linkedin'],
            'social_instagram' => ['sosial', 'instagram'],
            'footer_about_text' => ['footer', 'about'],
            'footer_contact_note' => ['footer', 'note'],
            'service_section_subtitle' => ['visi_misi', 'subtitle'],
            'service_section_title_line1' => ['visi_misi', 'title'],
            'service_section_title_line2' => ['visi_misi', 'title_highlight'],
            'service_section_vision_text' => ['visi_misi', 'visi'],
            'service_section_mission_intro' => ['visi_misi', 'misi_intro'],
            'about_section_subtitle' => ['tentang', 'subtitle'],
            'about_section_headline' => ['tentang', 'lead'],
            'about_image_path' => ['tentang', 'image_path'],
            'faq_section_subtitle' => ['alur', 'subtitle'],
            'faq_section_title_line1' => ['alur', 'title'],
            'faq_section_title_line2' => ['alur', 'title_highlight'],
            'faq_image_path' => ['alur', 'image_path'],
        ];
        foreach ($map as $key => [$group, $field]) {
            if (isset($old[$key])) {
                $groups[$group][$field] = $old[$key];
            }
        }

        if (isset($old['about_section_title_line1']) || isset($old['about_section_title_line2'])) {
            $groups['tentang']['title'] = trim(($old['about_section_title_line1'] ?? '') . "\n" . ($old['about_section_title_line2'] ?? ''));
        }

        if (isset($old['header_location_text'])) {
            $lines = array_values(array_filter(array_map('trim', preg_split('/\R/', strip_tags($old['header_location_text'])))));
            $groups['kontak']['address_line1'] = $lines[0] ?? '';
            $groups['kontak']['address_line2'] = implode(', ', array_slice($lines, 1));
        }

        $stats = [];
        foreach ([1, 2, 3] as $n) {
            if (isset($old["about_stat_{$n}_value"]) || isset($old["about_stat_{$n}_label"])) {
                $stats[] = ['value' => $old["about_stat_{$n}_value"] ?? '', 'label' => $old["about_stat_{$n}_label"] ?? '', 'auto' => ''];
            }
        }
        if ($stats) {
            $groups['tentang']['stats'] = $stats;
        }

        foreach ($groups as $group => $values) {
            $row = DB::table('site_settings')->where('key', $group)->first();
            $current = $row ? (json_decode((string) $row->value, true) ?: []) : [];
            $merged = array_replace($values, $current); // nilai yang sudah disimpan di versi baru tetap menang
            DB::table('site_settings')->updateOrInsert(['key' => $group], ['value' => json_encode($merged, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), 'updated_at' => $now, 'created_at' => $row->created_at ?? $now]);
        }

        // Path gambar lama yang tersimpan tanpa awalan "storage/" (mis. research/topics/x.jpg)
        $columns = [
            'gallery_items' => ['image_path', 'overlay_link_path'],
            'teachers' => ['photo_path'],
            'blog_posts' => ['image_path'],
            'research_topics' => ['image_path', 'gallery_image_path'],
            'video_gallery_sections' => ['background_image_path'],
            'hero_slides' => ['image_path'],
            'admission_announcements' => ['image_path'],
        ];
        foreach ($columns as $table => $cols) {
            if (!Schema::hasTable($table)) {
                continue;
            }
            foreach ($cols as $col) {
                if (!Schema::hasColumn($table, $col)) {
                    continue;
                }
                foreach (DB::table($table)->whereNotNull($col)->where($col, '!=', '')->get(['id', $col]) as $row) {
                    $p = str_replace('\\', '/', trim($row->{$col}));
                    if (preg_match('~^https?://(localhost|127\.0\.0\.1)(:\d+)?/(.+)$~i', $p, $m)) {
                        $p = $m[3];
                    }
                    if (!Str::startsWith($p, ['http://', 'https://', '/', 'storage/', 'assets/']) && Storage::disk('public')->exists($p)) {
                        $p = 'storage/' . $p;
                    }
                    if ($p !== $row->{$col}) {
                        DB::table($table)->where('id', $row->id)->update([$col => $p]);
                    }
                }
            }
        }

        // Fitur 2FA sudah dihapus
        Schema::dropIfExists('user_totp_devices');
    }

    public function down(): void
    {
        // Data lama tidak dihapus, jadi tidak ada yang perlu dikembalikan.
    }
};
