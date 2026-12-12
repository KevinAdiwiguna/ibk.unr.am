<?php

namespace App\Livewire\Admin\Content;

use App\Models\IntellectualProperty;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.admin')]
#[Title('Intellectual property')]
class IntellectualPropertyRecords extends ResourceComponent
{
    protected function modelClass(): string
    {
        return IntellectualProperty::class;
    }

    protected function resourceTitle(): string
    {
        return 'Intellectual property';
    }

    protected function resourceSingular(): string
    {
        return 'Intellectual property record';
    }

    protected function fields(): array
    {
        return [
            'title' => ['label' => 'Title', 'type' => 'textarea', 'rules' => 'required|string', 'rows' => 2],
            'year' => ['label' => 'Year', 'type' => 'number', 'rules' => 'required|integer|between:1900,2100'],
            'status' => ['label' => 'Status', 'type' => 'select', 'rules' => 'required|string|max:50', 'options' => ['granted' => 'Granted', 'registered' => 'Registered']],
            'reference' => ['label' => 'Reference number', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
            'is_published' => ['label' => 'Published', 'type' => 'checkbox', 'default' => true],
            'sort' => ['label' => 'Display order', 'type' => 'number', 'default' => 0, 'rules' => 'nullable|integer|min:0'],
        ];
    }

    protected function columns(): array
    {
        return [
            ['label' => 'Record', 'key' => 'title', 'type' => 'text'],
            ['label' => 'Year', 'key' => 'year', 'type' => 'number'],
            ['label' => 'Status', 'key' => 'status', 'type' => 'text'],
            ['label' => 'Reference', 'key' => 'reference', 'type' => 'text'],
            ['label' => 'Published', 'key' => 'is_published', 'type' => 'bool'],
        ];
    }

    protected function searchColumns(): array
    {
        return ['title', 'reference'];
    }
}
