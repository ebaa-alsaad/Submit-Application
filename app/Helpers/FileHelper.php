<?php
namespace App\Helpers;
use Illuminate\Support\Facades\Storage;

class FileHelper
{
    public static function upload($file, $folder = 'files') {
        if (!$file) return null;
        $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs($folder, $fileName, 'public');
        return $path;
    }

    public static function uploadMultiple($files, $folder = 'files') {
        if (empty($files)) return [];
        $paths = [];
        foreach ($files as $file) {
            $paths[] = self::upload($file, $folder);
        }
        return $paths;
    }

    public static function delete($filePath) {
        if ($filePath && Storage::disk('public')->exists($filePath)) {
            return Storage::disk('public')->delete($filePath);
        }
        return false;
    }

    public static function updateUpload($file, $oldFilePath = null, $folder = 'files') {
        if ($oldFilePath) self::delete($oldFilePath);
        return self::upload($file, $folder);
    }
}
