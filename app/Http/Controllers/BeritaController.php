<?php

namespace App\Http\Controllers;

use App\Support\DataContoh;

class BeritaController extends Controller
{
    public function index()
    {
        return view('berita.index', [
            'posts' => DataContoh::posts(),
        ]);
    }

    public function show(string $slug)
    {
        $post = DataContoh::postBySlug($slug);

        abort_if($post === null, 404);

        return view('berita.show', [
            'post' => $post,
        ]);
    }
}
