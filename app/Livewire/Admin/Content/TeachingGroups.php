<?php

namespace App\Livewire\Admin\Content;

use App\Models\TeachingGroup;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.admin')]
#[Title('Teaching groups')]
class TeachingGroups extends ResourceComponent
{
    protected function modelClass(): string
    {
        return TeachingGroup::class;
    }

    protected function resourceTitle(): string
    {
        return 'Teaching groups';
    }

    protected function resourceSingular(): string
    {
        return 'Teaching group';
    }

    protected function eagerLoad(): array
    {
        return ['courses'];
    }

    protected function fields(): array
    {
        return [
            'name' => ['label' => 'Name', 'type' => 'text', 'rules' => 'required|string|max:255'],
            'slug' => ['label' => 'Slug', 'type' => 'text', 'rules' => 'nullable|string|max:255|alpha_dash'],
            'description' => ['label' => 'Description', 'type' => 'textarea', 'rules' => 'nullable|string', 'rows' => 3],
            'is_visible' => ['label' => 'Visible', 'type' => 'checkbox', 'default' => true],
            'sort' => ['label' => 'Display order', 'type' => 'number', 'default' => 0, 'rules' => 'nullable|integer|min:0'],
        ];
    }

    protected function columns(): array
    {
        return [
            ['label' => 'Group', 'key' => 'name', 'type' => 'text'],
            ['label' => 'Visible', 'key' => 'is_visible', 'type' => 'bool'],
            ['label' => 'Order', 'key' => 'sort', 'type' => 'number'],
        ];
    }
}
