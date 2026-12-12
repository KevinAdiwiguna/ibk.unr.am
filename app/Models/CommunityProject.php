<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommunityProject extends Model
{
    protected $fillable = [
        'title', 'year_label', 'summary', 'description', 'focus_tags', 'location',
        'funding', 'thumbnail_media_id', 'sort', 'is_published',
    ];

    protected function casts(): array
    {
        return [
            'focus_tags' => 'array',
            'sort' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    /** @return BelongsTo<Media, $this> */
    public function thumbnail(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'thumbnail_media_id');
    }

    /** @param Builder<static> $query */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }
}
