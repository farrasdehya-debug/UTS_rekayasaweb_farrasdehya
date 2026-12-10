<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

trait HandlesImageUpload
{
    /**
     * Store an uploaded image in public/assets/images/ and return its filename.
     */
    protected function storeImage(UploadedFile $file, string $prefix = 'img'): string
    {
        $directory = public_path('assets/images');
        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $extension = $file->getClientOriginalExtension() ?: 'jpg';
        $filename = $prefix . '-' . time() . '-' . Str::random(6) . '.' . strtolower($extension);
        $file->move($directory, $filename);

        return $filename;
    }

    /**
     * Delete an uploaded image from public/assets/images/ if it is not a seeded default asset.
     */
    protected function deleteImage(?string $filename): void
    {
        if (! $filename) {
            return;
        }

        $seededDefaults = [
            'bromo-sunrise.jpg',
            'raja-ampat.jpg',
            'komodo-dragon.jpg',
            'tumpak-sewu.jpg',
            'orangutan-sumatra.jpg',
            'kawah-ijen.jpg',
            'danau-toba.jpg',
            'hutan-de-djawatan.jpg',
            'labuan-bajo-sunset.jpg',
        ];

        if (in_array($filename, $seededDefaults, true)) {
            return;
        }

        $path = public_path('assets/images/' . $filename);
        if (is_file($path)) {
            @unlink($path);
        }
    }
}
