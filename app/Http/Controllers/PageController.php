<?php

namespace App\Http\Controllers;

use App\Models\Page;

/** Halaman statis yang isinya dikelola dari admin (menu Halaman). */
class PageController extends Controller
{
    public function show(string $slug)
    {
        $page = Page::with('blocks')->where('slug', $slug)->where('is_active', true)->firstOrFail();

        return view('pages.dynamic', compact('page'));
    }
}
