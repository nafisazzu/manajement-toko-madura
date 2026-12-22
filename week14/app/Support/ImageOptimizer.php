<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Week 14 — Image optimization: unggahan JPG/PNG/WEBP/BMP diperkecil (maks. 1200 px)
 * dan dikompres ke WebP sebelum disimpan. Format lain (SVG, GIF) atau jika GD/WebP
 * tidak tersedia, file asli disimpan apa adanya.
 */
class ImageOptimizer
{
    public const MAX_WIDTH = 1200;
    public const QUALITY = 80;

    private const CONVERTIBLE = ['image/jpeg', 'image/png', 'image/webp', 'image/bmp', 'image/x-ms-bmp'];

    /**
     * Simpan gambar ke disk public dan kembalikan path relatif (mis. programs/abc.webp).
     */
    public static function store(UploadedFile $file, string $directory = 'programs'): string
    {
        $webp = self::toWebp($file);

        if ($webp === null) {
            return $file->store($directory, 'public');
        }

        $path = $directory . '/' . Str::random(40) . '.webp';
        Storage::disk('public')->put($path, $webp);

        return $path;
    }

    private static function toWebp(UploadedFile $file): ?string
    {
        if (! function_exists('imagewebp') || ! in_array($file->getMimeType(), self::CONVERTIBLE, true)) {
            return null;
        }

        $source = @imagecreatefromstring((string) file_get_contents($file->getRealPath()));
        if ($source === false) {
            return null;
        }

        $width = imagesx($source);
        $height = imagesy($source);

        if ($width > self::MAX_WIDTH) {
            $resized = imagescale($source, self::MAX_WIDTH);
            if ($resized !== false) {
                $source = $resized;
            }
        }

        imagepalettetotruecolor($source);
        imagealphablending($source, true);
        imagesavealpha($source, true);

        ob_start();
        $ok = imagewebp($source, null, self::QUALITY);
        $binary = ob_get_clean();

        return $ok && $binary !== '' && $binary !== false ? $binary : null;
    }
}
