<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProgramStudiRequest;
use App\Models\StudyProgram;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class ProgramStudiController extends Controller
{
    public function index(): View
    {
        return view('admin.program-studi.index', [
            'programs' => StudyProgram::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.program-studi.create');
    }

    public function store(ProgramStudiRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image'], $data['remove_image']);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $newPath = null;

        try {
            if ($request->hasFile('image')) {
                $newPath = Media::store($request->file('image'), 'program-studi');
                $data['image'] = $newPath;
            }

            StudyProgram::query()->create($data);
        } catch (Throwable $e) {
            if ($newPath !== null) {
                Media::delete($newPath);
            }

            report($e);

            return back()->withInput()->withErrors([
                'image' => 'Gambar gagal diunggah. Silakan coba lagi.',
            ])->with('error', 'Program studi gagal disimpan karena gambar tidak dapat diunggah.');
        }

        return redirect()->route('admin.program-studi.index')->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        $program = StudyProgram::query()->findOrFail($id);

        return view('admin.program-studi.edit', [
            'program' => $program,
        ]);
    }

    public function update(ProgramStudiRequest $request, int $id): RedirectResponse
    {
        $program = StudyProgram::query()->findOrFail($id);
        $data = $request->validated();
        unset($data['image'], $data['remove_image']);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $oldPath = $program->image;
        $newPath = null;
        $imageChanged = false;

        try {
            if ($request->hasFile('image')) {
                $newPath = Media::store($request->file('image'), 'program-studi');
                $data['image'] = $newPath;
                $imageChanged = true;
            } elseif ($request->boolean('remove_image')) {
                $data['image'] = null;
                $imageChanged = true;
            }

            $program->update($data);
        } catch (Throwable $e) {
            if ($newPath !== null) {
                Media::delete($newPath);
            }

            report($e);

            return back()->withInput()->withErrors([
                'image' => 'Gambar gagal diunggah. Silakan coba lagi.',
            ])->with('error', 'Program studi gagal diperbarui karena gambar tidak dapat diunggah.');
        }

        if ($imageChanged && $oldPath !== null && $oldPath !== $newPath) {
            Media::delete($oldPath);
        }

        return redirect()->route('admin.program-studi.index')->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $program = StudyProgram::query()->findOrFail($id);
        $oldPath = $program->image;

        $program->delete();
        Media::delete($oldPath);

        return redirect()->route('admin.program-studi.index')->with('success', 'Program studi berhasil dihapus.');
    }
}
