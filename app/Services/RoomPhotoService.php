<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Handles room photo persistence on the public disk.
 * Callers store first and delete old files only after DB writes succeed.
 */
class RoomPhotoService
{
    public function store(UploadedFile $file): string
    {
        return $file->store('rooms', 'public');
    }

    public function delete(?string $path): void
    {
        if (! $path) {
            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
