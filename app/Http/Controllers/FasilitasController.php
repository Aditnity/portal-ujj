<?php

namespace App\Http\Controllers;

use App\Models\Facility;

class FasilitasController extends Controller
{
    public function index()
    {
        return view('fasilitas.index', [
            'facilities' => Facility::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
        ]);
    }

    public function show(string $slug)
    {
        $facility = Facility::query()
            ->where('is_active', true)
            ->where('slug', $slug)
            ->firstOrFail();

        return view('fasilitas.show', [
            'facility' => $facility,
        ]);
    }
}
