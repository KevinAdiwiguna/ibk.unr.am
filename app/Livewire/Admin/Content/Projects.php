<?php

namespace App\Livewire\Admin\Content;

use App\Models\Project;
use App\Models\ResearchArea;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.admin')]
#[Title('Projects')]
class Projects extends ResourceComponent
{
    protected function modelClass(): string
    {
        return Project::class;
    }

    protected function resourceTitle(): string
    {
        return 'Projects';
    }

    protected function resourceSingular(): string
    {
        return 'Project';
    }

    protected function eagerLoad(): array
    {
        return ['thumbnail', 'researchAreas'];
    }

    protected function fields(): array
    {
        return [
            'title' => ['label' => 'Title', 'type' => 'text', 'rules' => 'required|string|max:255'],
            'slug' => ['label' => 'Slug', 'type' => 'text', 'rules' => 'nullable|string|max:255|alpha_dash', 'help' => 'Leave blank to generate from the title.'],
            'summary' => ['label' => 'Summary', 'type' => 'textarea', 'rules' => 'required|string', 'rows' => 3],
            'description' => ['label' => 'Description', 'type' => 'textarea', 'rules' => 'nullable|string', 'rows' => 5],
            'year_label' => ['label' => 'Year label', 'type' => 'text', 'rules' => 'nullable|string|max:50', 'help' => 'Examples: 2024, 2018–2019, 2025.'],
            'category' => ['label' => 'Primary research area', 'type' => 'select', 'rules' => 'nullable|string|max:255', 'options' => fn () => ResearchArea::orderBy('sort')->pluck('name', 'short_label')->all()],
            'funding' => ['label' => 'Funding', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
            'thumbnail_media_id' => ['label' => 'Illustration / thumbnail', 'type' => 'media', 'rules' => 'nullable|integer|exists:media,id'],
            'external_url' => ['label' => 'External URL', 'type' => 'text', 'rules' => 'nullable|url|max:255'],
            'research_areas' => ['label' => 'Research areas', 'type' => 'multiselect', 'relation' => 'researchAreas', 'rules' => 'array', 'options' => fn () => ResearchArea::orderBy('sort')->pluck('name', 'id')->all()],
            'is_featured' => ['label' => 'Featured on homepage', 'type' => 'checkbox', 'default' => true],
            'is_published' => ['label' => 'Published', 'type' => 'checkbox', 'default' => true],
            'sort' => ['label' => 'Display order', 'type' => 'number', 'default' => 0, 'rules' => 'nullable|integer|min:0'],
        ];
    }

    protected function columns(): array
    {
        return [
            ['label' => 'Project', 'key' => 'title', 'type' => 'text'],
            ['label' => 'Year', 'key' => 'year_label', 'type' => 'text'],
            ['label' => 'Image', 'relation' => 'thumbnail', 'type' => 'media'],
            ['label' => 'Featured', 'key' => 'is_featured', 'type' => 'bool'],
            ['label' => 'Published', 'key' => 'is_published', 'type' => 'bool'],
            ['label' => 'Order', 'key' => 'sort', 'type' => 'number'],
        ];
    }

    protected function searchColumns(): array
    {
        return ['title', 'summary', 'category'];
    }
}
