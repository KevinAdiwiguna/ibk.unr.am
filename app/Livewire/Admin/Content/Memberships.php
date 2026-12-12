<?php

namespace App\Livewire\Admin\Content;

use App\Models\Membership;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.admin')]
#[Title('Memberships')]
class Memberships extends ResourceComponent
{
    protected function modelClass(): string
    {
        return Membership::class;
    }

    protected function resourceTitle(): string
    {
        return 'Memberships';
    }

    protected function resourceSingular(): string
    {
        return 'Membership';
    }

    protected function fields(): array
    {
        return [
            'name' => ['label' => 'Organisation', 'type' => 'text', 'rules' => 'required|string|max:255'],
            'role' => ['label' => 'Role', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
            'since' => ['label' => 'Member since', 'type' => 'text', 'rules' => 'nullable|string|max:50'],
            'description' => ['label' => 'Description', 'type' => 'textarea', 'rules' => 'nullable|string', 'rows' => 3],
            'is_visible' => ['label' => 'Visible', 'type' => 'checkbox', 'default' => true],
            'sort' => ['label' => 'Display order', 'type' => 'number', 'default' => 0, 'rules' => 'nullable|integer|min:0'],
        ];
    }

    protected function columns(): array
    {
        return [
            ['label' => 'Organisation', 'key' => 'name', 'type' => 'text'],
            ['label' => 'Since', 'key' => 'since', 'type' => 'text'],
            ['label' => 'Visible', 'key' => 'is_visible', 'type' => 'bool'],
            ['label' => 'Order', 'key' => 'sort', 'type' => 'number'],
        ];
    }
}
