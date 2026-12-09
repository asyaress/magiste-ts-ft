<?php

namespace App\Http\Controllers\Admin;

use App\Models\BlogPost;
use App\Models\GalleryItem;
use App\Models\ResearchTopic;
use App\Models\Teacher;
use App\Models\VideoGalleryItem;
use App\Support\AdminRegistry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;

class DashboardController extends AdminController
{
    public function index()
    {
        $stats = [
            ['label' => 'Galeri', 'icon' => 'fa-images', 'color' => 'violet', 'route' => 'admin.gallery-items.index',
                'total' => GalleryItem::count(), 'active' => GalleryItem::where('is_active', true)->count()],
            ['label' => 'Dosen', 'icon' => 'fa-chalkboard-teacher', 'color' => 'blue', 'route' => 'admin.teachers.index',
                'total' => Teacher::count(), 'active' => Teacher::where('is_active', true)->count()],
            ['label' => 'Berita', 'icon' => 'fa-newspaper', 'color' => 'amber', 'route' => 'admin.blog-posts.index',
                'total' => BlogPost::count(), 'active' => BlogPost::where('is_published', true)->count()],
            ['label' => 'Riset', 'icon' => 'fa-flask', 'color' => 'green', 'route' => 'admin.research-topics.index',
                'total' => ResearchTopic::count(), 'active' => ResearchTopic::where('is_active', true)->count()],
            ['label' => 'Video', 'icon' => 'fa-play-circle', 'color' => 'rose', 'route' => 'admin.video-items.index',
                'total' => VideoGalleryItem::count(), 'active' => VideoGalleryItem::where('is_active', true)->count()],
        ];

        // Pemeriksaan kualitas konten: hal-hal yang sering terlewat saat upload.
        $issues = collect();
        foreach (Teacher::whereNull('photo_path')->get() as $t) {
            $issues->push(['type' => 'Dosen', 'title' => $t->name, 'msg' => 'Belum ada foto', 'url' => route('admin.teachers.edit', $t)]);
        }
        foreach (BlogPost::whereNull('image_path')->get() as $p) {
            $issues->push(['type' => 'Berita', 'title' => $p->title, 'msg' => 'Belum ada gambar sampul', 'url' => route('admin.blog-posts.edit', $p)]);
        }
        foreach (BlogPost::where('is_published', true)->whereNull('excerpt')->get() as $p) {
            $issues->push(['type' => 'Berita', 'title' => $p->title, 'msg' => 'Ringkasan (excerpt) masih kosong', 'url' => route('admin.blog-posts.edit', $p)]);
        }

        $disk = Storage::disk('public');
        $heavy = collect($disk->allFiles())
            ->filter(fn ($f) => preg_match('/\.(jpe?g|png|webp|gif)$/i', $f))
            ->map(fn ($f) => ['path' => 'storage/' . $f, 'size' => $disk->size($f)])
            ->filter(fn ($f) => $f['size'] > 800 * 1024)
            ->sortByDesc('size')->take(8)->values();
        foreach ($heavy as $h) {
            $issues->push(['type' => 'Media', 'title' => basename($h['path']), 'msg' => 'File besar (' . round($h['size'] / 1024) . ' KB) — memperlambat website', 'url' => route('admin.media.index', ['q' => basename($h['path'])])]);
        }

        $recent = collect()
            ->merge(GalleryItem::latest('updated_at')->take(5)->get()->map(fn ($i) => ['type' => 'Galeri', 'title' => $i->title, 'img' => $i->image_path, 'at' => $i->updated_at, 'url' => route('admin.gallery-items.edit', $i)]))
            ->merge(Teacher::latest('updated_at')->take(5)->get()->map(fn ($i) => ['type' => 'Dosen', 'title' => $i->name, 'img' => $i->photo_path, 'at' => $i->updated_at, 'url' => route('admin.teachers.edit', $i)]))
            ->merge(BlogPost::latest('updated_at')->take(5)->get()->map(fn ($i) => ['type' => 'Berita', 'title' => $i->title, 'img' => $i->image_path, 'at' => $i->updated_at, 'url' => route('admin.blog-posts.edit', $i)]))
            ->merge(ResearchTopic::latest('updated_at')->take(5)->get()->map(fn ($i) => ['type' => 'Riset', 'title' => $i->title, 'img' => $i->image_path, 'at' => $i->updated_at, 'url' => route('admin.research-topics.edit', $i)]))
            ->sortByDesc('at')->take(8)->values();

        $storageBytes = collect($disk->allFiles())->sum(fn ($f) => $disk->size($f));
        $fileCount = count($disk->allFiles());

        return view('admin.dashboard', compact('stats', 'issues', 'recent', 'storageBytes', 'fileCount'));
    }

    public function clearCache(Request $request)
    {
        AdminRegistry::flushFrontendCache();
        Artisan::call('view:clear');

        return $this->done($request, 'Cache website dibersihkan. Perubahan langsung tampil di halaman depan.');
    }
}
