<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;

class FileHelper
{
    public static function storeFile($file, string $path, string $disk = 'public'): string
    {
        return $file->store($path, $disk);
    }

    public static function deleteFile(?string $filePath, string $disk = 'public'): bool
    {
        if (!$filePath) {
            return false;
        }

        return Storage::disk($disk)->delete($filePath);
    }

    public static function getFileUrl(?string $filePath, string $disk = 'public'): ?string
    {
        if (!$filePath) {
            return null;
        }

        return asset('storage/' . $filePath);
    }

    public static function fileExists(string $filePath, string $disk = 'public'): bool
    {
        return Storage::disk($disk)->exists($filePath);
    }

    public static function getFileSize(string $filePath, string $disk = 'public'): int
    {
        return Storage::disk($disk)->size($filePath);
    }

    public static function renameFile(string $oldPath, string $newPath, string $disk = 'public'): bool
    {
        return Storage::disk($disk)->move($oldPath, $newPath);
    }
}
