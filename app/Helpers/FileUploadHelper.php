<?php

namespace App\Helpers;

use App\Enum\FolderStorage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class FileUploadHelper
{

    public static function upload(UploadedFile $file, string|FolderStorage $folderPath = 'uploads', string $storage = 'local'): ?string
    {
        $folder = $folderPath instanceof FolderStorage ? $folderPath->value : $folderPath;
        return match ($storage) {
            'local'      => self::uploadToLocal($file, $folder),
            default      => null,
        };
    }

    public static function delete(string $url, string $storage = 'local'): void
    {
        match ($storage) {
            'local'      => self::deleteFromLocal($url),
            default      => null,
        };
    }

    public static function getPublicUrl(string $path): ?string
    {
        return str_starts_with($path, 'http') ? $path : Storage::url($path);
    }

    protected static function uploadToLocal(UploadedFile $file, string $folder): ?string
    {
        $storedPath = $file->store($folder, config('filesystems.default'));
        return $storedPath ? self::getPublicUrl($storedPath) : null;
    }

    protected static function deleteFromLocal(string $url): void
    {
        $parsedPath = parse_url($url, PHP_URL_PATH);
        $cleanPath = ltrim(str_replace('/storage/', '', $parsedPath), '/');
        Storage::disk('public')->delete($cleanPath);
    }
}
