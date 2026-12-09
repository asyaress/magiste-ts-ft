<?php

namespace App\Http\Controllers\Admin;

use App\Models\GalleryItem;
use App\Models\GallerySection;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class GalleryItemController extends AdminController
{
    private const DIR = 'gallery/items';
    private const DEFAULT_COLS = 'col-xl-4 col-lg-6 col-md-6';

    public function index()
    {
        $items = GalleryItem::with('section')->orderBy('sort_order')->orderByDesc('id')->get();
        $sections = GallerySection::orderBy('sort_order')->get();

        return view('admin.gallery-items.index', compact('items', 'sections'));
    }

    public function create()
    {
        return view('admin.gallery-items.form', [
            'item' => new GalleryItem(['is_active' => true, 'col_classes' => self::DEFAULT_COLS, 'sort_order' => (int) GalleryItem::max('sort_order') + 1]),
            'sections' => GallerySection::orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, true);
        $item = new GalleryItem();
        $this->fill($item, $data, $request);
        $item->save();

        return $this->done($request, 'Item galeri "' . $item->title . '" berhasil ditambahkan.', $this->afterSave($request, $item));
    }

    /** Upload banyak gambar sekaligus: tiap gambar menjadi satu item galeri. */
    public function bulkStore(Request $request)
    {
        $request->validate([
            'gallery_section_id' => ['required', Rule::exists('gallery_sections', 'id')],
            'category_label' => ['nullable', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
            'images' => ['required', 'array', 'max:30'],
            'images.*' => ['file', 'max:' . self::MAX_KB, 'mimetypes:' . self::IMAGE_MIMES],
            'titles' => ['nullable', 'array'],
            'titles.*' => ['nullable', 'string', 'max:255'],
        ]);

        $order = (int) GalleryItem::max('sort_order');
        $titles = $request->input('titles', []);
        foreach ($request->file('images') as $i => $file) {
            $title = trim($titles[$i] ?? '') ?: Str::headline(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
            GalleryItem::create([
                'gallery_section_id' => $request->gallery_section_id,
                'title' => $title,
                'slug' => $this->slugFrom(null, $title),
                'category_label' => $request->category_label,
                'image_path' => $this->storeUpload($file, self::DIR, $title),
                'image_alt' => $title,
                'col_classes' => self::DEFAULT_COLS,
                'sort_order' => ++$order,
                'is_active' => $request->boolean('is_active'),
            ]);
        }

        return $this->done($request, count($request->file('images')) . ' gambar berhasil ditambahkan ke galeri.', route('admin.gallery-items.index'));
    }

    public function edit(GalleryItem $item)
    {
        $sections = GallerySection::orderBy('sort_order')->get();
        return view('admin.gallery-items.form', compact('item', 'sections'));
    }

    public function update(Request $request, GalleryItem $item)
    {
        $data = $this->validated($request, false);
        $old = [$item->image_path, $item->overlay_link_path];
        $this->fill($item, $data, $request);

        if (!$item->image_path) {
            return back()->withErrors(['image' => 'Gambar utama wajib ada.'])->withInput();
        }

        $item->save();
        $this->cleanupFiles($old);

        return $this->done($request, 'Item galeri "' . $item->title . '" berhasil diperbarui.', $this->afterSave($request, $item));
    }

    public function destroy(Request $request, GalleryItem $item)
    {
        $files = [$item->image_path, $item->overlay_link_path];
        $item->delete();
        $this->cleanupFiles($files);

        return $this->done($request, 'Item galeri berhasil dihapus.');
    }

    private function validated(Request $request, bool $creating): array
    {
        return $request->validate(array_merge([
            'gallery_section_id' => ['required', Rule::exists('gallery_sections', 'id')],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'category_label' => ['nullable', 'string', 'max:255'],
            'icon_class' => ['nullable', 'string', 'max:255'],
            'icon_color_class' => ['nullable', 'string', 'max:255'],
            'col_classes' => ['nullable', 'string', 'max:255'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'overlay_link_url' => ['nullable', 'url', 'max:2048'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['required', 'boolean'],
        ], $this->imageRules('image', $creating), $this->imageRules('overlay_image')));
    }

    private function fill(GalleryItem $item, array $data, Request $request): void
    {
        $item->gallery_section_id = $data['gallery_section_id'];
        $item->title = $data['title'];
        $item->slug = $this->slugFrom($data['slug'] ?? null, $data['title']);
        $item->category_label = $data['category_label'] ?? null;
        $item->icon_class = $data['icon_class'] ?? null;
        $item->icon_color_class = $data['icon_color_class'] ?? null;
        $item->col_classes = $data['col_classes'] ?: self::DEFAULT_COLS;
        $item->image_alt = $data['image_alt'] ?: $data['title'];
        $item->sort_order = $data['sort_order'];
        $item->is_active = (bool) $data['is_active'];
        $item->image_path = $this->resolveImage($request, 'image', self::DIR, $item->image_path);

        $overlay = $this->resolveImage($request, 'overlay_image', self::DIR, $item->overlay_link_path);
        if (!$request->hasFile('overlay_image') && !$request->filled('overlay_image_library') && !empty($data['overlay_link_url'])) {
            $overlay = $data['overlay_link_url'];
        }
        $item->overlay_link_path = $overlay;
    }

    private function afterSave(Request $request, GalleryItem $item): string
    {
        return match ($request->input('_after')) {
            'new' => route('admin.gallery-items.create'),
            'stay' => route('admin.gallery-items.edit', $item),
            default => route('admin.gallery-items.index'),
        };
    }
}
