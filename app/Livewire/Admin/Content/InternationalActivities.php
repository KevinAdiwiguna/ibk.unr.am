<?php

namespace App\Livewire\Admin\Content;

use App\Models\InternationalActivity;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.admin')]
#[Title('International activities')]
class InternationalActivities extends ResourceComponent
{
    protected function modelClass(): string
    {
        return InternationalActivity::class;
    }

    protected function resourceTitle(): string
    {
        return 'International activities';
    }

    protected function resourceSingular(): string
    {
        return 'International activity';
    }

    protected function fields(): array
    {
        return [
            'title' => ['label' => 'Title', 'type' => 'text', 'rules' => 'required|string|max:255'],
            'year_label' => ['label' => 'Period', 'type' => 'text', 'rules' => 'required|string|max:50'],
            'type' => ['label' => 'Type', 'type' => 'text', 'rules' => 'required|string|max:255'],
            'location' => ['label' => 'Location', 'type' => 'text', 'rules' => 'required|string|max:255'],
            'description' => ['label' => 'Description', 'type' => 'textarea', 'rules' => 'nullable|string', 'rows' => 3],
            'is_visible' => ['label' => 'Visible', 'type' => 'checkbox', 'default' => true],
            'sort' => ['label' => 'Display order', 'type' => 'number', 'default' => 0, 'rules' => 'nullable|integer|min:0'],
        ];
    }

    protected function columns(): array
    {
        return [
            ['label' => 'Activity', 'key' => 'title', 'type' => 'text'],
            ['label' => 'Period', 'key' => 'year_label', 'type' => 'text'],
            ['label' => 'Type', 'key' => 'type', 'type' => 'text'],
            ['label' => 'Visible', 'key' => 'is_visible', 'type' => 'bool'],
        ];
    }
}
