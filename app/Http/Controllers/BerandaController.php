<?php

namespace App\Http\Controllers;

use App\Models\HeroSlide;
use App\Models\Testimonial;

class BerandaController extends Controller
{
    public function __invoke()
    {
        return view('beranda', [
            'heroSlides' => HeroSlide::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
            'testimonials' => Testimonial::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
        ]);
    }
}
