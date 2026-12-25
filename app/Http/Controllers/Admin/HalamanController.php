<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\DataContoh;

class HalamanController extends Controller
{
    public function index()
    {
        return view('admin.halaman.index', [
            'pages' => DataContoh::adminPages(),
        ]);
    }

    public function create()
    {
        return view('admin.halaman.create');
    }

    public function edit(int $id)
    {
        $page = DataContoh::findPage($id);

        abort_if($page === null, 404);

        return view('admin.halaman.edit', [
            'page' => $page,
        ]);
    }
}
