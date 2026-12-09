<?php

namespace App\Http\Controllers\Admin;

use App\Models\BlogPost;
use App\Models\BlogSection;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BlogPostController extends AdminController
{
    private const DIR = 'blog/posts';

    public function index()
    {
        $posts = BlogPost::with('section')->orderBy('sort_order')->orderByDesc('published_at')->orderByDesc('id')->get();
        $sections = BlogSection::orderBy('sort_order')->get();

        return view('admin.blog-posts.index', compact('posts', 'sections'));
    }

    public function create()
    {
        return view('admin.blog-posts.form', [
            'post' => new BlogPost([
                'is_published' => true,
                'published_at' => now(),
                'overlay_icon_class' => 'flaticon-plus',
                'animation_duration_ms' => 1500,
                'sort_order' => 0,
            ]),
            'sections' => BlogSection::orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $post = new BlogPost();
        $this->fill($post, $data, $request);
        $post->save();

        return $this->done($request, 'Berita "' . $post->title . '" berhasil ditambahkan.', $this->afterSave($request, $post));
    }

    public function edit(BlogPost $post)
    {
        $sections = BlogSection::orderBy('sort_order')->get();
        return view('admin.blog-posts.form', compact('post', 'sections'));
    }

    public function update(Request $request, BlogPost $post)
    {
        $data = $this->validated($request);
        $old = $post->image_path;
        $this->fill($post, $data, $request);
        $post->save();
        $this->cleanupFiles([$old]);

        return $this->done($request, 'Berita "' . $post->title . '" berhasil diperbarui.', $this->afterSave($request, $post));
    }

    public function destroy(Request $request, BlogPost $post)
    {
        $file = $post->image_path;
        $post->delete();
        $this->cleanupFiles([$file]);

        return $this->done($request, 'Berita berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate(array_merge([
            'blog_section_id' => ['required', Rule::exists('blog_sections', 'id')],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['nullable', 'string'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'overlay_icon_class' => ['nullable', 'string', 'max:255'],
            'author_name' => ['nullable', 'string', 'max:255'],
            'comment_count' => ['nullable', 'integer', 'min:0'],
            'published_at' => ['nullable', 'date'],
            'is_published' => ['required', 'boolean'],
            'animation_duration_ms' => ['nullable', 'integer', 'min:0', 'max:60000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ], $this->imageRules('image')));
    }

    private function fill(BlogPost $p, array $data, Request $request): void
    {
        $p->blog_section_id = $data['blog_section_id'];
        $p->title = $data['title'];
        $p->slug = $this->slugFrom($data['slug'] ?? null, $data['title']);
        $p->excerpt = $data['excerpt'] ?? null;
        $p->body = \App\Support\HtmlSanitizer::clean($data['body'] ?? null);
        $p->image_alt = $data['image_alt'] ?: $data['title'];
        $p->overlay_icon_class = $data['overlay_icon_class'] ?: 'flaticon-plus';
        $p->author_name = $data['author_name'] ?? null;
        $p->comment_count = $data['comment_count'] ?? 0;
        $p->is_published = (bool) $data['is_published'];
        // Post yang tayang wajib punya tanggal agar muncul di halaman depan.
        $p->published_at = $data['published_at'] ?? ($p->is_published ? now() : null);
        $p->animation_duration_ms = $data['animation_duration_ms'] ?? 1500;
        $p->sort_order = $data['sort_order'] ?? 0;
        $p->image_path = $this->resolveImage($request, 'image', self::DIR, $p->image_path);
    }

    private function afterSave(Request $request, BlogPost $p): string
    {
        return match ($request->input('_after')) {
            'new' => route('admin.blog-posts.create'),
            'stay' => route('admin.blog-posts.edit', $p),
            default => route('admin.blog-posts.index'),
        };
    }
}
