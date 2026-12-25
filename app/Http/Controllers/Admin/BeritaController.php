<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\DataContoh;

class BeritaController extends Controller
{
    public function index()
    {
        return view('admin.berita.index', [
            'posts' => DataContoh::adminPosts(),
        ]);
    }

    public function create()
    {
        return view('admin.berita.create');
    }

    public function edit(int $id)
    {
        $post = DataContoh::findPost($id);

        abort_if($post === null, 404);

        return view('admin.berita.edit', [
            'post' => $post,
        ]);
    }
}
