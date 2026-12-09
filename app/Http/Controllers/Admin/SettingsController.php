<?php

namespace App\Http\Controllers\Admin;

use App\Models\SiteSetting;
use Illuminate\Http\Request;

/** Pengaturan Situs: kontak & sosial media, tentang & statistik, visi-misi, alur pendaftaran, footer. */
class SettingsController extends AdminController
{
    public const TABS = [
        'beranda' => ['Beranda', 'fa-home'],
        'kontak' => ['Kontak & Sosial Media', 'fa-address-book'],
        'tentang' => ['Tentang & Statistik', 'fa-chart-bar'],
        'visi_misi' => ['Visi & Misi', 'fa-bullseye'],
        'alur' => ['Section Alur Pendaftaran', 'fa-list-ol'],
        'footer' => ['Footer', 'fa-shoe-prints'],
    ];

    public function edit(Request $request)
    {
        $tab = array_key_exists($request->query('tab'), self::TABS) ? $request->query('tab') : 'beranda';
        $s = SiteSetting::all_groups();

        return view('admin.settings.edit', ['tab' => $tab, 'tabs' => self::TABS, 's' => $s]);
    }

    public function update(Request $request, string $group)
    {
        abort_unless(array_key_exists($group, self::TABS), 404);
        $current = SiteSetting::group($group);

        switch ($group) {
            case 'kontak':
                $k = $request->validate([
                    'institution' => ['nullable', 'string', 'max:255'],
                    'address_line1' => ['nullable', 'string', 'max:255'],
                    'address_line2' => ['nullable', 'string', 'max:255'],
                    'whatsapp' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\-\s()]+$/'],
                    'email' => ['nullable', 'email', 'max:255'],
                    'ruang_kuliah' => ['nullable', 'string', 'max:255'],
                    'ruang_akademik' => ['nullable', 'string', 'max:255'],
                    'maps_url' => ['nullable', 'url', 'max:2048'],
                    'sosial' => ['nullable', 'array'],
                    'sosial.*' => ['nullable', 'url', 'max:2048'],
                ], ['whatsapp.regex' => 'Nomor WhatsApp hanya boleh berisi angka, spasi, +, -, dan tanda kurung.']);
                $sosial = array_intersect_key($k['sosial'] ?? [], SiteSetting::DEFAULTS['sosial']);
                unset($k['sosial']);
                SiteSetting::saveGroup('kontak', $this->strings($k, SiteSetting::DEFAULTS['kontak']));
                SiteSetting::saveGroup('sosial', $this->strings($sosial, SiteSetting::DEFAULTS['sosial']));
                break;

            case 'tentang':
                $d = $request->validate(array_merge([
                    'subtitle' => ['nullable', 'string', 'max:100'],
                    'title' => ['required', 'string', 'max:255'],
                    'lead' => ['nullable', 'string', 'max:500'],
                    'stats' => ['nullable', 'array', 'max:6'],
                    'stats.*.value' => ['nullable', 'string', 'max:20'],
                    'stats.*.label' => ['required', 'string', 'max:60'],
                    'stats.*.auto' => ['nullable', 'in:' . implode(',', array_keys(SiteSetting::AUTO_STATS))],
                ], $this->imageRules('image')), ['stats.*.label.required' => 'Label statistik wajib diisi.']);
                $image = $this->resolveImage($request, 'image', 'site', $current['image_path'] ?? null);
                $stats = $d['stats'] ?? [];
                ksort($stats); // validated() bisa mengacak urutan bila ada isian yang dikosongkan
                SiteSetting::saveGroup('tentang', [
                    'subtitle' => $d['subtitle'] ?? '',
                    'title' => $d['title'],
                    'lead' => $d['lead'] ?? '',
                    'image_path' => $image,
                    'stats' => array_values(array_map(fn ($s) => ['value' => $s['value'] ?? '', 'label' => $s['label'], 'auto' => $s['auto'] ?? ''], $stats)),
                ]);
                $this->cleanupFiles([$current['image_path'] ?? null]);
                break;

            case 'visi_misi':
                $d = $request->validate([
                    'subtitle' => ['nullable', 'string', 'max:100'],
                    'title' => ['required', 'string', 'max:255'],
                    'title_highlight' => ['nullable', 'string', 'max:255'],
                    'visi' => ['required', 'string', 'max:2000'],
                    'misi_intro' => ['nullable', 'string', 'max:1000'],
                    'misi' => ['nullable', 'array', 'max:9'],
                    'misi.*.icon' => ['nullable', 'string', 'max:60'],
                    'misi.*.title' => ['required', 'string', 'max:120'],
                    'misi.*.text' => ['nullable', 'string', 'max:600'],
                ], ['misi.*.title.required' => 'Judul misi wajib diisi.']);
                $misi = $d['misi'] ?? [];
                ksort($misi);
                $d['misi'] = array_values(array_map(fn ($m) => ['icon' => $m['icon'] ?? '', 'title' => $m['title'], 'text' => $m['text'] ?? ''], $misi));
                SiteSetting::saveGroup('visi_misi', $this->strings($d, SiteSetting::DEFAULTS['visi_misi']));
                break;

            case 'alur':
                $d = $request->validate(array_merge([
                    'subtitle' => ['nullable', 'string', 'max:100'],
                    'title' => ['required', 'string', 'max:255'],
                    'title_highlight' => ['nullable', 'string', 'max:255'],
                ], $this->imageRules('image')));
                $image = $this->resolveImage($request, 'image', 'site', $current['image_path'] ?? null);
                SiteSetting::saveGroup('alur', [
                    'subtitle' => $d['subtitle'] ?? '', 'title' => $d['title'], 'title_highlight' => $d['title_highlight'] ?? '', 'image_path' => $image,
                ]);
                $this->cleanupFiles([$current['image_path'] ?? null]);
                break;

            case 'beranda':
                $d = $request->validate([
                    'info_show' => ['required', 'boolean'],
                    'info' => ['nullable', 'array', 'max:4'],
                    'info.*.icon' => ['nullable', 'string', 'max:40'],
                    'info.*.value' => ['required', 'string', 'max:40'],
                    'info.*.label' => ['nullable', 'string', 'max:80'],
                    'info.*.url' => ['nullable', 'string', 'max:2048'],
                    'capaian_show' => ['required', 'boolean'],
                    'capaian_subtitle' => ['nullable', 'string', 'max:100'],
                    'capaian_title' => ['nullable', 'string', 'max:255'],
                    'cta_show' => ['required', 'boolean'],
                    'cta_title' => ['nullable', 'string', 'max:255'],
                    'cta_text' => ['nullable', 'string', 'max:500'],
                    'cta_btn_text' => ['nullable', 'string', 'max:60'],
                    'cta_btn_url' => ['nullable', 'string', 'max:2048'],
                    'wa_float' => ['required', 'boolean'],
                    'wa_message' => ['nullable', 'string', 'max:300'],
                ], ['info.*.value.required' => 'Teks utama info wajib diisi.']);
                $info = $d['info'] ?? [];
                ksort($info);
                $d['info'] = array_values(array_map(fn ($i) => ['icon' => $i['icon'] ?? 'fa-check', 'value' => $i['value'], 'label' => $i['label'] ?? '', 'url' => $i['url'] ?? ''], $info));
                foreach (['info_show', 'capaian_show', 'cta_show', 'wa_float'] as $b) {
                    $d[$b] = $d[$b] ? '1' : '0';
                }
                SiteSetting::saveGroup('beranda', $this->strings($d, SiteSetting::DEFAULTS['beranda']));
                break;

            case 'footer':
                $d = $request->validate([
                    'about' => ['nullable', 'string', 'max:1000'],
                    'note' => ['nullable', 'string', 'max:500'],
                    'copyright' => ['nullable', 'string', 'max:255'],
                ]);
                SiteSetting::saveGroup('footer', $this->strings($d, SiteSetting::DEFAULTS['footer']));
                break;
        }

        return $this->done($request, self::TABS[$group][0] . ' tersimpan.', route('admin.settings.edit', ['tab' => $group]));
    }

    /** Pastikan semua kunci ada (string kosong bila dikosongkan). */
    private function strings(array $data, array $defaults): array
    {
        $out = [];
        foreach ($defaults as $key => $def) {
            $out[$key] = array_key_exists($key, $data) ? ($data[$key] ?? '') : (is_array($def) ? [] : '');
        }
        return $out;
    }
}
