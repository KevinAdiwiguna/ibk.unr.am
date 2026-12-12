<?php

namespace App\Livewire\Admin\Content;

use App\Models\Experience;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.admin')]
#[Title('Experience')]
class Experiences extends ResourceComponent
{
    protected function modelClass(): string
    {
        return Experience::class;
    }

    protected function resourceTitle(): string
    {
        return 'Professional experience';
    }

    protected function resourceSingular(): string
    {
        return 'Experience record';
    }

    protected function fields(): array
    {
        return [
            'organization' => ['label' => 'Organisation', 'type' => 'text', 'rules' => 'required|string|max:255'],
            'role' => ['label' => 'Role', 'type' => 'text', 'rules' => 'required|string|max:255'],
            'type' => ['label' => 'Type', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
            'start_label' => ['label' => 'Start', 'type' => 'text', 'rules' => 'required|string|max:50', 'help' => 'Example: 2024 or 2019.'],
            'end_label' => ['label' => 'End', 'type' => 'text', 'rules' => 'nullable|string|max:50', 'help' => 'Use Present for current roles.'],
            'is_current' => ['label' => 'Current role', 'type' => 'checkbox', 'default' => false],
            'description' => ['label' => 'Description', 'type' => 'textarea', 'rules' => 'nullable|string', 'rows' => 3],
            'is_visible' => ['label' => 'Visible', 'type' => 'checkbox', 'default' => true],
            'sort' => ['label' => 'Display order', 'type' => 'number', 'default' => 0, 'rules' => 'nullable|integer|min:0'],
        ];
    }

    protected function columns(): array
    {
        return [
            ['label' => 'Role', 'key' => 'role', 'type' => 'text'],
            ['label' => 'Organisation', 'key' => 'organization', 'type' => 'text'],
            ['label' => 'Start', 'key' => 'start_label', 'type' => 'text'],
            ['label' => 'End', 'key' => 'end_label', 'type' => 'text'],
            ['label' => 'Visible', 'key' => 'is_visible', 'type' => 'bool'],
        ];
    }

    protected function searchColumns(): array
    {
        return ['organization', 'role', 'type'];
    }
}
