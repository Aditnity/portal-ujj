<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\DataContoh;

class HeroSlideController extends Controller
{
    public function index()
    {
        return view('admin.hero-slide.index', [
            'slides' => DataContoh::adminHeroSlides(),
        ]);
    }

    public function create()
    {
        return view('admin.hero-slide.create');
    }

    public function edit(int $id)
    {
        $slide = DataContoh::findHeroSlide($id);

        abort_if($slide === null, 404);

        return view('admin.hero-slide.edit', [
            'slide' => $slide,
        ]);
    }
}
