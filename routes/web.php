<?php

use App\Models\TeacherSection;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\AdmissionAnnouncementController;
use App\Http\Controllers\Admin\PublicationController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\Admin\BlogSectionController;
use App\Http\Controllers\Admin\GalleryItemController;
use App\Http\Controllers\Admin\ResearchTopicController;
use App\Http\Controllers\Admin\VideoGalleryItemController;

use App\Http\Controllers\SitemapController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ContentActionController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::get('/sitemap.xml', [SitemapController::class, 'index']);
Route::get('/sitemap-images.xml', [SitemapController::class, 'images']);
Route::get('/robots.txt', [SitemapController::class, 'robots']);

Route::get('/berita', [\App\Http\Controllers\ContentController::class, 'berita'])->name('berita.index');
Route::get('/berita/{slug}', [\App\Http\Controllers\ContentController::class, 'beritaShow'])->name('berita.show');
Route::get('/blog/{slug}', fn (string $slug) => redirect()->route('berita.show', $slug, 301)); // tautan lama
Route::get('/galeri', [\App\Http\Controllers\ContentController::class, 'galeri'])->name('galeri.index');
Route::get('/riset', [\App\Http\Controllers\ContentController::class, 'riset'])->name('riset.index');


Route::get('/', [HomeController::class, 'index'])->name('dashboard');


Route::get('/team', function () {
    $section = TeacherSection::active()
        ->with('teachers')
        ->where('slug', 'dosen-pengajar')   // GANTI dengan slug yang ada di DB
        ->firstOrFail();

    return view('pages.team', compact('section'));
})->name('teams.index');

Route::get('/about', function () {
    return view('pages.about');
})->name('about.index');

Route::get('/struktur-organisasi', [PageController::class, 'show'])->defaults('slug', 'struktur-organisasi')->name('struktur.index');

Route::get('/akreditasi', [PageController::class, 'show'])->defaults('slug', 'akreditasi')->name('akreditasi.index');

Route::get('/kurikulum', [PageController::class, 'show'])->defaults('slug', 'kurikulum')->name('kurikulum.index');

Route::get('/jadwal', [PageController::class, 'show'])->defaults('slug', 'jadwal')->name('jadwal.index');

Route::get('/kalender', [PageController::class, 'show'])->defaults('slug', 'kalender')->name('kalender.index');

Route::get('/mata-kuliah', [PageController::class, 'show'])->defaults('slug', 'mata-kuliah')->name('mata-kuliah.index');

Route::get('/penelitian-pengabdian', [PageController::class, 'show'])->defaults('slug', 'penelitian-pengabdian')->name('penelitiandanpengabdian.index');

Route::get('/kerjasama', [PageController::class, 'show'])->defaults('slug', 'kerjasama')->name('kerjasama.index');

Route::get('/jurnal', [PageController::class, 'show'])->defaults('slug', 'jurnal')->name('jurnal.index');

Route::get('/buku', [PageController::class, 'show'])->defaults('slug', 'buku')->name('buku.index');

Route::get('/hki', [PageController::class, 'show'])->defaults('slug', 'hki')->name('hki.index');




// Login admin
Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AuthController::class, 'show'])->name('login');
    Route::post('/admin/login', [AuthController::class, 'login'])->name('login.attempt');
});
Route::post('/admin/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::prefix('admin')->middleware('auth')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/clear-cache', [DashboardController::class, 'clearCache'])->name('clear-cache');

    // Aksi cepat lintas modul
    Route::post('/content/{module}/{id}/toggle', [ContentActionController::class, 'toggle'])->name('content.toggle');
    Route::post('/content/{module}/reorder', [ContentActionController::class, 'reorder'])->name('content.reorder');

    // Tampilan website
    Route::get('/hero-slides', [HeroSlideController::class, 'index'])->name('hero-slides.index');
    Route::get('/hero-slides/create', [HeroSlideController::class, 'create'])->name('hero-slides.create');
    Route::post('/hero-slides', [HeroSlideController::class, 'store'])->name('hero-slides.store');
    Route::get('/hero-slides/{slide}/edit', [HeroSlideController::class, 'edit'])->name('hero-slides.edit');
    Route::put('/hero-slides/{slide}', [HeroSlideController::class, 'update'])->name('hero-slides.update');
    Route::delete('/hero-slides/{slide}', [HeroSlideController::class, 'destroy'])->name('hero-slides.destroy');

    Route::get('/publications', [PublicationController::class, 'index'])->name('publications.index');
    Route::get('/publications/create', [PublicationController::class, 'create'])->name('publications.create');
    Route::get('/publications/export', [PublicationController::class, 'export'])->name('publications.export');
    Route::post('/publications/import', [PublicationController::class, 'import'])->name('publications.import');
    Route::post('/publications', [PublicationController::class, 'store'])->name('publications.store');
    Route::get('/publications/{publication}/edit', [PublicationController::class, 'edit'])->name('publications.edit');
    Route::put('/publications/{publication}', [PublicationController::class, 'update'])->name('publications.update');
    Route::delete('/publications/{publication}', [PublicationController::class, 'destroy'])->name('publications.destroy');

    Route::get('/faqs', [FaqController::class, 'index'])->name('faqs.index');
    Route::get('/faqs/create', [FaqController::class, 'create'])->name('faqs.create');
    Route::post('/faqs', [FaqController::class, 'store'])->name('faqs.store');
    Route::get('/faqs/{faq}/edit', [FaqController::class, 'edit'])->name('faqs.edit');
    Route::put('/faqs/{faq}', [FaqController::class, 'update'])->name('faqs.update');
    Route::delete('/faqs/{faq}', [FaqController::class, 'destroy'])->name('faqs.destroy');

    Route::get('/announcements', [AdmissionAnnouncementController::class, 'index'])->name('announcements.index');
    Route::get('/announcements/create', [AdmissionAnnouncementController::class, 'create'])->name('announcements.create');
    Route::post('/announcements', [AdmissionAnnouncementController::class, 'store'])->name('announcements.store');
    Route::get('/announcements/{announcement}/edit', [AdmissionAnnouncementController::class, 'edit'])->name('announcements.edit');
    Route::put('/announcements/{announcement}', [AdmissionAnnouncementController::class, 'update'])->name('announcements.update');
    Route::delete('/announcements/{announcement}', [AdmissionAnnouncementController::class, 'destroy'])->name('announcements.destroy');

    Route::get('/pages', [AdminPageController::class, 'index'])->name('pages.index');
    Route::get('/pages/{page}/edit', [AdminPageController::class, 'edit'])->name('pages.edit');
    Route::put('/pages/{page}', [AdminPageController::class, 'update'])->name('pages.update');

    Route::get('/settings', [SettingsController::class, 'edit'])->name('settings.edit');
    Route::put('/settings/{group}', [SettingsController::class, 'update'])->name('settings.update');

    // Media Library
    Route::get('/media', [MediaController::class, 'index'])->name('media.index');
    Route::get('/media/json', [MediaController::class, 'json'])->name('media.json');
    Route::post('/media', [MediaController::class, 'store'])->name('media.store');
    Route::delete('/media', [MediaController::class, 'destroy'])->name('media.destroy');

    Route::get('/research-topics', [ResearchTopicController::class, 'index'])->name('research-topics.index');
    Route::get('/research-topics/create', [ResearchTopicController::class, 'create'])->name('research-topics.create');
    Route::post('/research-topics', [ResearchTopicController::class, 'store'])->name('research-topics.store');
    Route::get('/research-topics/{topic}/edit', [ResearchTopicController::class, 'edit'])->name('research-topics.edit');
    Route::put('/research-topics/{topic}', [ResearchTopicController::class, 'update'])->name('research-topics.update');
    Route::delete('/research-topics/{topic}', [ResearchTopicController::class, 'destroy'])->name('research-topics.destroy');

    Route::get('/video-gallery-items', [VideoGalleryItemController::class, 'index'])->name('video-items.index');
    Route::get('/video-gallery-items/create', [VideoGalleryItemController::class, 'create'])->name('video-items.create');
    Route::post('/video-gallery-items', [VideoGalleryItemController::class, 'store'])->name('video-items.store');
    Route::get('/video-gallery-items/{item}/edit', [VideoGalleryItemController::class, 'edit'])->name('video-items.edit');
    Route::put('/video-gallery-items/{item}', [VideoGalleryItemController::class, 'update'])->name('video-items.update');
    Route::delete('/video-gallery-items/{item}', [VideoGalleryItemController::class, 'destroy'])->name('video-items.destroy');

    Route::get('/gallery-items', [GalleryItemController::class, 'index'])->name('gallery-items.index');
    Route::get('/gallery-items/create', [GalleryItemController::class, 'create'])->name('gallery-items.create');
    Route::post('/gallery-items/bulk', [GalleryItemController::class, 'bulkStore'])->name('gallery-items.bulk');
    Route::post('/gallery-items', [GalleryItemController::class, 'store'])->name('gallery-items.store');
    Route::get('/gallery-items/{item}/edit', [GalleryItemController::class, 'edit'])->name('gallery-items.edit');
    Route::put('/gallery-items/{item}', [GalleryItemController::class, 'update'])->name('gallery-items.update');
    Route::delete('/gallery-items/{item}', [GalleryItemController::class, 'destroy'])->name('gallery-items.destroy');

    Route::get('/teachers', [TeacherController::class, 'index'])->name('teachers.index');
    Route::get('/teachers/create', [TeacherController::class, 'create'])->name('teachers.create');
    Route::post('/teachers', [TeacherController::class, 'store'])->name('teachers.store');
    Route::get('/teachers/{teacher}/edit', [TeacherController::class, 'edit'])->name('teachers.edit');
    Route::put('/teachers/{teacher}', [TeacherController::class, 'update'])->name('teachers.update');
    Route::delete('/teachers/{teacher}', [TeacherController::class, 'destroy'])->name('teachers.destroy');

    Route::get('/blog-posts', [BlogPostController::class, 'index'])->name('blog-posts.index');
    Route::get('/blog-posts/create', [BlogPostController::class, 'create'])->name('blog-posts.create');
    Route::post('/blog-posts', [BlogPostController::class, 'store'])->name('blog-posts.store');
    Route::get('/blog-posts/{post}/edit', [BlogPostController::class, 'edit'])->name('blog-posts.edit');
    Route::put('/blog-posts/{post}', [BlogPostController::class, 'update'])->name('blog-posts.update');
    Route::delete('/blog-posts/{post}', [BlogPostController::class, 'destroy'])->name('blog-posts.destroy');

    Route::get('/blog-sections', [BlogSectionController::class, 'index'])->name('blog-sections.index');
    Route::post('/blog-sections', [BlogSectionController::class, 'store'])->name('blog-sections.store');
    Route::put('/blog-sections/{section}', [BlogSectionController::class, 'update'])->name('blog-sections.update');
    Route::delete('/blog-sections/{section}', [BlogSectionController::class, 'destroy'])->name('blog-sections.destroy');
});
