<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Membership extends Model
{
    protected $fillable = ['name', 'role', 'since', 'description', 'sort', 'is_visible'];

    protected function casts(): array
    {
        return [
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
