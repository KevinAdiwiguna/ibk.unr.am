<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    protected $table = 'educations';

    protected $fillable = [
        'institution', 'degree', 'field', 'start_year', 'end_year', 'is_current',
        'description', 'sort', 'is_visible',
    ];

    protected function casts(): array
    {
        return [
            'start_year' => 'integer',
            'end_year' => 'integer',
            'is_current' => 'boolean',
            'sort' => 'integer',
            'is_visible' => 'boolean',
        ];
    }

    public function getPeriodLabelAttribute(): string
    {
        if (! $this->start_year) {
            return '';
        }

        $end = $this->is_current ? 'Present' : ($this->end_year ?: '');

        return $end ? $this->start_year.'–'.$end : (string) $this->start_year;
    }

    /** @param Builder<static> $query */
    public function scopeVisible(Builder $query): void
    {
        $query->where('is_visible', true);
    }
}
