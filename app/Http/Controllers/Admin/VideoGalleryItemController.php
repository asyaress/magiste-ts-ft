<?php

namespace App\Http\Controllers\Admin;

use App\Models\VideoGalleryItem;
use App\Models\VideoGallerySection;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VideoGalleryItemController extends AdminController
{
    public function index()
    {
        $items = VideoGalleryItem::with('section')->orderBy('sort_order')->orderByDesc('id')->get();
        $sections = VideoGallerySection::orderBy('sort_order')->get();

        return view('admin.video-gallery-items.index', compact('items', 'sections'));
    }

    public function create()
    {
        return view('admin.video-gallery-items.form', [
            'item' => new VideoGalleryItem(['is_active' => true, 'play_icon_class' => 'flaticon-play-button-1', 'animation_delay_ms' => 300, 'sort_order' => (int) VideoGalleryItem::max('sort_order') + 1]),
            'sections' => VideoGallerySection::orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $item = VideoGalleryItem::create($this->validated($request));

        return $this->done($request, 'Video "' . $item->title . '" berhasil ditambahkan.', $this->afterSave($request, $item));
    }

    public function edit(VideoGalleryItem $item)
    {
        $sections = VideoGallerySection::orderBy('sort_order')->get();
        return view('admin.video-gallery-items.form', compact('item', 'sections'));
    }

    public function update(Request $request, VideoGalleryItem $item)
    {
        $item->update($this->validated($request));

        return $this->done($request, 'Video "' . $item->title . '" berhasil diperbarui.', $this->afterSave($request, $item));
    }

    public function destroy(Request $request, VideoGalleryItem $item)
    {
        $item->delete();

        return $this->done($request, 'Video berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'video_gallery_section_id' => ['required', Rule::exists('video_gallery_sections', 'id')],
            'title' => ['required', 'string', 'max:255'],
            'video_url' => ['required', 'url', 'max:2048'],
            'play_icon_class' => ['nullable', 'string', 'max:255'],
            'animation_delay_ms' => ['nullable', 'integer', 'min:0', 'max:60000'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['required', 'boolean'],
        ]);
        $data['play_icon_class'] = $data['play_icon_class'] ?: 'flaticon-play-button-1';
        $data['animation_delay_ms'] = $data['animation_delay_ms'] ?? 300;
        $data['is_active'] = (bool) $data['is_active'];

        return $data;
    }

    private function afterSave(Request $request, VideoGalleryItem $item): string
    {
        return match ($request->input('_after')) {
            'new' => route('admin.video-items.create'),
            'stay' => route('admin.video-items.edit', $item),
            default => route('admin.video-items.index'),
        };
    }
}
