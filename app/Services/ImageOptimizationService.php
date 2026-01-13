<?php

namespace App\Services;

use Intervention\Image\Facades\Image;
use Illuminate\Http\UploadedFile;

class ImageOptimizationService
{
    /**
     * Maximum image width
     */
    const MAX_WIDTH = 1920;

    /**
     * Maximum image height
     */
    const MAX_HEIGHT = 1080;

    /**
     * Thumbnail width
     */
    const THUMB_WIDTH = 300;

    /**
     * Thumbnail height
     */
    const THUMB_HEIGHT = 300;

    /**
     * Image quality (0-100)
     */
    const QUALITY = 85;

    /**
     * Optimize and resize uploaded image
     *
     * @param UploadedFile $file
     * @param string $directory
     * @param bool $createThumbnail
     * @return array ['original' => path, 'thumbnail' => path]
     */
    public static function optimizeImage(UploadedFile $file, string $directory, bool $createThumbnail = false): array
    {
        $fileName = uniqid() . '.webp'; // Convert to WebP for better compression
        $destinationPath = public_path('storage/' . $directory);

        // Create directory if it doesn't exist
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        // Load and optimize image
        $image = Image::make($file);

        // Resize if larger than max dimensions
        if ($image->width() > self::MAX_WIDTH || $image->height() > self::MAX_HEIGHT) {
            $image->resize(self::MAX_WIDTH, self::MAX_HEIGHT, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });
        }

        // Save optimized image
        $image->save($destinationPath . '/' . $fileName, self::QUALITY);

        $result = [
            'original' => asset('storage/' . $directory . '/' . $fileName),
            'thumbnail' => null,
        ];

        // Create thumbnail if requested
        if ($createThumbnail) {
            $thumbFileName = 'thumb_' . $fileName;
            $thumbnail = Image::make($file);
            
            $thumbnail->fit(self::THUMB_WIDTH, self::THUMB_HEIGHT);
            $thumbnail->save($destinationPath . '/' . $thumbFileName, self::QUALITY);

            $result['thumbnail'] = asset('storage/' . $directory . '/' . $thumbFileName);
        }

        return $result;
    }

    /**
     * Delete image and its thumbnail
     *
     * @param string $imagePath
     * @return bool
     */
    public static function deleteImage(string $imagePath): bool
    {
        $relativePath = parse_url($imagePath, PHP_URL_PATH);
        $fullPath = public_path($relativePath);

        $deleted = false;

        // Delete original
        if (file_exists($fullPath)) {
            $deleted = @unlink($fullPath);
        }

        // Delete thumbnail if exists
        $directory = dirname($fullPath);
        $filename = basename($fullPath);
        $thumbPath = $directory . '/thumb_' . $filename;

        if (file_exists($thumbPath)) {
            @unlink($thumbPath);
        }

        return $deleted;
    }
}
