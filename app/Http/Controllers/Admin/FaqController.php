<?php

namespace App\Http\Controllers\Admin;

use App\Models\Faq;
use App\Models\SiteSetting;
use App\Support\HtmlSanitizer;
use Illuminate\Http\Request;

/** Langkah "Alur Pendaftaran" (akordeon) di beranda. */
class FaqController extends AdminController
{
    public function index()
    {
        $faqs = Faq::orderBy('sort_order')->orderBy('id')->get();
        $alur = SiteSetting::group('alur');
        return view('admin.faqs.index', compact('faqs', 'alur'));
    }

    public function create()
    {
        return view('admin.faqs.form', ['faq' => new Faq(['is_active' => true])]);
    }

    public function store(Request $request)
    {
        $faq = new Faq(['sort_order' => (int) Faq::max('sort_order') + 1]);
        $this->fill($faq, $request);
        $faq->save();

        return $this->done($request, 'Langkah "' . $faq->question . '" ditambahkan.', $this->after($request, $faq));
    }

    public function edit(Faq $faq)
    {
        return view('admin.faqs.form', compact('faq'));
    }

    public function update(Request $request, Faq $faq)
    {
        $this->fill($faq, $request);
        $faq->save();

        return $this->done($request, 'Langkah "' . $faq->question . '" diperbarui.', $this->after($request, $faq));
    }

    public function destroy(Request $request, Faq $faq)
    {
        $faq->delete();
        return $this->done($request, 'Langkah dihapus.');
    }

    private function fill(Faq $faq, Request $request): void
    {
        $data = $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['nullable', 'string', 'max:20000'],
            'is_active' => ['required', 'boolean'],
        ]);
        $faq->question = $data['question'];
        $faq->answer = HtmlSanitizer::clean($data['answer'] ?? null);
        $faq->is_active = (bool) $data['is_active'];
    }

    private function after(Request $request, Faq $faq): string
    {
        return match ($request->input('_after')) {
            'new' => route('admin.faqs.create'),
            'stay' => route('admin.faqs.edit', $faq),
            default => route('admin.faqs.index'),
        };
    }
}
