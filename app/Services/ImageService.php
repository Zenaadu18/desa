<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ImageService
{
    /**
     * Upload and optimize an image to WebP format.
     *
     * @param UploadedFile $file The image file
     * @param string $folder The destination folder inside storage/app/public
     * @param int|null $maxWidth The maximum width to scale down
     * @return string The generated filename
     */
    public static function uploadAndOptimize(UploadedFile $file, string $folder, ?int $maxWidth = 1200): string
    {
        $filename = uniqid() . '_' . time() . '.webp';
        
        $manager = new ImageManager(new Driver());
        $image = $manager->read($file);

        if ($maxWidth) {
            // scale down if image is larger than maxWidth
            if ($image->width() > $maxWidth) {
                $image->scale(width: $maxWidth);
            }
        }

        $image->toWebp(75);
        
        // Ensure folder exists
        if (!Storage::disk('public')->exists($folder)) {
            Storage::disk('public')->makeDirectory($folder);
        }

        $path = storage_path("app/public/{$folder}/{$filename}");
        $image->save($path);

        return "{$folder}/{$filename}";
    }

    /**
     * Delete an existing image if it exists.
     *
     * @param string $folder
     * @param string|null $filename
     * @return void
     */
    public static function delete(string $filePath): void
    {
        if ($filePath && Storage::disk('public')->exists($filePath)) {
            Storage::disk('public')->delete($filePath);
        }
    }
}
