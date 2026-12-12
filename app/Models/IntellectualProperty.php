<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class IntellectualProperty extends Model
{
    protected $fillable = ['title', 'year', 'status', 'reference', 'sort', 'is_published'];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'sort' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    /** @param Builder<static> $query */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }
}
