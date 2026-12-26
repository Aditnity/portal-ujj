<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\Faq;
use App\Models\Post;
use App\Models\StudyProgram;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $postTotal = Post::count();
        $postTerbit = Post::where('status', 'published')->count();

        $programTotal = StudyProgram::count();
        $programTerbit = StudyProgram::where('status', 'published')->count();

        $fasilitasTotal = Facility::count();
        $fasilitasAktif = Facility::where('is_active', true)->count();

        $faqTotal = Faq::count();
        $faqTerbit = Faq::where('status', 'published')->count();

        return view('admin.dashboard', [
            'ringkasan' => [
                'berita' => [
                    'total' => $postTotal,
                    'terbit' => $postTerbit,
                    'draf' => $postTotal - $postTerbit,
                ],
                'program' => [
                    'total' => $programTotal,
                    'terbit' => $programTerbit,
                    'draf' => $programTotal - $programTerbit,
                ],
                'fasilitas' => [
                    'total' => $fasilitasTotal,
                    'aktif' => $fasilitasAktif,
                    'nonaktif' => $fasilitasTotal - $fasilitasAktif,
                ],
                'faq' => [
                    'total' => $faqTotal,
                    'terbit' => $faqTerbit,
                    'draf' => $faqTotal - $faqTerbit,
                ],
            ],
        ]);
    }
}
