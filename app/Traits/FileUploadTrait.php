<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait FileUploadTrait
{
    /**
     * Upload a single file to the specified directory
     *
     * @param UploadedFile $file
     * @param string $directory
     * @param string|null $oldFilePath
     * @return string|null
     */
    public function uploadFile(UploadedFile $file, string $directory, ?string $oldFilePath = null): ?string
    {
        // Delete old file if exists
        if ($oldFilePath) {
            $this->deleteFile($oldFilePath);
        }

        // Generate unique filename
        $fileName = uniqid() . '.' . $file->getClientOriginalExtension();
        
        // Create directory if it doesn't exist
        $destinationPath = public_path('storage/' . $directory);
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        // Move file to destination
        if (!$file->move($destinationPath, $fileName)) {
            return null;
        }

        // Return public URL
        return asset('storage/' . $directory . '/' . $fileName);
    }

    /**
     * Upload multiple files to the specified directory
     *
     * @param array $files
     * @param string $directory
     * @param array|null $oldFilePaths
     * @return array
     */
    public function uploadMultipleFiles(array $files, string $directory, ?array $oldFilePaths = null): array
    {
        // Delete old files if exists
        if ($oldFilePaths) {
            foreach ($oldFilePaths as $oldFile) {
                $this->deleteFile($oldFile);
            }
        }

        $uploadedFiles = [];

        foreach ($files as $file) {
            if ($file instanceof UploadedFile && $file->isValid()) {
                $filePath = $this->uploadFile($file, $directory);
                if ($filePath) {
                    $uploadedFiles[] = $filePath;
                }
            }
        }

        return $uploadedFiles;
    }

    /**
     * Delete a file from storage
     *
     * @param string $filePath
     * @return bool
     */
    public function deleteFile(string $filePath): bool
    {
        // Extract the relative path from the URL
        $relativePath = parse_url($filePath, PHP_URL_PATH);
        $fullPath = public_path($relativePath);

        if (file_exists($fullPath)) {
            return @unlink($fullPath);
        }

        return false;
    }

    /**
     * Delete multiple files from storage
     *
     * @param array $filePaths
     * @return void
     */
    public function deleteMultipleFiles(array $filePaths): void
    {
        foreach ($filePaths as $filePath) {
            $this->deleteFile($filePath);
        }
    }
}
