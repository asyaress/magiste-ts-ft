<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\GallerySection;
use App\Models\ResearchSection;

/** Halaman daftar: Berita, Galeri, Riset (tombol "Lihat semua" di beranda). */
class ContentController extends Controller
{
    public function berita()
    {
        $posts = BlogPost::published()->where('published_at', '<=', now())
            ->orderByDesc('published_at')->orderBy('sort_order')->paginate(9);

        return view('pages.berita.index', compact('posts'));
    }

    public function beritaShow(string $slug)
    {
        $post = BlogPost::published()->where('published_at', '<=', now())->where('slug', $slug)->firstOrFail();
        $others = BlogPost::published()->where('published_at', '<=', now())->whereKeyNot($post->id)
            ->orderByDesc('published_at')->limit(3)->get();

        return view('pages.berita.show', compact('post', 'others'));
    }

    public function galeri()
    {
        $section = GallerySection::with('items')->active()->where('slug', 'galeri')->first();
        return view('pages.galeri', compact('section'));
    }

    public function riset()
    {
        $section = ResearchSection::with('topics')->active()->where('slug', 'riset-tesis')->first();
        return view('pages.riset', compact('section'));
    }
}
