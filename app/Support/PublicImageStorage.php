<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class PublicImageStorage
{
    public function store(UploadedFile $image): string
    {
        return $image->store('img', 'images');
    }

    public function delete(?string $path): void
    {
        if (! $path) {
            return;
        }

        if (str_starts_with($path, 'img/')) {
            Storage::disk('images')->delete($path);

            return;
        }

        if (
            str_starts_with($path, 'website-services/') ||
            str_starts_with($path, 'website-banners/')
        ) {
            if (! Storage::disk('public')->delete($path)) {
                throw new RuntimeException("Failed to delete stored image [{$path}].");
            }
        }
    }
}
