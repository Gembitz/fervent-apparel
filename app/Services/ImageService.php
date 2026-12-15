<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageService
{
    /**
     * Disk penyimpanan media publik (lokal: 'public', produksi Render: 's3' / Supabase Storage).
     */
    public static function mediaDisk(): string
    {
        return (string) config('filesystems.media_disk', 'public');
    }

    /**
     * Mengembalikan URL publik yang dapat diakses browser untuk path media.
     */
    public static function mediaUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $disk = self::mediaDisk();
        if ($disk === 'public') {
            return Storage::url($path);
        }

        return Storage::disk($disk)->url($path);
    }

    /**
     * Mengonversi berkas gambar apapun (PNG, JPEG, JPG, GIF, WebP) ke format WebP
     * lalu menyimpannya ke disk media aktif (lokal 'public' atau cloud 's3').
     *
     * @param UploadedFile $file
     * @param string $directory
     * @param int $quality Kualitas kompresi WebP (0-100)
     * @return string Path relatif penyimpanan
     */
    public static function convertAndStoreAsWebp(UploadedFile $file, string $directory = 'products', int $quality = 85): string
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $realPath = $file->getRealPath();

        // Buat GD Image Resource sesuai tipe gambar
        $image = match ($extension) {
            'jpeg', 'jpg' => @imagecreatefromjpeg($realPath),
            'png' => @imagecreatefrompng($realPath),
            'gif' => @imagecreatefromgif($realPath),
            'webp' => @imagecreatefromwebp($realPath),
            default => @imagecreatefromstring(file_get_contents($realPath)),
        };

        $disk = self::mediaDisk();
        $filename = Str::uuid() . '.webp';
        $relativeStoragePath = trim($directory, '/') . '/' . $filename;

        if ($image !== false && $image !== null && function_exists('imagewebp')) {
            // Pertahankan transparansi bila PNG / WebP
            imagepalettetotruecolor($image);
            imagealphablending($image, true);
            imagesavealpha($image, true);

            // Render WebP ke memori lalu simpan melalui Storage abstraction (mendukung S3 & lokal)
            ob_start();
            $encoded = imagewebp($image, null, $quality);
            $webpBinary = ob_get_clean();
            imagedestroy($image);

            if ($encoded && is_string($webpBinary) && $webpBinary !== '') {
                Storage::disk($disk)->put($relativeStoragePath, $webpBinary, ['visibility' => 'public']);

                return $relativeStoragePath;
            }
        }

        // Fallback jika bukan resource GD valid atau WebP tidak tersedia
        $fallbackExt = $extension ?: 'jpg';
        $fallbackFilename = Str::uuid() . '.' . $fallbackExt;

        return $file->storeAs(trim($directory, '/'), $fallbackFilename, [
            'disk'       => $disk,
            'visibility' => 'public',
        ]);
    }
}

