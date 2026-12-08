<?php

namespace App\Services;

use Cloudinary\Cloudinary;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class CloudinaryImageStorage
{
    public function isConfigured(): bool
    {
        return filled(config('services.cloudinary.url'));
    }

    /**
     * Upload an image to Cloudinary when configured; otherwise use local public
     * storage for local development. Returns a Cloudinary URL or local path.
     */
    public function upload(UploadedFile|string $file, string $folder): string
    {
        if (!$this->isConfigured()) {
            if ($file instanceof UploadedFile) {
                return $file->store($folder, 'public');
            }

            throw new RuntimeException('Cloudinary must be configured to move this image to persistent storage.');
        }

        $source = $file instanceof UploadedFile ? $file->getRealPath() : $file;
        $result = (new Cloudinary(config('services.cloudinary.url')))
            ->uploadApi()
            ->upload($source, ['folder' => $folder, 'resource_type' => 'image']);

        return $result['secure_url'];
    }

    public function localPathExists(string $path): bool
    {
        return Storage::disk('public')->exists($path);
    }

    public function localPath(string $path): string
    {
        return Storage::disk('public')->path($path);
    }
}
