<?php

namespace App\Http\Controllers;

use App\Support\DataContoh;

class BerandaController extends Controller
{
    public function __invoke()
    {
        return view('beranda', [
            'heroSlides' => DataContoh::heroSlides(),
            'testimonials' => DataContoh::testimonials(),
        ]);
    }
}
