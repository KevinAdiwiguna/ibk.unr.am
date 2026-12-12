<?php

namespace App\Livewire\Admin\Content;

use App\Models\Course;
use App\Models\TeachingGroup;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.admin')]
#[Title('Courses')]
class Courses extends ResourceComponent
{
    protected function modelClass(): string
    {
        return Course::class;
    }

    protected function resourceTitle(): string
    {
        return 'Courses';
    }

    protected function resourceSingular(): string
    {
        return 'Course';
    }

    protected function eagerLoad(): array
    {
        return ['group'];
    }

    protected function fields(): array
    {
        return [
            'teaching_group_id' => ['label' => 'Course group', 'type' => 'select', 'rules' => 'required|integer|exists:teaching_groups,id', 'options' => fn () => TeachingGroup::orderBy('sort')->pluck('name', 'id')->all()],
            'title' => ['label' => 'Course title', 'type' => 'text', 'rules' => 'required|string|max:255'],
            'description' => ['label' => 'Description', 'type' => 'textarea', 'rules' => 'required|string', 'rows' => 3],
            'exercises' => ['label' => 'Practical exercises', 'type' => 'lines', 'rules' => 'nullable|string', 'rows' => 4, 'help' => 'One exercise per line.'],
            'materials' => ['label' => 'Course materials', 'type' => 'textarea', 'rules' => 'nullable|string', 'rows' => 2],
            'resource_label' => ['label' => 'External resource label', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
            'resource_url' => ['label' => 'External resource URL', 'type' => 'text', 'rules' => 'nullable|url|max:255'],
            'is_visible' => ['label' => 'Visible', 'type' => 'checkbox', 'default' => true],
            'sort' => ['label' => 'Display order', 'type' => 'number', 'default' => 0, 'rules' => 'nullable|integer|min:0'],
        ];
    }

    protected function columns(): array
    {
        return [
            ['label' => 'Course', 'key' => 'title', 'type' => 'text'],
            ['label' => 'Group', 'relation' => 'group', 'attribute' => 'name', 'type' => 'text'],
            ['label' => 'Visible', 'key' => 'is_visible', 'type' => 'bool'],
            ['label' => 'Order', 'key' => 'sort', 'type' => 'number'],
        ];
    }

    protected function searchColumns(): array
    {
        return ['title', 'description'];
    }
}
