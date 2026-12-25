<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\DataContoh;

class TestimoniController extends Controller
{
    public function index()
    {
        return view('admin.testimoni.index', [
            'testimonials' => DataContoh::adminTestimonials(),
        ]);
    }

    public function create()
    {
        return view('admin.testimoni.create');
    }

    public function edit(int $id)
    {
        $testimonial = DataContoh::findTestimonial($id);

        abort_if($testimonial === null, 404);

        return view('admin.testimoni.edit', [
            'testimonial' => $testimonial,
        ]);
    }
}
