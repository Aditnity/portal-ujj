<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class Media
{
    public const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];

    public static function disk(): string
    {
        return (string) config('filesystems.media_disk', 's3');
    }

    /**
     * Simpan file unggahan dengan nama acak dan kembalikan path objeknya.
     */
    public static function store(UploadedFile $file, string $directory): string
    {
        $extension = strtolower((string) ($file->guessExtension() ?: $file->getClientOriginalExtension()));

        if (! in_array($extension, self::ALLOWED_EXTENSIONS, true)) {
            throw new RuntimeException('Tipe gambar tidak diizinkan.');
        }

        $filename = Str::random(40).'.'.$extension;
        $path = Storage::disk(self::disk())->putFileAs(trim($directory, '/'), $file, $filename);

        if (! is_string($path) || $path === '') {
            throw new RuntimeException('Gagal menyimpan gambar ke penyimpanan media.');
        }

        return $path;
    }

    /**
     * Hapus objek media yang tersimpan di disk media (bukan aset statis).
     */
    public static function delete(?string $path): void
    {
        if (! self::isStoredPath($path)) {
            return;
        }

        try {
            Storage::disk(self::disk())->delete($path);
        } catch (Throwable $e) {
            report($e);
        }
    }

    public static function isStoredPath(?string $path): bool
    {
        if ($path === null || trim($path) === '') {
            return false;
        }

        return ! Str::startsWith($path, ['/', 'http://', 'https://', 'data:', '//']);
    }

    public static function url(?string $path): ?string
    {
        if ($path === null || $path === '') {
            return null;
        }

        if (! self::isStoredPath($path)) {
            return $path;
        }

        return Storage::disk(self::disk())->url($path);
    }
}
