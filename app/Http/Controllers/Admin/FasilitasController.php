<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FasilitasRequest;
use App\Models\Facility;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class FasilitasController extends Controller
{
    public function index(): View
    {
        return view('admin.fasilitas.index', [
            'facilities' => Facility::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.fasilitas.create');
    }

    public function store(FasilitasRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image'], $data['remove_image']);
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : true;

        $newPath = null;

        try {
            if ($request->hasFile('image')) {
                $newPath = Media::store($request->file('image'), 'fasilitas');
                $data['image'] = $newPath;
            }

            Facility::query()->create($data);
        } catch (Throwable $e) {
            if ($newPath !== null) {
                Media::delete($newPath);
            }

            report($e);

            return back()->withInput()->withErrors([
                'image' => 'Gambar gagal diunggah. Silakan coba lagi.',
            ])->with('error', 'Fasilitas gagal disimpan karena gambar tidak dapat diunggah.');
        }

        return redirect()->route('admin.fasilitas.index')->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        $facility = Facility::query()->findOrFail($id);

        return view('admin.fasilitas.edit', [
            'facility' => $facility,
        ]);
    }

    public function update(FasilitasRequest $request, int $id): RedirectResponse
    {
        $facility = Facility::query()->findOrFail($id);
        $data = $request->validated();
        unset($data['image'], $data['remove_image']);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        if ($request->has('is_active')) {
            $data['is_active'] = $request->boolean('is_active');
        } else {
            unset($data['is_active']);
        }

        $oldPath = $facility->image;
        $newPath = null;
        $imageChanged = false;

        try {
            if ($request->hasFile('image')) {
                $newPath = Media::store($request->file('image'), 'fasilitas');
                $data['image'] = $newPath;
                $imageChanged = true;
            } elseif ($request->boolean('remove_image')) {
                $data['image'] = null;
                $imageChanged = true;
            }

            $facility->update($data);
        } catch (Throwable $e) {
            if ($newPath !== null) {
                Media::delete($newPath);
            }

            report($e);

            return back()->withInput()->withErrors([
                'image' => 'Gambar gagal diunggah. Silakan coba lagi.',
            ])->with('error', 'Fasilitas gagal diperbarui karena gambar tidak dapat diunggah.');
        }

        if ($imageChanged && $oldPath !== null && $oldPath !== $newPath) {
            Media::delete($oldPath);
        }

        return redirect()->route('admin.fasilitas.index')->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $facility = Facility::query()->findOrFail($id);
        $oldPath = $facility->image;

        $facility->delete();
        Media::delete($oldPath);

        return redirect()->route('admin.fasilitas.index')->with('success', 'Fasilitas berhasil dihapus.');
    }
}
