<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Award extends Model
{
    protected $fillable = ['title', 'year', 'issuer', 'description', 'sort', 'is_visible'];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'sort' => 'integer',
            'is_visible' => 'boolean',
        ];
    }

    /** @param Builder<static> $query */
    public function scopeVisible(Builder $query): void
    {
        $query->where('is_visible', true);
    }
}
