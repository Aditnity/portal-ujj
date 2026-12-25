<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\DataContoh;

class FaqController extends Controller
{
    public function index()
    {
        return view('admin.faq.index', [
            'faqs' => DataContoh::adminFaqs(),
        ]);
    }

    public function create()
    {
        return view('admin.faq.create', [
            'categories' => DataContoh::adminFaqCategories(),
        ]);
    }

    public function edit(int $id)
    {
        $faq = DataContoh::findFaq($id);

        abort_if($faq === null, 404);

        return view('admin.faq.edit', [
            'faq' => $faq,
            'categories' => DataContoh::adminFaqCategories(),
        ]);
    }
}
