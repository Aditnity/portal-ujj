<?php

namespace App\Http\Controllers;

use App\Support\DataContoh;

class ProgramStudiController extends Controller
{
    public function index()
    {
        return view('program-studi.index', [
            'studyPrograms' => DataContoh::studyPrograms(),
        ]);
    }

    public function show(string $slug)
    {
        $program = DataContoh::studyProgramBySlug($slug);

        abort_if($program === null, 404);

        return view('program-studi.show', [
            'program' => $program,
        ]);
    }
}
