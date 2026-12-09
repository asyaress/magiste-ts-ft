<?php

namespace App\Http\Controllers\Admin;

use App\Models\HeroSlide;
use Illuminate\Http\Request;

class HeroSlideController extends AdminController
{
    private const DIR = 'hero';

    public function index()
    {
        $slides = HeroSlide::orderBy('sort_order')->orderBy('id')->get();
        return view('admin.hero-slides.index', compact('slides'));
    }

    public function create()
    {
        return view('admin.hero-slides.form', ['slide' => new HeroSlide(['is_active' => true])]);
    }

    public function store(Request $request)
    {
        $slide = new HeroSlide(['sort_order' => (int) HeroSlide::max('sort_order') + 1]);
        $this->fill($slide, $request);
        $slide->save();

        return $this->done($request, 'Slide "' . $slide->title . '" ditambahkan.', $this->after($request, $slide));
    }

    public function edit(HeroSlide $slide)
    {
        return view('admin.hero-slides.form', compact('slide'));
    }

    public function update(Request $request, HeroSlide $slide)
    {
        $old = $slide->image_path;
        $this->fill($slide, $request);
        $slide->save();
        $this->cleanupFiles([$old]);

        return $this->done($request, 'Slide "' . $slide->title . '" diperbarui.', $this->after($request, $slide));
    }

    public function destroy(Request $request, HeroSlide $slide)
    {
        $file = $slide->image_path;
        $slide->delete();
        $this->cleanupFiles([$file]);

        return $this->done($request, 'Slide dihapus.');
    }

    private function fill(HeroSlide $slide, Request $request): void
    {
        $data = $request->validate(array_merge([
            'sub_title' => ['nullable', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'text' => ['nullable', 'string', 'max:600'],
            'btn1_text' => ['nullable', 'string', 'max:60', 'required_with:btn1_url'],
            'btn1_url' => ['nullable', 'string', 'max:2048', 'required_with:btn1_text'],
            'btn2_text' => ['nullable', 'string', 'max:60', 'required_with:btn2_url'],
            'btn2_url' => ['nullable', 'string', 'max:2048', 'required_with:btn2_text'],
            'is_active' => ['required', 'boolean'],
        ], $this->imageRules('image', !$slide->image_path)));

        $slide->fill(collect($data)->only(['sub_title', 'title', 'text', 'btn1_text', 'btn1_url', 'btn2_text', 'btn2_url'])->all());
        $slide->is_active = (bool) $data['is_active'];
        $slide->image_path = $this->resolveImage($request, 'image', self::DIR, $slide->image_path);
    }

    private function after(Request $request, HeroSlide $slide): string
    {
        return match ($request->input('_after')) {
            'new' => route('admin.hero-slides.create'),
            'stay' => route('admin.hero-slides.edit', $slide),
            default => route('admin.hero-slides.index'),
        };
    }
}
