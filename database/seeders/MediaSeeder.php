<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Support\ReferenceMedia;
use Illuminate\Database\Seeder;

class MediaSeeder extends Seeder
{
    public function run(): void
    {
        foreach (ReferenceMedia::all() as $item) {
            $this->store($item['path'], $item['title'], $item['alt'], $item['folder']);
        }

        $this->store('assets/og/academic-card.png', 'Academic card', 'Ida Bagus Ketut Widiartha — lecturer and researcher at the University of Mataram', 'og');
    }

    private function store(string $path, string $title, string $alt, string $folder): void
    {
        $absolute = public_path($path);
        $mime = is_file($absolute) ? (mime_content_type($absolute) ?: null) : null;
        $size = is_file($absolute) ? filesize($absolute) : 0;
        $width = null;
        $height = null;

        if (is_file($absolute) && $mime !== 'image/svg+xml') {
            $info = @getimagesize($absolute);
            if ($info !== false) {
                $width = $info[0];
                $height = $info[1];
            }
        }

        Media::updateOrCreate(
            ['disk' => 'assets', 'path' => $path],
            [
                'filename' => basename($path),
                'mime_type' => $mime,
                'size' => $size,
                'width' => $width,
                'height' => $height,
                'title' => $title,
                'alt' => $alt,
                'folder' => $folder,
            ],
        );
    }
}
