<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/** Mengecilkan foto dan menyimpannya sebagai WebP (atau PNG untuk ikon) di public/uploads. */
class ImageUploader
{
    public const RULES = ['image', 'mimes:jpg,jpeg,png,webp', 'max:8192', 'dimensions:max_width=6000,max_height=6000'];

    public static function store(UploadedFile $file, string $folder, int $maxWidth = 1600, string $format = 'webp', int $quality = 82): string
    {
        $source = @imagecreatefromstring(File::get($file->getRealPath()));
        if (! $source) {
            throw ValidationException::withMessages(['photo' => 'Berkas gambar tidak dapat dibaca.']);
        }

        // Foto dari ponsel sering menyimpan rotasi di metadata EXIF.
        if (function_exists('exif_read_data') && $file->getMimeType() === 'image/jpeg') {
            $angle = [3 => 180, 6 => -90, 8 => 90][@exif_read_data($file->getRealPath())['Orientation'] ?? 0] ?? 0;
            if ($angle) {
                $source = imagerotate($source, $angle, 0);
            }
        }

        if (imagesx($source) > $maxWidth) {
            $source = imagescale($source, $maxWidth);
        }
        imagepalettetotruecolor($source);
        imagealphablending($source, false);
        imagesavealpha($source, true);

        // Ikon tab: kanvas persegi transparan agar tidak gepeng.
        if ($format === 'png') {
            $side = max(imagesx($source), imagesy($source));
            $square = imagecreatetruecolor($side, $side);
            imagealphablending($square, false);
            imagesavealpha($square, true);
            imagefill($square, 0, 0, imagecolorallocatealpha($square, 0, 0, 0, 127));
            imagecopy($square, $source, intdiv($side - imagesx($source), 2), intdiv($side - imagesy($source), 2), 0, 0, imagesx($source), imagesy($source));
            $source = $square;
        }

        $path = $folder.'/'.Str::uuid().'.'.$format;
        File::ensureDirectoryExists(public_path('uploads/'.$folder));
        $format === 'png' ? imagepng($source, public_path('uploads/'.$path), 9) : imagewebp($source, public_path('uploads/'.$path), $quality);

        return $path;
    }

    public static function delete(?string $path): void
    {
        if ($path) {
            File::delete(public_path('uploads/'.$path));
        }
    }
}
