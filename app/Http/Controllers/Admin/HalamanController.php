<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HalamanRequest;
use App\Models\Page;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HalamanController extends Controller
{
    public function index(): View
    {
        return view('admin.halaman.index', [
            'pages' => Page::query()->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.halaman.create');
    }

    public function store(HalamanRequest $request): RedirectResponse
    {
        Page::query()->create($request->validated());

        return redirect()->route('admin.halaman.index')->with('success', 'Halaman berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        $page = Page::query()->findOrFail($id);

        return view('admin.halaman.edit', [
            'page' => $page,
        ]);
    }

    public function update(HalamanRequest $request, int $id): RedirectResponse
    {
        $page = Page::query()->findOrFail($id);
        $page->update($request->validated());

        return redirect()->route('admin.halaman.index')->with('success', 'Halaman berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $page = Page::query()->findOrFail($id);
        $page->delete();

        return redirect()->route('admin.halaman.index')->with('success', 'Halaman berhasil dihapus.');
    }
}
