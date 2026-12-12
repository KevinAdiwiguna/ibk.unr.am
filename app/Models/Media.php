<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    protected $table = 'media';

    protected $fillable = [
        'disk', 'path', 'filename', 'mime_type', 'size', 'width', 'height',
        'alt', 'title', 'folder', 'uploaded_by',
    ];

    protected function casts(): array
    {
        return [
            'size' => 'integer',
            'width' => 'integer',
            'height' => 'integer',
        ];
    }

    public function getUrlAttribute(): string
    {
        if ($this->disk === 'assets') {
            return asset($this->path);
        }

        return Storage::disk($this->disk ?: 'public')->url($this->path);
    }

    /** @param Builder<static> $query */
    public function scopeImages(Builder $query): void
    {
        $query->where('mime_type', 'like', 'image/%');
    }

    /** @param Builder<static> $query */
    public function scopeDocuments(Builder $query): void
    {
        $query->where(function (Builder $query): void {
            $query->where('mime_type', 'application/pdf')
                ->orWhere('mime_type', 'like', 'application/msword%')
                ->orWhere('mime_type', 'like', 'application/vnd.openxmlformats%');
        });
    }

    public function getIsImageAttribute(): bool
    {
        return str_starts_with((string) $this->mime_type, 'image/');
    }

    public function getIsSvgAttribute(): bool
    {
        return $this->mime_type === 'image/svg+xml';
    }

    public function getExtensionAttribute(): string
    {
        return strtolower(pathinfo($this->path, PATHINFO_EXTENSION));
    }
}
