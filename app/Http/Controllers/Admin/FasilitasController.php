<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\DataContoh;

class FasilitasController extends Controller
{
    public function index()
    {
        return view('admin.fasilitas.index', [
            'facilities' => DataContoh::adminFacilities(),
        ]);
    }

    public function create()
    {
        return view('admin.fasilitas.create');
    }

    public function edit(int $id)
    {
        $facility = DataContoh::findFacility($id);

        abort_if($facility === null, 404);

        return view('admin.fasilitas.edit', [
            'facility' => $facility,
        ]);
    }
}
