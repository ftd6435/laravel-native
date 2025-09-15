<?php

namespace App\Traits;

trait FileUpload
{
    /**
     * Save file with unique name and return only filename.
     */
    public function storeFileName(array $file, string $subDir = ''): ?string
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return null; // File upload error
        }

        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $uniqueName = uniqid('', true).'.'.strtolower($ext);

        $baseDir = __DIR__.'/../../storage/uploads';
        $targetDir = $subDir ? $baseDir.'/'.trim($subDir, '/') : $baseDir;

        // Ensure directory exists
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $targetPath = $targetDir.'/'.$uniqueName;

        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            return $uniqueName; // return only filename
        }

        return null;
    }

    /**
     * Save file with unique name and return full path.
     */
    public function storeFilePath(array $file, string $subDir = ''): ?string
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return null; // File upload error
        }

        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $uniqueName = uniqid('', true).'.'.strtolower($ext);

        $baseDir = __DIR__.'/../../storage/uploads';
        $targetDir = $subDir ? $baseDir.'/'.trim($subDir, '/') : $baseDir;

        // Ensure directory exists
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $targetPath = $targetDir.'/'.$uniqueName;

        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            return realpath($targetPath); // return full path
        }

        return null;
    }

    /**
     * Delete a file from uploads.
     */
    public function deleteFile(string $filename, string $subDir = ''): bool
    {
        $baseDir = __DIR__.'/../../storage/uploads';
        $targetDir = $subDir ? $baseDir.'/'.trim($subDir, '/') : $baseDir;

        $filePath = $targetDir.'/'.$filename;

        if (file_exists($filePath)) {
            return unlink($filePath);
        }

        return false;
    }
}
