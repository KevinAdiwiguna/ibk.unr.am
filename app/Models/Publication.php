<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Publication extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title', 'year', 'research_area_id', 'type', 'venue', 'url', 'sort', 'is_published',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'sort' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    /** @return BelongsTo<ResearchArea, $this> */
    public function researchArea(): BelongsTo
    {
        return $this->belongsTo(ResearchArea::class);
    }

    /** @param Builder<static> $query */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }
}
