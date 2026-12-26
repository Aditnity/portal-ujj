<?php

namespace Tests\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait InteractsWithMedia
{
    private const PNG_1X1 = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAusB9Wl2Z7sAAAAASUVORK5CYII=';

    private const JPG_1X1 = '/9j/4AAQSkZJRgABAQAAAQABAAD/2wBDAP//////////////////////////////////////////////////////////////////////////////////////2wBDAf//////////////////////////////////////////////////////////////////////////////////////wAARCAABAAEDASIAAhEBAxEB/8QAFQABAQAAAAAAAAAAAAAAAAAAAAX/xAAUEAEAAAAAAAAAAAAAAAAAAAAA/9oADAMBAAIQAxAAAAF//8QAFBABAAAAAAAAAAAAAAAAAAAAAP/aAAgBAQABBQJ//8QAFBEBAAAAAAAAAAAAAAAAAAAAAP/aAAgBAwEBPwF//8QAFBEBAAAAAAAAAAAAAAAAAAAAAP/aAAgBAgEBPwF//8QAFBABAAAAAAAAAAAAAAAAAAAAAP/aAAgBAQAGPwJ//8QAFBABAAAAAAAAAAAAAAAAAAAAAP/aAAgBAQABPyF//9oADAMBAAIAAwAAABD/xAAUEQEAAAAAAAAAAAAAAAAAAAAA/9oACAEDAQE/EH//xAAUEQEAAAAAAAAAAAAAAAAAAAAA/9oACAECAQE/EH//xAAUEAEAAAAAAAAAAAAAAAAAAAAA/9oACAEBAAE/EH//2Q==';

    private const WEBP_1X1 = 'UklGRiQAAABXRUJQVlA4IBgAAAAwAQCdASoBAAEAAwA0JaQAA3AA/vuUAAA=';

    protected function prepareMediaDisk(): \Illuminate\Contracts\Filesystem\Filesystem
    {
        config(['filesystems.media_disk' => 's3']);

        Storage::fake('s3', ['url' => 'https://media.uji.test']);

        return Storage::disk('s3');
    }

    protected function fakeImage(string $filename = 'gambar.png', string $kind = 'png'): UploadedFile
    {
        $base64 = match ($kind) {
            'jpg', 'jpeg' => self::JPG_1X1,
            'webp' => self::WEBP_1X1,
            default => self::PNG_1X1,
        };

        return UploadedFile::fake()->createWithContent($filename, base64_decode($base64));
    }

    protected function fakeSvg(string $filename = 'vektor.svg'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            $filename,
            '<svg xmlns="http://www.w3.org/2000/svg" width="10" height="10"><script>alert(1)</script></svg>'
        );
    }

    protected function fakeLargePng(string $filename = 'besar.png'): UploadedFile
    {
        $bytes = base64_decode(self::PNG_1X1).str_repeat("\0", (2 * 1024 * 1024) + 128);

        return UploadedFile::fake()->createWithContent($filename, $bytes);
    }

    protected function realFileWithContent(string $filename, string $content): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'uji_');
        file_put_contents($path, $content);

        return new UploadedFile($path, $filename, null, null, true);
    }
}
