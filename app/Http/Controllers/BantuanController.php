<?php

namespace App\Http\Controllers;

use App\Support\DataContoh;
use Illuminate\Http\Request;

class BantuanController extends Controller
{
    public function index(Request $request)
    {
        $kategoriSlug = trim((string) $request->query('kategori', ''));
        $kataKunci = trim((string) $request->query('q', ''));

        $publicCategories = DataContoh::publicFaqCategories();
        $publishedFaqs = DataContoh::publishedFaqs();

        $kategoriTidakDikenal = $kategoriSlug !== ''
            && ! in_array($kategoriSlug, array_column($publicCategories, 'slug'), true);

        $sections = [];

        if (! $kategoriTidakDikenal) {
            foreach ($publicCategories as $category) {
                if ($kategoriSlug !== '' && $category['slug'] !== $kategoriSlug) {
                    continue;
                }

                $faqs = array_values(array_filter($publishedFaqs, function (array $faq) use ($category, $kataKunci) {
                    if ($faq['faq_category_id'] !== $category['id']) {
                        return false;
                    }

                    return DataContoh::cocokKataKunci($faq, $kataKunci);
                }));

                if ($faqs !== []) {
                    $sections[] = [
                        'category' => $category,
                        'faqs' => $faqs,
                    ];
                }
            }
        }

        $totalHasil = array_sum(array_map(fn (array $section) => count($section['faqs']), $sections));
        $belumAdaFaq = $publishedFaqs === [] && $kategoriSlug === '' && $kataKunci === '';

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
}
