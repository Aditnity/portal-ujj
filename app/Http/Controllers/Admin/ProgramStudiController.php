<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\DataContoh;

class ProgramStudiController extends Controller
{
    public function index()
    {
        return view('admin.program-studi.index', [
            'programs' => DataContoh::adminStudyPrograms(),
        ]);
    }

    public function create()
    {
        return view('admin.program-studi.create');
    }

    public function edit(int $id)
    {
        $program = DataContoh::findStudyProgram($id);

        abort_if($program === null, 404);

        return view('admin.program-studi.edit', [
            'program' => $program,
        ]);
    }
}
