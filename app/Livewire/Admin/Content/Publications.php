<?php

namespace App\Livewire\Admin\Content;

use App\Models\Publication;
use App\Models\ResearchArea;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.admin')]
#[Title('Publications')]
class Publications extends ResourceComponent
{
    protected function modelClass(): string
    {
        return Publication::class;
    }

    protected function resourceTitle(): string
    {
        return 'Publications';
    }

    protected function resourceSingular(): string
    {
        return 'Publication';
    }

    protected function eagerLoad(): array
    {
        return ['researchArea'];
    }

    protected function fields(): array
    {
        return [
            'title' => ['label' => 'Title', 'type' => 'textarea', 'rules' => 'required|string', 'rows' => 2],
            'year' => ['label' => 'Year', 'type' => 'number', 'rules' => 'required|integer|between:1900,2100', 'default' => (int) date('Y')],
            'research_area_id' => ['label' => 'Research area', 'type' => 'select', 'rules' => 'nullable|integer|exists:research_areas,id', 'options' => fn () => ResearchArea::orderBy('sort')->pluck('name', 'id')->all()],
            'type' => ['label' => 'Classification', 'type' => 'select', 'rules' => 'nullable|string|max:255', 'options' => [
                'Journal Article' => 'Journal Article',
                'Conference Paper' => 'Conference Paper',
                'Book Chapter' => 'Book Chapter',
                'Other' => 'Other',
            ]],
            'venue' => ['label' => 'Venue', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
            'url' => ['label' => 'Verified URL', 'type' => 'text', 'rules' => 'nullable|url|max:255'],
            'is_published' => ['label' => 'Published', 'type' => 'checkbox', 'default' => true],
            'sort' => ['label' => 'Display order', 'type' => 'number', 'default' => 0, 'rules' => 'nullable|integer|min:0'],
        ];
    }

    protected function columns(): array
    {
        return [
            ['label' => 'Title', 'key' => 'title', 'type' => 'text'],
            ['label' => 'Year', 'key' => 'year', 'type' => 'number'],
            ['label' => 'Area', 'relation' => 'researchArea', 'attribute' => 'short_label', 'type' => 'text'],
            ['label' => 'Type', 'key' => 'type', 'type' => 'text'],
            ['label' => 'Published', 'key' => 'is_published', 'type' => 'bool'],
        ];
    }

    protected function searchColumns(): array
    {
        return ['title', 'venue'];
    }

    protected function orderBy(): string
    {
        return 'year';
    }

    protected function orderDirection(): string
    {
        return 'desc';
    }
}
