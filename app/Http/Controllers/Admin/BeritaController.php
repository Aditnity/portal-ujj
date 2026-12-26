<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BeritaRequest;
use App\Models\Post;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class BeritaController extends Controller
{
    public function index(): View
    {
        return view('admin.berita.index', [
            'posts' => Post::query()->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.berita.create');
    }

    public function store(BeritaRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['cover_image'], $data['remove_cover_image']);

        $data['user_id'] = $request->user()->id;
        $data['published_at'] = ! empty($data['published_at'])
            ? $data['published_at']
            : ($data['status'] === 'published' ? now() : null);

        $newPath = null;

        try {
            if ($request->hasFile('cover_image')) {
                $newPath = Media::store($request->file('cover_image'), 'berita');
                $data['cover_image'] = $newPath;
            }

            Post::query()->create($data);
        } catch (Throwable $e) {
            if ($newPath !== null) {
                Media::delete($newPath);
            }

            report($e);

            return back()->withInput()->withErrors([
                'cover_image' => 'Gambar gagal diunggah. Silakan coba lagi.',
            ])->with('error', 'Berita gagal disimpan karena gambar tidak dapat diunggah.');
        }

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        $post = Post::query()->findOrFail($id);

        return view('admin.berita.edit', [
            'post' => $post,
        ]);
    }

    public function update(BeritaRequest $request, int $id): RedirectResponse
    {
        $post = Post::query()->findOrFail($id);
        $data = $request->validated();
        unset($data['cover_image'], $data['remove_cover_image']);

        if ($data['status'] === 'published' && empty($data['published_at'] ?? null)) {
            $data['published_at'] = $post->published_at ?? now();
        }

        $oldPath = $post->cover_image;
        $newPath = null;
        $imageChanged = false;

        try {
            if ($request->hasFile('cover_image')) {
                $newPath = Media::store($request->file('cover_image'), 'berita');
                $data['cover_image'] = $newPath;
                $imageChanged = true;
            } elseif ($request->boolean('remove_cover_image')) {
                $data['cover_image'] = null;
                $imageChanged = true;
            }

            $post->update($data);
        } catch (Throwable $e) {
            if ($newPath !== null) {
                Media::delete($newPath);
            }

            report($e);

            return back()->withInput()->withErrors([
                'cover_image' => 'Gambar gagal diunggah. Silakan coba lagi.',
            ])->with('error', 'Berita gagal diperbarui karena gambar tidak dapat diunggah.');
        }

        if ($imageChanged && $oldPath !== null && $oldPath !== $newPath) {
            Media::delete($oldPath);
        }

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        $post = Post::query()->findOrFail($id);
        $oldPath = $post->cover_image;

        $post->delete();
        Media::delete($oldPath);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil dihapus.');
    }
}
