<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImageStorage
{
    /**
     * Nama disk Storage yang dipakai untuk unggahan gambar.
     */
    public static function disk(): string
    {
        return (string) config('portal.uploads.disk', 'public');
    }

    /**
     * Bentuk URL publik untuk path gambar yang tersimpan.
     *
     * Path aset bawaan aplikasi (images/...) dan URL absolut dikembalikan
     * apa adanya; path hasil unggahan dibaca dari disk konfigurasi.
     */
    public static function url(?string $path, ?string $fallback = null): ?string
    {
        if (blank($path)) {
            return $fallback;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if (str_starts_with($path, '/') || str_starts_with($path, 'images/')) {
            return asset(ltrim($path, '/'));
        }

        return Storage::disk(self::disk())->url($path);
    }

    /**
     * Simpan gambar unggahan baru dan hapus gambar unggahan lama bila ada.
     */
    public static function store(UploadedFile $file, string $directory, ?string $oldPath = null): string
    {
        $disk = self::disk();
        $path = $file->store($directory, $disk);

        if ($oldPath !== null && self::isOwnedUpload($oldPath)) {
            Storage::disk($disk)->delete($oldPath);
        }

        return $path;
    }

    /**
     * Hapus gambar unggahan milik aplikasi (bukan aset bawaan).
     */
    public static function delete(?string $path): void
    {
        if ($path !== null && self::isOwnedUpload($path)) {
            Storage::disk(self::disk())->delete($path);
        }
    }

    /**
     * Apakah path merupakan hasil unggahan pada disk konfigurasi.
     */
    public static function isOwnedUpload(string $path): bool
    {
        return ! str_starts_with($path, 'images/')
            && ! str_starts_with($path, '/')
            && ! str_starts_with($path, 'http://')
            && ! str_starts_with($path, 'https://');
    }
}
