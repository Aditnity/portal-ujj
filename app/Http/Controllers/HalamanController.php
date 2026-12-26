<?php

namespace App\Http\Controllers;

use App\Models\Page;

class HalamanController extends Controller
{
    public function show(string $slug)
    {
        $page = Page::query()
            ->where('status', 'published')
            ->where('slug', $slug)
            ->firstOrFail();

        return view('halaman.show', [
            'page' => $page,
        ]);
    }
}
