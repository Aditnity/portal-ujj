<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\KategoriFaqRequest;
use App\Models\Faq;
use App\Models\FaqCategory;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KategoriFaqController extends Controller
{
    public function index(): View
    {
        return view('admin.kategori-faq.index', [
            'categories' => FaqCategory::query()
                ->withCount('faqs')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.kategori-faq.create');
    }

    public function store(KategoriFaqRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['sort_order'] = $data['sort_order'] ?? 0;

        FaqCategory::query()->create($data);

        return redirect()->route('admin.kategori-faq.index')->with('success', 'Kategori FAQ berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        $category = FaqCategory::query()->findOrFail($id);

        return view('admin.kategori-faq.edit', [
            'category' => $category,
        ]);
    }

    public function update(KategoriFaqRequest $request, int $id): RedirectResponse
    {
        $category = FaqCategory::query()->findOrFail($id);
        $data = $request->validated();
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $category->update($data);

        return redirect()->route('admin.kategori-faq.index')->with('success', 'Kategori FAQ berhasil diperbarui.');
    }

    public function destroy(Request $request, int $id): RedirectResponse|JsonResponse
    {
        $category = FaqCategory::query()->findOrFail($id);
        $jumlah = Faq::query()->where('faq_category_id', $category->id)->count();

        if ($jumlah > 0) {
            return $this->tolakPenghapusan($request, $jumlah);
        }

        try {
            $category->delete();
        } catch (QueryException $e) {
            $jumlah = Faq::query()->where('faq_category_id', $category->id)->count();

            if ($jumlah > 0) {
                return $this->tolakPenghapusan($request, $jumlah);
            }

            throw $e;
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Kategori FAQ berhasil dihapus.']);
        }

        return redirect()->route('admin.kategori-faq.index')->with('success', 'Kategori FAQ berhasil dihapus.');
    }

    private function tolakPenghapusan(Request $request, int $jumlah): RedirectResponse|JsonResponse
    {
        $pesan = "Kategori tidak dapat dihapus karena masih memiliki {$jumlah} FAQ. Pindahkan atau hapus FAQ tersebut terlebih dahulu.";

        if ($request->expectsJson()) {
            return response()->json(['message' => $pesan], 422);
        }

        return redirect()->route('admin.kategori-faq.index')->with('error', $pesan);
    }
}
