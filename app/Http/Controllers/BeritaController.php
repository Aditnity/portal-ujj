<?php

namespace App\Http\Controllers;

use App\Models\Post;

class BeritaController extends Controller
{
    public function index()
    {
        return view('berita.index', [
            'posts' => Post::query()
                ->where('status', 'published')
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->get(),
        ]);
    }

    public function show(string $slug)
    {
        $post = Post::query()
            ->where('status', 'published')
            ->where('slug', $slug)
            ->firstOrFail();

        return view('berita.show', [
            'post' => $post,
        ]);
    }
}
