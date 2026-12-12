<?php

namespace App\Livewire\Admin\Content;

use App\Models\CommunityProject;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.admin')]
#[Title('Community projects')]
class CommunityProjects extends ResourceComponent
{
    protected function modelClass(): string
    {
        return CommunityProject::class;
    }

    protected function resourceTitle(): string
    {
        return 'Community projects';
    }

    protected function resourceSingular(): string
    {
        return 'Community project';
    }

    protected function eagerLoad(): array
    {
        return ['thumbnail'];
    }

    protected function fields(): array
    {
        return [
            'title' => ['label' => 'Title', 'type' => 'text', 'rules' => 'required|string|max:255'],
            'year_label' => ['label' => 'Year', 'type' => 'text', 'rules' => 'required|string|max:50'],
            'summary' => ['label' => 'Summary', 'type' => 'textarea', 'rules' => 'required|string', 'rows' => 3],
            'description' => ['label' => 'Description', 'type' => 'textarea', 'rules' => 'nullable|string', 'rows' => 4],
            'focus_tags' => ['label' => 'Focus tags', 'type' => 'lines', 'rules' => 'nullable|string', 'help' => 'One tag per line.'],
            'location' => ['label' => 'Location', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
            'funding' => ['label' => 'Funding', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
            'thumbnail_media_id' => ['label' => 'Illustration', 'type' => 'media', 'rules' => 'nullable|integer|exists:media,id'],
            'is_published' => ['label' => 'Published', 'type' => 'checkbox', 'default' => true],
            'sort' => ['label' => 'Display order', 'type' => 'number', 'default' => 0, 'rules' => 'nullable|integer|min:0'],
        ];
    }

    protected function columns(): array
    {
        return [
            ['label' => 'Project', 'key' => 'title', 'type' => 'text'],
            ['label' => 'Year', 'key' => 'year_label', 'type' => 'text'],
            ['label' => 'Illustration', 'relation' => 'thumbnail', 'type' => 'media'],
            ['label' => 'Published', 'key' => 'is_published', 'type' => 'bool'],
        ];
    }
}
