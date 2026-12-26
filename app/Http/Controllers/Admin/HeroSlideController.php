<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HeroSlideRequest;
use App\Models\HeroSlide;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class HeroSlideController extends Controller
{
    public function index(): View
    {
        return view('admin.hero-slide.index', [
            'slides' => HeroSlide::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.hero-slide.create');
    }

    public function store(HeroSlideRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : true;

        $newPath = null;

        try {
            $newPath = Media::store($request->file('image'), 'hero-slide');
            $data['image'] = $newPath;

            HeroSlide::query()->create($data);
        } catch (Throwable $e) {
            if ($newPath !== null) {
                Media::delete($newPath);
            }

            report($e);

            return back()->withInput()->withErrors([
                'image' => 'Gambar gagal diunggah. Silakan coba lagi.',
            ])->with('error', 'Hero slide gagal disimpan karena gambar tidak dapat diunggah.');
        }

        return redirect()->route('admin.hero-slide.index')->with('success', 'Hero slide berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        $slide = HeroSlide::query()->findOrFail($id);

        return view('admin.hero-slide.edit', [
            'slide' => $slide,
        ]);
    }

    public function update(HeroSlideRequest $request, int $id): RedirectResponse
    {
        $slide = HeroSlide::query()->findOrFail($id);
        $data = $request->validated();
        unset($data['image']);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        if ($request->has('is_active')) {
            $data['is_active'] = $request->boolean('is_active');
        } else {
            unset($data['is_active']);
        }

        $oldPath = $slide->image;
        $newPath = null;

        try {
            if ($request->hasFile('image')) {
                $newPath = Media::store($request->file('image'), 'hero-slide');
                $data['image'] = $newPath;
            }

            $slide->update($data);
        } catch (Throwable $e) {
            if ($newPath !== null) {
                Media::delete($newPath);
            }

            report($e);

            return back()->withInput()->withErrors([
                'image' => 'Gambar gagal diunggah. Silakan coba lagi.',
            ])->with('error', 'Hero slide gagal diperbarui karena gambar tidak dapat diunggah.');
        }

        if ($newPath !== null && $oldPath !== null && $oldPath !== $newPath) {
            Media::delete($oldPath);
        }

        return redirect()->route('admin.hero-slide.index')->with('success', 'Hero slide berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $slide = HeroSlide::query()->findOrFail($id);
        $oldPath = $slide->image;

        $slide->delete();
        Media::delete($oldPath);

        return redirect()->route('admin.hero-slide.index')->with('success', 'Hero slide berhasil dihapus.');
    }
}
