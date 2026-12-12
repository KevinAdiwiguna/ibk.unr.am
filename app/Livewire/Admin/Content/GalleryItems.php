<?php

namespace App\Livewire\Admin\Content;

use App\Models\GalleryItem;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.admin')]
#[Title('Gallery')]
class GalleryItems extends ResourceComponent
{
    protected function modelClass(): string
    {
        return GalleryItem::class;
    }

    protected function resourceTitle(): string
    {
        return 'Gallery';
    }

    protected function resourceSingular(): string
    {
        return 'Gallery entry';
    }

    protected function eagerLoad(): array
    {
        return ['media'];
    }

    protected function fields(): array
    {
        return [
            'title' => ['label' => 'Title / caption', 'type' => 'text', 'rules' => 'required|string|max:255'],
            'category' => ['label' => 'Category', 'type' => 'select', 'rules' => 'required|string|max:255', 'options' => [
                'Academic Activities' => 'Academic Activities',
                'Research Projects' => 'Research Projects',
                'International Activities' => 'International Activities',
                'Conferences' => 'Conferences',
                'Community Engagement' => 'Community Engagement',
                'Teaching Activities' => 'Teaching Activities',
            ]],
            'kind' => ['label' => 'Image type', 'type' => 'select', 'rules' => 'required|string|max:50', 'options' => ['photo' => 'Photograph', 'illustration' => 'Illustration']],
            'media_id' => ['label' => 'Image', 'type' => 'media', 'rules' => 'nullable|integer|exists:media,id'],
            'caption' => ['label' => 'Alt / description', 'type' => 'textarea', 'rules' => 'nullable|string', 'rows' => 2],
            'is_visible' => ['label' => 'Visible', 'type' => 'checkbox', 'default' => true],
            'sort' => ['label' => 'Display order', 'type' => 'number', 'default' => 0, 'rules' => 'nullable|integer|min:0'],
        ];
    }

    protected function columns(): array
    {
        return [
            ['label' => 'Entry', 'key' => 'title', 'type' => 'text'],
            ['label' => 'Category', 'key' => 'category', 'type' => 'text'],
            ['label' => 'Image', 'relation' => 'media', 'type' => 'media'],
            ['label' => 'Visible', 'key' => 'is_visible', 'type' => 'bool'],
            ['label' => 'Order', 'key' => 'sort', 'type' => 'number'],
        ];
    }

    protected function searchColumns(): array
    {
        return ['title', 'category'];
    }
}
