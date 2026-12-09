<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GallerySection;
use App\Models\GalleryItem;
use App\Models\BlogSection;
use App\Models\Faq;
use App\Models\HeroSlide;

use App\Models\TeacherSection;
use App\Models\ResearchSection;
use App\Models\VideoGallerySection;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index()
    {
        $researchSection = Cache::remember('research:section:riset-tesis', 3600, function () {
            return ResearchSection::with('topics')
                ->active()
                ->where('slug', 'riset-tesis')
                ->first();
        });

        $videoSection = Cache::remember('video:section:video-gallery', 3600, function () {
            return VideoGallerySection::with('items')
                ->active()
                ->where('slug', 'video-gallery')
                ->first();
        });

        // Galeri beranda: judul dari section "galeri", foto dari SEMUA section galeri yang aktif.
        $gallerySection = Cache::remember('gallery:section:galeri', 3600, function () {
            $section = GallerySection::active()->where('slug', 'galeri')->first()
                ?? GallerySection::active()->orderBy('sort_order')->first();
            return $section?->setRelation('items', GalleryItem::visible()->limit(6)->get());
        });

        $teacherSection = Cache::remember('teacher:section:dosen-pengajar', 3600, function () {
            return TeacherSection::with('teachers')
                ->active()
                ->where('slug', 'dosen-pengajar')
                ->first();
        });

        $blogSection = Cache::remember('blog:section:blog-latest', 3600, function () {
            return BlogSection::with([
                'posts' => function ($q) {
                    $q->published()->orderByDesc('published_at')->orderBy('sort_order');
                }
            ])->active()->where('slug', 'blog-latest')->first();
        });

        $heroSlides = Cache::rememberForever('site:hero', fn () => HeroSlide::active()->get());
        $faqs = Cache::rememberForever('site:faq', fn () => Faq::active()->get());

        return view('pages.home', compact('researchSection', 'videoSection', 'gallerySection', 'teacherSection', 'blogSection', 'heroSlides', 'faqs'));
    }
}
