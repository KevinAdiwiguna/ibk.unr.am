<?php

namespace App\Support;

use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class MediaStorage
{
    public static function store(UploadedFile $file, string $folder = 'uploads', int|string|null $userId = null): Media
    {
        $path = $file->store('media/'.$folder, 'public');

        if (! is_string($path)) {
            throw new \RuntimeException('Unable to store the uploaded file.');
        }

        $absolute = Storage::disk('public')->path($path);
        $mime = $file->getMimeType();
        $width = null;
        $height = null;

        if ($mime !== 'image/svg+xml' && str_starts_with((string) $mime, 'image/')) {
            $info = @getimagesize($absolute);
            if ($info !== false) {
                $width = $info[0];
                $height = $info[1];
            }
        }

        return Media::create([
            'disk' => 'public',
            'path' => $path,
            'filename' => $file->getClientOriginalName(),
            'mime_type' => $mime,
            'size' => $file->getSize(),
            'width' => $width,
            'height' => $height,
            'title' => $file->getClientOriginalName(),
            'folder' => $folder,
            'uploaded_by' => $userId !== null ? (int) $userId : null,
        ]);
    }
}
