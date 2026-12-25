<?php

namespace App\Http\Controllers;

use App\Support\DataContoh;

class FasilitasController extends Controller
{
    public function index()
    {
        return view('fasilitas.index', [
            'facilities' => DataContoh::facilities(),
        ]);
    }

    public function show(string $slug)
    {
        $facility = DataContoh::facilityBySlug($slug);

        abort_if($facility === null, 404);

        return view('fasilitas.show', [
            'facility' => $facility,
        ]);
    }
}
