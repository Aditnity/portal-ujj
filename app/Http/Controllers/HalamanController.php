<?php

namespace App\Http\Controllers;

use App\Support\DataContoh;

class HalamanController extends Controller
{
    public function show(string $slug)
    {
        $page = DataContoh::pageBySlug($slug);

        abort_if($page === null, 404);

        return view('halaman.show', [
            'page' => $page,
        ]);
    }
}
