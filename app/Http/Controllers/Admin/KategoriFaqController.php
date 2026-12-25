<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\DataContoh;

class KategoriFaqController extends Controller
{
    public function index()
    {
        return view('admin.kategori-faq.index', [
            'categories' => DataContoh::adminFaqCategories(),
        ]);
    }

    public function create()
    {
        return view('admin.kategori-faq.create');
    }

    public function edit(int $id)
    {
        $category = DataContoh::findFaqCategory($id);

        abort_if($category === null, 404);

        return view('admin.kategori-faq.edit', [
            'category' => $category,
        ]);
    }
}
