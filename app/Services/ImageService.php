<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageService
{
    /**
     * Mengonversi berkas gambar apapun (PNG, JPEG, JPG, GIF, WebP) ke format WebP
     * lalu menyimpannya ke disk publik.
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

        $filename = Str::uuid() . '.webp';
        $relativeStoragePath = trim($directory, '/') . '/' . $filename;
        $absoluteDestinationPath = storage_path('app/public/' . $relativeStoragePath);

        // Pastikan direktori tujuan tersedia
        $destinationDir = dirname($absoluteDestinationPath);
        if (! is_dir($destinationDir)) {
            mkdir($destinationDir, 0755, true);
        }

        if ($image !== false && $image !== null && function_exists('imagewebp')) {
            // Pertahankan transparansi bila PNG / WebP
            imagepalettetotruecolor($image);
            imagealphablending($image, true);
            imagesavealpha($image, true);

            // Simpan gambar langsung dalam format WebP
            imagewebp($image, $absoluteDestinationPath, $quality);
            imagedestroy($image);

            return $relativeStoragePath;
        }

        // Fallback jika bukan resource GD valid atau WebP tidak tersedia
        $fallbackExt = $extension ?: 'jpg';
        $fallbackFilename = Str::uuid() . '.' . $fallbackExt;

        return $file->storeAs(trim($directory, '/'), $fallbackFilename, 'public');
    }
}

