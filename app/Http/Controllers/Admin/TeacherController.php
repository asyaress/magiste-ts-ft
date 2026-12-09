<?php

namespace App\Http\Controllers\Admin;

use App\Models\Teacher;
use App\Models\TeacherSection;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TeacherController extends AdminController
{
    private const DIR = 'teachers';

    public function index()
    {
        $teachers = Teacher::with('section')->orderBy('sort_order')->orderByDesc('id')->get();
        $sections = TeacherSection::orderBy('sort_order')->get();

        return view('admin.teachers.index', compact('teachers', 'sections'));
    }

    public function create()
    {
        return view('admin.teachers.form', [
            'teacher' => new Teacher([
                'is_active' => true,
                'col_classes' => 'col-xl-3 col-lg-6 col-md-6',
                'wow_animation_class' => 'wow fadeInUp',
                'animation_delay_ms' => 100,
                'animation_duration_ms' => 1500,
                'sort_order' => (int) Teacher::max('sort_order') + 1,
            ]),
            'sections' => TeacherSection::orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $teacher = new Teacher();
        $this->fill($teacher, $data, $request);
        $teacher->save();

        return $this->done($request, 'Dosen "' . $teacher->name . '" berhasil ditambahkan.', $this->afterSave($request, $teacher));
    }

    public function edit(Teacher $teacher)
    {
        $sections = TeacherSection::orderBy('sort_order')->get();
        return view('admin.teachers.form', compact('teacher', 'sections'));
    }

    public function update(Request $request, Teacher $teacher)
    {
        $data = $this->validated($request);
        $old = $teacher->photo_path;
        $this->fill($teacher, $data, $request);
        $teacher->save();
        $this->cleanupFiles([$old]);

        return $this->done($request, 'Data dosen "' . $teacher->name . '" berhasil diperbarui.', $this->afterSave($request, $teacher));
    }

    public function destroy(Request $request, Teacher $teacher)
    {
        $file = $teacher->photo_path;
        $teacher->delete();
        $this->cleanupFiles([$file]);

        return $this->done($request, 'Data dosen berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate(array_merge([
            'teacher_section_id' => ['required', Rule::exists('teacher_sections', 'id')],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'photo_alt' => ['nullable', 'string', 'max:255'],
            'profile_url' => ['nullable', 'url', 'max:2048'],
            'linkedin_url' => ['nullable', 'url', 'max:2048'],
            'scholar_url' => ['nullable', 'url', 'max:2048'],
            'website_url' => ['nullable', 'url', 'max:2048'],
            'col_classes' => ['nullable', 'string', 'max:255'],
            'wow_animation_class' => ['nullable', 'string', 'max:255'],
            'animation_delay_ms' => ['nullable', 'integer', 'min:0', 'max:60000'],
            'animation_duration_ms' => ['nullable', 'integer', 'min:0', 'max:60000'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['required', 'boolean'],
        ], $this->imageRules('photo')));
    }

    private function fill(Teacher $t, array $data, Request $request): void
    {
        $t->teacher_section_id = $data['teacher_section_id'];
        $t->name = $data['name'];
        $t->slug = $this->slugFrom($data['slug'] ?? null, $data['name']);
        $t->tagline = $data['tagline'] ?? null;
        $t->photo_alt = $data['photo_alt'] ?: $data['name'];
        $t->profile_url = $data['profile_url'] ?? null;
        $t->linkedin_url = $data['linkedin_url'] ?? null;
        $t->scholar_url = $data['scholar_url'] ?? null;
        $t->website_url = $data['website_url'] ?? null;
        $t->col_classes = $data['col_classes'] ?: 'col-xl-3 col-lg-6 col-md-6';
        $t->wow_animation_class = $data['wow_animation_class'] ?: 'wow fadeInUp';
        $t->animation_delay_ms = $data['animation_delay_ms'] ?? 100;
        $t->animation_duration_ms = $data['animation_duration_ms'] ?? 1500;
        $t->sort_order = $data['sort_order'];
        $t->is_active = (bool) $data['is_active'];
        $t->photo_path = $this->resolveImage($request, 'photo', self::DIR, $t->photo_path);
    }

    private function afterSave(Request $request, Teacher $t): string
    {
        return match ($request->input('_after')) {
            'new' => route('admin.teachers.create'),
            'stay' => route('admin.teachers.edit', $t),
            default => route('admin.teachers.index'),
        };
    }
}
