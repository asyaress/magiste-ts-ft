<?php

namespace App\Http\Controllers\Admin;

use App\Models\AdmissionAnnouncement;
use Illuminate\Http\Request;

class AdmissionAnnouncementController extends AdminController
{
    private const DIR = 'announcements';

    public function index()
    {
        $items = AdmissionAnnouncement::orderBy('sort_order')->orderByDesc('id')->get();
        $current = $items->first(fn ($a) => $a->is_active);
        return view('admin.admission-announcements.index', compact('items', 'current'));
    }

    public function create()
    {
        return view('admin.admission-announcements.form', ['item' => new AdmissionAnnouncement(['is_active' => true])]);
    }

    public function store(Request $request)
    {
        $item = new AdmissionAnnouncement(['sort_order' => (int) AdmissionAnnouncement::max('sort_order') + 1]);
        $this->fill($item, $request);
        $item->save();

        return $this->done($request, 'Popup "' . $item->title . '" ditambahkan.', $this->after($request, $item));
    }

    public function edit(AdmissionAnnouncement $announcement)
    {
        return view('admin.admission-announcements.form', ['item' => $announcement]);
    }

    public function update(Request $request, AdmissionAnnouncement $announcement)
    {
        $old = $announcement->image_path;
        $this->fill($announcement, $request);
        $announcement->save();
        $this->cleanupFiles([$old]);

        return $this->done($request, 'Popup "' . $announcement->title . '" diperbarui.', $this->after($request, $announcement));
    }

    public function destroy(Request $request, AdmissionAnnouncement $announcement)
    {
        $file = $announcement->image_path;
        $announcement->delete();
        $this->cleanupFiles([$file]);

        return $this->done($request, 'Popup dihapus.');
    }

    private function fill(AdmissionAnnouncement $item, Request $request): void
    {
        $data = $request->validate(array_merge([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'button_text' => ['nullable', 'string', 'max:120'],
            'button_url' => ['nullable', 'string', 'max:2048', 'required_with:button_text'],
            'is_active' => ['required', 'boolean'],
        ], $this->imageRules('image', false)));

        $item->fill(collect($data)->only(['title', 'subtitle', 'image_alt', 'button_text', 'button_url'])->all());
        $item->is_active = (bool) $data['is_active'];
        $item->image_path = $this->resolveImage($request, 'image', self::DIR, $item->image_path);
    }

    private function after(Request $request, AdmissionAnnouncement $item): string
    {
        return match ($request->input('_after')) {
            'new' => route('admin.announcements.create'),
            'stay' => route('admin.announcements.edit', $item),
            default => route('admin.announcements.index'),
        };
    }
}
