<?php

namespace App\Livewire\Admin\Content;

use App\Models\Education;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.admin')]
#[Title('Education')]
class Educations extends ResourceComponent
{
    protected function modelClass(): string
    {
        return Education::class;
    }

    protected function resourceTitle(): string
    {
        return 'Education';
    }

    protected function resourceSingular(): string
    {
        return 'Education record';
    }

    protected function fields(): array
    {
        return [
            'institution' => ['label' => 'Institution', 'type' => 'text', 'rules' => 'required|string|max:255'],
            'degree' => ['label' => 'Degree', 'type' => 'text', 'rules' => 'required|string|max:255'],
            'field' => ['label' => 'Field of study', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
            'start_year' => ['label' => 'Start year', 'type' => 'number', 'rules' => 'nullable|integer|between:1900,2100'],
            'end_year' => ['label' => 'Graduation year', 'type' => 'number', 'rules' => 'nullable|integer|between:1900,2100'],
            'is_current' => ['label' => 'Currently studying', 'type' => 'checkbox', 'default' => false],
            'description' => ['label' => 'Description', 'type' => 'textarea', 'rules' => 'nullable|string', 'rows' => 3],
            'is_visible' => ['label' => 'Visible', 'type' => 'checkbox', 'default' => true],
            'sort' => ['label' => 'Display order', 'type' => 'number', 'default' => 0, 'rules' => 'nullable|integer|min:0'],
        ];
    }

    protected function columns(): array
    {
        return [
            ['label' => 'Degree', 'key' => 'degree', 'type' => 'text'],
            ['label' => 'Institution', 'key' => 'institution', 'type' => 'text'],
            ['label' => 'Field', 'key' => 'field', 'type' => 'text'],
            ['label' => 'Visible', 'key' => 'is_visible', 'type' => 'bool'],
            ['label' => 'Order', 'key' => 'sort', 'type' => 'number'],
        ];
    }

    protected function searchColumns(): array
    {
        return ['institution', 'degree', 'field'];
    }
}
