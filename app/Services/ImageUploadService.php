<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ImageUploadService
{
    protected $imageManager;
    protected $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    protected $maxFileSize = 2048; // 2MB
    protected $gdAvailable;

    public function __construct()
    {
        $this->gdAvailable = extension_loaded('gd');
        
        if ($this->gdAvailable) {
            try {
                $this->imageManager = new ImageManager(new Driver());
                Log::info('GD extension loaded successfully. Image processing enabled.');
            } catch (\Exception $e) {
                Log::error('Failed to initialize ImageManager: ' . $e->getMessage());
                $this->gdAvailable = false;
                Log::warning('GD extension detected but ImageManager initialization failed. Falling back to direct file upload.');
            }
        } else {
            Log::warning('GD extension is not available. Image uploads will work but without processing/resizing.');
        }
    }

    /**
     * Upload and process a single image
     */
    public function uploadImage(UploadedFile $file, string $folder = 'products', ?string $existingImage = null): ?string
    {
        if (!$this->isValidImage($file)) {
            throw new \Exception('Invalid image file. Only JPEG, PNG, GIF, and WebP files are allowed.');
        }

        // Delete existing image if provided
        if ($existingImage) {
            $this->deleteImage($existingImage);
        }

        // Generate unique filename
        $filename = $this->generateUniqueFilename($file);
        $path = $folder . '/' . $filename;

        try {
            if ($this->gdAvailable) {
                // Process and resize image with GD
                $image = $this->imageManager->read($file->getPathname());
                
                // Resize to standard product image size (800x600)
                $image->resize(800, 600);

                // Convert to JPEG for better compression and compatibility
                $image->toJpeg(85)->save(Storage::disk('public')->path($path));
            } else {
                // Fallback: Direct file upload without processing
                $file->storeAs($folder, $filename, 'public');
            }

            return $path;
        } catch (\Exception $e) {
            throw new \Exception('Failed to process image: ' . $e->getMessage());
        }
    }

    /**
     * Upload and process multiple images
     */
    public function uploadMultipleImages(array $files, string $folder = 'products', array $existingImages = []): array
    {
        $uploadedPaths = [];
        $existingCount = count($existingImages);

        foreach ($files as $index => $file) {
            $existingImage = $existingImages[$index] ?? null;
            $path = $this->uploadImage($file, $folder, $existingImage);
            $uploadedPaths[] = $path;
        }

        // Add existing images that weren't replaced
        for ($i = count($files); $i < $existingCount; $i++) {
            $uploadedPaths[] = $existingImages[$i];
        }

        return $uploadedPaths;
    }

    /**
     * Delete an image from storage
     */
    public function deleteImage(?string $imagePath): bool
    {
        if (!$imagePath) {
            return false;
        }

        try {
            return Storage::disk('public')->delete($imagePath);
        } catch (\Exception $e) {
            Log::error('Failed to delete image: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete multiple images from storage
     */
    public function deleteMultipleImages(array $imagePaths): bool
    {
        $success = true;
        foreach ($imagePaths as $path) {
            if (!$this->deleteImage($path)) {
                $success = false;
            }
        }
        return $success;
    }

    /**
     * Get optimized image URL
     */
    public function getImageUrl(?string $imagePath, int $width = 300, int $height = 300): ?string
    {
        if (!$imagePath) {
            return null;
        }

        if (!$this->gdAvailable) {
            return asset($imagePath);
        }

        try {
            $image = $this->imageManager->read(Storage::disk('public')->path($imagePath));
            $image->resize($width, $height);

            // Save optimized version
            $fileInfo = pathinfo($imagePath);
            $optimizedPath = 'optimized/' . $fileInfo['filename'] . "_{$width}x{$height}." . $fileInfo['extension'];
            $image->toJpeg(80)->save(Storage::disk('public')->path($optimizedPath));

            return asset($optimizedPath);
        } catch (\Exception $e) {
            Log::error('Failed to optimize image: ' . $e->getMessage());
            return asset($imagePath);
        }
    }

    /**
     * Validate uploaded image
     */
    protected function isValidImage(UploadedFile $file): bool
    {
        // Check file size
        if ($file->getSize() > $this->maxFileSize * 1024) {
            return false;
        }

        // Check MIME type
        if (!in_array($file->getMimeType(), $this->allowedMimeTypes)) {
            return false;
        }

        // Check if file is actually an image
        $imageInfo = @getimagesize($file->getPathname());
        if ($imageInfo === false) {
            return false;
        }

        return true;
    }

    /**
     * Generate unique filename
     */
    protected function generateUniqueFilename(UploadedFile $file): string
    {
        $extension = $file->getClientOriginalExtension() ?: 'jpg';
        return uniqid() . '_' . time() . '.' . $extension;
    }

    /**
     * Create thumbnail for admin display
     */
    public function createThumbnail(string $imagePath, int $width = 150, int $height = 150): ?string
    {
        if (!$this->gdAvailable) {
            return null;
        }

        try {
            $image = $this->imageManager->read(Storage::disk('public')->path($imagePath));
            $image->resize($width, $height);

            $fileInfo = pathinfo($imagePath);
            $thumbnailPath = 'thumbnails/' . $fileInfo['filename'] . "_{$width}x{$height}." . $fileInfo['extension'];
            $image->toJpeg(80)->save(Storage::disk('public')->path($thumbnailPath));

            return $thumbnailPath;
        } catch (\Exception $e) {
            Log::error('Failed to create thumbnail: ' . $e->getMessage());
            return null;
        }
    }
}