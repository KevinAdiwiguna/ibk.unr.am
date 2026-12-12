<?php

namespace App\Livewire\Admin\Content;

use App\Models\ResearchArea;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.admin')]
#[Title('Research areas')]
class ResearchAreas extends ResourceComponent
{
    protected function modelClass(): string
    {
        return ResearchArea::class;
    }

    protected function resourceTitle(): string
    {
        return 'Research areas';
    }

    protected function resourceSingular(): string
    {
        return 'Research area';
    }

    protected function fields(): array
    {
        return [
            'name' => ['label' => 'Name', 'type' => 'text', 'rules' => 'required|string|max:255'],
            'slug' => ['label' => 'Slug', 'type' => 'text', 'rules' => 'nullable|string|max:255|alpha_dash'],
            'short_label' => ['label' => 'Short label', 'type' => 'text', 'rules' => 'nullable|string|max:255', 'help' => 'Used in filters and tags.'],
            'description' => ['label' => 'Description', 'type' => 'textarea', 'rules' => 'nullable|string', 'rows' => 3],
            'icon_media_id' => ['label' => 'Illustration', 'type' => 'media', 'rules' => 'nullable|integer|exists:media,id'],
            'is_featured' => ['label' => 'Show on homepage', 'type' => 'checkbox', 'default' => true],
            'is_visible' => ['label' => 'Visible', 'type' => 'checkbox', 'default' => true],
            'sort' => ['label' => 'Display order', 'type' => 'number', 'default' => 0, 'rules' => 'nullable|integer|min:0'],
        ];
    }

    protected function columns(): array
    {
        return [
            ['label' => 'Area', 'key' => 'name', 'type' => 'text'],
            ['label' => 'Short label', 'key' => 'short_label', 'type' => 'text'],
            ['label' => 'Illustration', 'relation' => 'icon', 'type' => 'media'],
            ['label' => 'Featured', 'key' => 'is_featured', 'type' => 'bool'],
            ['label' => 'Visible', 'key' => 'is_visible', 'type' => 'bool'],
            ['label' => 'Order', 'key' => 'sort', 'type' => 'number'],
        ];
    }
}
