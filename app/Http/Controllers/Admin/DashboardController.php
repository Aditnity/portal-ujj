<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\DataContoh;

class DashboardController extends Controller
{
    public function index()
    {
        $posts = DataContoh::adminPosts();
        $programs = DataContoh::adminStudyPrograms();
        $facilities = DataContoh::adminFacilities();
        $faqs = DataContoh::adminFaqs();

        return view('admin.dashboard', [
            'ringkasan' => [
                'berita' => [
                    'total' => count($posts),
                    'terbit' => count(array_filter($posts, fn (array $post) => $post['status'] === 'published')),
                    'draf' => count(array_filter($posts, fn (array $post) => $post['status'] === 'draft')),
                ],
                'program' => [
                    'total' => count($programs),
                    'terbit' => count(array_filter($programs, fn (array $program) => $program['status'] === 'published')),
                    'draf' => count(array_filter($programs, fn (array $program) => $program['status'] === 'draft')),
                ],
                'fasilitas' => [
                    'total' => count($facilities),
                    'aktif' => count(array_filter($facilities, fn (array $facility) => $facility['is_active'] === true)),
                    'nonaktif' => count(array_filter($facilities, fn (array $facility) => $facility['is_active'] === false)),
                ],
                'faq' => [
                    'total' => count($faqs),
                    'terbit' => count(array_filter($faqs, fn (array $faq) => $faq['status'] === 'published')),
                    'draf' => count(array_filter($faqs, fn (array $faq) => $faq['status'] === 'draft')),
                ],
            ],
        ]);
    }
}
