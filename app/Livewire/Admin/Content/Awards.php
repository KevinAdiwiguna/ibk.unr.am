<?php

namespace App\Livewire\Admin\Content;

use App\Models\Award;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.admin')]
#[Title('Awards')]
class Awards extends ResourceComponent
{
    protected function modelClass(): string
    {
        return Award::class;
    }

    protected function resourceTitle(): string
    {
        return 'Awards & recognition';
    }

    protected function resourceSingular(): string
    {
        return 'Award';
    }

    protected function fields(): array
    {
        return [
            'title' => ['label' => 'Title', 'type' => 'text', 'rules' => 'required|string|max:255'],
            'year' => ['label' => 'Year', 'type' => 'number', 'rules' => 'nullable|integer|between:1900,2100'],
            'issuer' => ['label' => 'Issuer', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
            'description' => ['label' => 'Description', 'type' => 'textarea', 'rules' => 'nullable|string', 'rows' => 3],
            'is_visible' => ['label' => 'Visible', 'type' => 'checkbox', 'default' => true],
            'sort' => ['label' => 'Display order', 'type' => 'number', 'default' => 0, 'rules' => 'nullable|integer|min:0'],
        ];
    }

    protected function columns(): array
    {
        return [
            ['label' => 'Award', 'key' => 'title', 'type' => 'text'],
            ['label' => 'Year', 'key' => 'year', 'type' => 'number'],
            ['label' => 'Issuer', 'key' => 'issuer', 'type' => 'text'],
            ['label' => 'Visible', 'key' => 'is_visible', 'type' => 'bool'],
        ];
    }
}
