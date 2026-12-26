<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TestimoniRequest;
use App\Models\Testimonial;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class TestimoniController extends Controller
{
    public function index(): View
    {
        return view('admin.testimoni.index', [
            'testimonials' => Testimonial::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.testimoni.create');
    }

    public function store(TestimoniRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['photo'], $data['remove_photo']);
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : true;

        $newPath = null;

        try {
            if ($request->hasFile('photo')) {
                $newPath = Media::store($request->file('photo'), 'testimoni');
                $data['photo'] = $newPath;
            }

            Testimonial::query()->create($data);
        } catch (Throwable $e) {
            if ($newPath !== null) {
                Media::delete($newPath);
            }

            report($e);

            return back()->withInput()->withErrors([
                'photo' => 'Foto gagal diunggah. Silakan coba lagi.',
            ])->with('error', 'Testimoni gagal disimpan karena foto tidak dapat diunggah.');
        }

        return redirect()->route('admin.testimoni.index')->with('success', 'Testimoni berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        $testimonial = Testimonial::query()->findOrFail($id);

        return view('admin.testimoni.edit', [
            'testimonial' => $testimonial,
        ]);
    }

    public function update(TestimoniRequest $request, int $id): RedirectResponse
    {
        $testimonial = Testimonial::query()->findOrFail($id);
        $data = $request->validated();
        unset($data['photo'], $data['remove_photo']);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        if ($request->has('is_active')) {
            $data['is_active'] = $request->boolean('is_active');
        } else {
            unset($data['is_active']);
        }

        $oldPath = $testimonial->photo;
        $newPath = null;
        $imageChanged = false;

        try {
            if ($request->hasFile('photo')) {
                $newPath = Media::store($request->file('photo'), 'testimoni');
                $data['photo'] = $newPath;
                $imageChanged = true;
            } elseif ($request->boolean('remove_photo')) {
                $data['photo'] = null;
                $imageChanged = true;
            }

            $testimonial->update($data);
        } catch (Throwable $e) {
            if ($newPath !== null) {
                Media::delete($newPath);
            }

            report($e);

            return back()->withInput()->withErrors([
                'photo' => 'Foto gagal diunggah. Silakan coba lagi.',
            ])->with('error', 'Testimoni gagal diperbarui karena foto tidak dapat diunggah.');
        }

        if ($imageChanged && $oldPath !== null && $oldPath !== $newPath) {
            Media::delete($oldPath);
        }

        return redirect()->route('admin.testimoni.index')->with('success', 'Testimoni berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $testimonial = Testimonial::query()->findOrFail($id);
        $oldPath = $testimonial->photo;

        $testimonial->delete();
        Media::delete($oldPath);

        return redirect()->route('admin.testimoni.index')->with('success', 'Testimoni berhasil dihapus.');
    }
}
