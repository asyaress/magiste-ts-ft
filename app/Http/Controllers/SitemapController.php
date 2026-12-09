<?php

namespace App\Http\Controllers;

use App\Models\GalleryItem;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\SiteSetting;
use App\Models\Teacher;
use Illuminate\Support\Facades\Cache;

/** Sitemap & robots.txt — dibuat otomatis dari halaman yang benar-benar ada. */
class SitemapController extends Controller
{
    public function index()
    {
        $xml = Cache::remember('sitemap:index', 3600, function () {
            $urls = [
                [url('/'), now(), '1.0', 'weekly'],
                [route('about.index'), null, '0.8', 'monthly'],
                [route('teams.index'), Teacher::max('updated_at'), '0.8', 'monthly'],
            ];
            $urls[] = [route('berita.index'), \App\Models\BlogPost::published()->max('published_at'), '0.8', 'weekly'];
            $urls[] = [route('galeri.index'), null, '0.6', 'monthly'];
            $urls[] = [route('riset.index'), null, '0.6', 'monthly'];
            foreach (\App\Models\BlogPost::published()->where('published_at', '<=', now())->get() as $post) {
                $urls[] = [route('berita.show', $post->slug), $post->updated_at, '0.6', 'monthly'];
            }
            foreach (Page::where('is_active', true)->get() as $page) {
                $urls[] = [$page->url, $page->updated_at, '0.7', 'monthly'];
            }

            $out = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
            foreach ($urls as [$loc, $mod, $prio, $freq]) {
                $out .= '  <url><loc>' . e($loc) . '</loc>'
                    . ($mod ? '<lastmod>' . \Illuminate\Support\Carbon::parse($mod)->toAtomString() . '</lastmod>' : '')
                    . "<changefreq>$freq</changefreq><priority>$prio</priority></url>\n";
            }
            return $out . '</urlset>';
        });

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function images()
    {
        $xml = Cache::remember('sitemap:images', 3600, function () {
            $imgs = [];
            foreach (HeroSlide::active()->get() as $s) {
                $imgs[] = [$s->image_url, $s->sub_title ?: strtok($s->title, "\n")];
            }
            foreach (GalleryItem::where('is_active', true)->get() as $g) {
                $imgs[] = [SiteSetting::asset($g->image_path), $g->title];
            }
            $out = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
                . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n"
                . '  <url><loc>' . e(url('/')) . "</loc>\n";
            foreach ($imgs as [$loc, $title]) {
                if ($loc) {
                    $out .= '    <image:image><image:loc>' . e($loc) . '</image:loc>' . ($title ? '<image:title>' . e($title) . '</image:title>' : '') . "</image:image>\n";
                }
            }
            return $out . "  </url>\n</urlset>";
        });

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots()
    {
        $body = app()->environment('production')
            ? "User-agent: *\nDisallow: /admin\n\nSitemap: " . url('sitemap.xml') . "\nSitemap: " . url('sitemap-images.xml') . "\n"
            : "User-agent: *\nDisallow: /\n"; // server uji/staging jangan diindeks Google
        return response($body, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
