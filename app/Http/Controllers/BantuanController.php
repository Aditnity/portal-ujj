<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\FaqCategory;
use Illuminate\Http\Request;

class BantuanController extends Controller
{
    public function index(Request $request)
    {
        $kategoriSlug = trim((string) $request->query('kategori', ''));
        $kataKunci = trim((string) $request->query('q', ''));

        $publicCategories = FaqCategory::query()
            ->whereHas('faqs', fn ($query) => $query->where('status', 'published'))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $kategoriTidakDikenal = $kategoriSlug !== ''
            && ! $publicCategories->contains('slug', $kategoriSlug);

        $sections = [];

        if (! $kategoriTidakDikenal) {
            $targetCategories = $kategoriSlug !== ''
                ? $publicCategories->where('slug', $kategoriSlug)->values()
                : $publicCategories;

            $targetCategories->load([
                'faqs' => function ($query) use ($kataKunci) {
                    $query->where('status', 'published')
                        ->orderBy('sort_order')
                        ->orderBy('id');

                    if ($kataKunci !== '') {
                        $pattern = '%'.self::escapeLike(mb_strtolower($kataKunci)).'%';

                        $query->where(function ($sub) use ($pattern) {
                            $sub->whereRaw("LOWER(question) LIKE ? ESCAPE '!'", [$pattern])
                                ->orWhereRaw("LOWER(answer) LIKE ? ESCAPE '!'", [$pattern]);
                        });
                    }
                },
            ]);

            foreach ($targetCategories as $category) {
                if ($category->faqs->isNotEmpty()) {
                    $sections[] = [
                        'category' => $category,
                        'faqs' => $category->faqs,
                    ];
                }
            }
        }

        $totalHasil = array_sum(array_map(fn (array $section) => $section['faqs']->count(), $sections));
        $belumAdaFaq = $kategoriSlug === ''
            && $kataKunci === ''
            && Faq::query()->where('status', 'published')->doesntExist();

        return view('bantuan.index', [
            'publicCategories' => $publicCategories,
            'sections' => $sections,
            'kategoriSlug' => $kategoriSlug,
            'kataKunci' => $kataKunci,
            'kategoriTidakDikenal' => $kategoriTidakDikenal,
            'totalHasil' => $totalHasil,
            'belumAdaFaq' => $belumAdaFaq,
        ]);
    }

    private static function escapeLike(string $value): string
    {
        $value = str_replace('!', '!!', $value);
        $value = str_replace('%', '!%', $value);
        $value = str_replace('_', '!_', $value);

        return $value;
    }
}
