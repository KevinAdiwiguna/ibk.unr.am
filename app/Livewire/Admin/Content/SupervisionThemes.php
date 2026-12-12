<?php

namespace App\Livewire\Admin\Content;

use App\Models\SupervisionTheme;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.admin')]
#[Title('Supervision themes')]
class SupervisionThemes extends ResourceComponent
{
    protected function modelClass(): string
    {
        return SupervisionTheme::class;
    }

    protected function resourceTitle(): string
    {
        return 'Supervision themes';
    }

    protected function resourceSingular(): string
    {
        return 'Supervision theme';
    }

    protected function fields(): array
    {
        return [
            'title' => ['label' => 'Title', 'type' => 'text', 'rules' => 'required|string|max:255'],
            'description' => ['label' => 'Description', 'type' => 'textarea', 'rules' => 'required|string', 'rows' => 3],
            'is_visible' => ['label' => 'Visible', 'type' => 'checkbox', 'default' => true],
            'sort' => ['label' => 'Display order', 'type' => 'number', 'default' => 0, 'rules' => 'nullable|integer|min:0'],
        ];
    }

    protected function columns(): array
    {
        return [
            ['label' => 'Theme', 'key' => 'title', 'type' => 'text'],
            ['label' => 'Visible', 'key' => 'is_visible', 'type' => 'bool'],
            ['label' => 'Order', 'key' => 'sort', 'type' => 'number'],
        ];
    }
}
