<?php

namespace App\Http\Controllers;

use App\Models\StudyProgram;

class ProgramStudiController extends Controller
{
    public function index()
    {
        return view('program-studi.index', [
            'studyPrograms' => StudyProgram::query()
                ->where('status', 'published')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
        ]);
    }

    public function show(string $slug)
    {
        $program = StudyProgram::query()
            ->where('status', 'published')
            ->where('slug', $slug)
            ->firstOrFail();

        return view('program-studi.show', [
            'program' => $program,
        ]);
    }
}
