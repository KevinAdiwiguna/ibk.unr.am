<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    protected $fillable = [
        'organization', 'role', 'type', 'start_label', 'end_label', 'is_current',
        'description', 'sort', 'is_visible',
    ];

    protected function casts(): array
    {
        return [
            'is_current' => 'boolean',
            'sort' => 'integer',
            'is_visible' => 'boolean',
        ];
    }

    public function getPeriodLabelAttribute(): string
    {
        return $this->end_label ? $this->start_label.'–'.$this->end_label : $this->start_label;
    }

    /** @param Builder<static> $query */
    public function scopeVisible(Builder $query): void
    {
        $query->where('is_visible', true);
    }
}
