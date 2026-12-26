<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FaqRequest;
use App\Models\Faq;
use App\Models\FaqCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function index(): View
    {
        return view('admin.faq.index', [
            'faqs' => Faq::query()
                ->with('category')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.faq.create', [
            'categories' => FaqCategory::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function store(FaqRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['sort_order'] = $data['sort_order'] ?? 0;

        Faq::query()->create($data);

        return redirect()->route('admin.faq.index')->with('success', 'FAQ berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        $faq = Faq::query()->findOrFail($id);

        return view('admin.faq.edit', [
            'faq' => $faq,
            'categories' => FaqCategory::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function update(FaqRequest $request, int $id): RedirectResponse
    {
        $faq = Faq::query()->findOrFail($id);
        $data = $request->validated();
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $faq->update($data);

        return redirect()->route('admin.faq.index')->with('success', 'FAQ berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $faq = Faq::query()->findOrFail($id);
        $faq->delete();

        return redirect()->route('admin.faq.index')->with('success', 'FAQ berhasil dihapus.');
    }
}
