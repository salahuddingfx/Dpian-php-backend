<?php

namespace App\Http\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

trait FileUploadTrait
{
    protected function uploadFile(UploadedFile $file, string $directory): string
    {
        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path("storage/{$directory}"), $filename);
        return "storage/{$directory}/{$filename}";
    }

    protected function deleteFile(string $path): void
    {
        if (!$path || str_starts_with($path, 'http')) return;
        $fullPath = public_path($path);
        if (file_exists($fullPath)) {
            unlink($fullPath);
        }
    }
}
