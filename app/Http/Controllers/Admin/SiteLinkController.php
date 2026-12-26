<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SiteLinkRequest;
use App\Models\SiteLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteLinkController extends Controller
{
    public function index(): View
    {
        return view('admin.site-link.index', [
            'links' => SiteLink::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.site-link.create');
    }

    public function store(SiteLinkRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : true;

        SiteLink::query()->create($data);

        return redirect()->route('admin.site-link.index')->with('success', 'Tautan situs berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        $link = SiteLink::query()->findOrFail($id);

        return view('admin.site-link.edit', [
            'link' => $link,
        ]);
    }

    public function update(SiteLinkRequest $request, int $id): RedirectResponse
    {
        $link = SiteLink::query()->findOrFail($id);
        $data = $request->validated();
        $data['sort_order'] = $data['sort_order'] ?? 0;

        if ($request->has('is_active')) {
            $data['is_active'] = $request->boolean('is_active');
        } else {
            unset($data['is_active']);
        }

        $link->update($data);

        return redirect()->route('admin.site-link.index')->with('success', 'Tautan situs berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $link = SiteLink::query()->findOrFail($id);
        $link->delete();

        return redirect()->route('admin.site-link.index')->with('success', 'Tautan situs berhasil dihapus.');
    }
}
