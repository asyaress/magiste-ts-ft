<?php

namespace App\Http\Controllers\Admin;

use App\Models\Page;
use App\Models\PageBlock;
use App\Support\HtmlSanitizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/** Halaman statis (Kurikulum, Jadwal, Akreditasi, dst.) dan blok isinya. */
class PageController extends AdminController
{
    private const DIR = 'pages';

    public function index()
    {
        $pages = Page::withCount('blocks')->orderBy('title')->get();
        return view('admin.pages.index', compact('pages'));
    }

    public function edit(Page $page)
    {
        $page->load('blocks');
        return view('admin.pages.form', ['page' => $page, 'types' => PageBlock::TYPES]);
    }

    public function update(Request $request, Page $page)
    {
        $data = $request->validate(array_merge([
            'title' => ['required', 'string', 'max:255'],
            'heading' => ['nullable', 'string', 'max:255'],
            'intro' => ['nullable', 'string', 'max:20000'],
            'meta_description' => ['nullable', 'string', 'max:300'],
            'is_active' => ['required', 'boolean'],
            'blocks' => ['nullable', 'array', 'max:20'],
            'blocks.*.type' => ['required', 'in:' . implode(',', array_keys(PageBlock::TYPES))],
            'blocks.*.title' => ['nullable', 'string', 'max:255'],
            'blocks.*.subtitle' => ['nullable', 'string', 'max:255'],
            'blocks.*.body' => ['nullable', 'string', 'max:20000'],
            'blocks.*.url' => ['nullable', 'string', 'max:2048'],
            'blocks.*.path' => ['nullable', 'string', 'max:500'],
            'blocks.*.source' => ['nullable', 'in:' . implode(',', array_keys(\App\Models\Publication::TYPES))],
            'blocks.*.height' => ['nullable', 'integer', 'min:150', 'max:3000'],
            'blocks.*.file' => ['nullable', 'file', 'max:30720', 'mimetypes:application/pdf,' . self::IMAGE_MIMES],
        ], $this->imageRules('banner')), [
            'blocks.*.file.mimetypes' => 'File blok harus PDF atau gambar.',
            'blocks.*.file.max' => 'File blok maksimal 30 MB.',
        ]);

        $oldFiles = $page->blocks()->pluck('file_path')->push($page->banner_path)->all();
        $blocksIn = $data['blocks'] ?? [];

        // Validasi isi tiap blok sesuai jenisnya
        $errors = [];
        foreach ($blocksIn as $i => $b) {
            $hasFile = $request->hasFile("blocks.$i.file") || !empty($b['path']);
            if (in_array($b['type'], ['pdf', 'image']) && !$hasFile && empty($b['url'])) {
                $errors["blocks.$i.file"] = 'Blok #' . ($i + 1) . ': upload file atau isi URL.';
            }
            if ($b['type'] === 'embed' && empty($b['url'])) {
                $errors["blocks.$i.url"] = 'Blok #' . ($i + 1) . ': URL embed wajib diisi.';
            }
            if (!empty($b['path']) && !Str::startsWith($b['path'], ['storage/', 'assets/'])) {
                $errors["blocks.$i.path"] = 'Path file tidak valid.';
            }
        }
        if ($errors) {
            throw \Illuminate\Validation\ValidationException::withMessages($errors);
        }

        DB::transaction(function () use ($page, $data, $request, $blocksIn) {
            $page->title = $data['title'];
            $page->heading = $data['heading'] ?? null;
            $page->intro = HtmlSanitizer::clean($data['intro'] ?? null);
            $page->meta_description = $data['meta_description'] ?: Str::limit(strip_tags(html_entity_decode((string) $page->intro)), 155) ?: null;
            $page->is_active = (bool) $data['is_active'];
            $page->banner_path = $this->resolveImage($request, 'banner', self::DIR, $page->banner_path);
            $page->save();

            $page->blocks()->delete();
            foreach (array_values($blocksIn) as $i => $b) {
                $origIndex = array_keys($blocksIn)[$i];
                $file = $b['path'] ?? null;
                if ($request->hasFile("blocks.$origIndex.file")) {
                    $file = $this->storeUpload($request->file("blocks.$origIndex.file"), self::DIR, $b['title'] ?? null);
                }
                $page->blocks()->create([
                    'type' => $b['type'],
                    'source' => $b['type'] === 'data' ? ($b['source'] ?? 'penelitian') : null,
                    'title' => $b['title'] ?? null,
                    'subtitle' => $b['subtitle'] ?? null,
                    'body' => $b['type'] === 'text' ? HtmlSanitizer::clean($b['body'] ?? null) : ($b['body'] ?? null),
                    'file_path' => in_array($b['type'], ['pdf', 'image']) ? $file : null,
                    'url' => $b['url'] ?? null,
                    'height' => $b['height'] ?? null,
                    'sort_order' => $i + 1,
                ]);
            }
        });

        $this->cleanupFiles($oldFiles);

        return $this->done($request, 'Halaman "' . $page->title . '" tersimpan.', $request->input('_after') === 'index' ? route('admin.pages.index') : route('admin.pages.edit', $page));
    }
}
