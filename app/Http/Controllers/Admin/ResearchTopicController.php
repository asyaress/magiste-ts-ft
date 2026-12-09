<?php

namespace App\Http\Controllers\Admin;

use App\Models\ResearchSection;
use App\Models\ResearchTopic;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ResearchTopicController extends AdminController
{
    private const DIR = 'research/topics';

    public function index()
    {
        $topics = ResearchTopic::with('section')->orderBy('sort_order')->orderByDesc('id')->get();
        $sections = ResearchSection::orderBy('sort_order')->get();

        return view('admin.research-topics.index', compact('topics', 'sections'));
    }

    public function create()
    {
        return view('admin.research-topics.form', [
            'topic' => new ResearchTopic(['is_active' => true, 'animation_delay_ms' => 0, 'sort_order' => (int) ResearchTopic::max('sort_order') + 1]),
            'sections' => ResearchSection::orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $topic = new ResearchTopic();
        $this->fill($topic, $data, $request);
        $topic->save();

        return $this->done($request, 'Topik riset "' . $topic->title . '" berhasil ditambahkan.', $this->afterSave($request, $topic));
    }

    public function edit(ResearchTopic $topic)
    {
        $sections = ResearchSection::orderBy('sort_order')->get();
        return view('admin.research-topics.form', compact('topic', 'sections'));
    }

    public function update(Request $request, ResearchTopic $topic)
    {
        $data = $this->validated($request);
        $old = [$topic->image_path, $topic->gallery_image_path];
        $this->fill($topic, $data, $request);
        $topic->save();
        $this->cleanupFiles($old);

        return $this->done($request, 'Topik riset "' . $topic->title . '" berhasil diperbarui.', $this->afterSave($request, $topic));
    }

    public function destroy(Request $request, ResearchTopic $topic)
    {
        $files = [$topic->image_path, $topic->gallery_image_path];
        $topic->delete();
        $this->cleanupFiles($files);

        return $this->done($request, 'Topik riset berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate(array_merge([
            'research_section_id' => ['required', Rule::exists('research_sections', 'id')],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'icon_class' => ['nullable', 'string', 'max:255'],
            'bg_color_class' => ['nullable', 'string', 'max:255'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'animation_delay_ms' => ['nullable', 'integer', 'min:0', 'max:60000'],
            'is_active' => ['required', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ], $this->imageRules('image'), $this->imageRules('gallery_image')));
    }

    private function fill(ResearchTopic $t, array $data, Request $request): void
    {
        $t->research_section_id = $data['research_section_id'];
        $t->title = $data['title'];
        $t->slug = $this->slugFrom($data['slug'] ?? null, $data['title']);
        $t->description = $data['description'] ?? null;
        $t->icon_class = $data['icon_class'] ?? null;
        $t->bg_color_class = $data['bg_color_class'] ?? null;
        $t->image_alt = $data['image_alt'] ?: $data['title'];
        $t->animation_delay_ms = $data['animation_delay_ms'] ?? 0;
        $t->is_active = (bool) $data['is_active'];
        $t->sort_order = $data['sort_order'];
        $t->image_path = $this->resolveImage($request, 'image', self::DIR, $t->image_path);
        $t->gallery_image_path = $this->resolveImage($request, 'gallery_image', self::DIR, $t->gallery_image_path);
    }

    private function afterSave(Request $request, ResearchTopic $t): string
    {
        return match ($request->input('_after')) {
            'new' => route('admin.research-topics.create'),
            'stay' => route('admin.research-topics.edit', $t),
            default => route('admin.research-topics.index'),
        };
    }
}
