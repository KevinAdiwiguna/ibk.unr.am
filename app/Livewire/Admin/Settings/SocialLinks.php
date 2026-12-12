<?php

namespace App\Livewire\Admin\Settings;

use App\Livewire\Admin\Content\ResourceComponent;
use App\Models\SocialLink;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.admin')]
#[Title('Social links')]
class SocialLinks extends ResourceComponent
{
    protected function modelClass(): string
    {
        return SocialLink::class;
    }

    protected function resourceTitle(): string
    {
        return 'Social and academic links';
    }

    protected function resourceSingular(): string
    {
        return 'Link';
    }

    protected function eagerLoad(): array
    {
        return ['icon'];
    }

    protected function fields(): array
    {
        return [
            'label' => ['label' => 'Label', 'type' => 'text', 'rules' => 'required|string|max:255'],
            'url' => ['label' => 'URL', 'type' => 'text', 'rules' => 'required|url|max:255'],
            'icon_media_id' => ['label' => 'Icon', 'type' => 'media', 'rules' => 'nullable|integer|exists:media,id'],
            'handle' => ['label' => 'Handle / subtitle', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
            'group' => ['label' => 'Group', 'type' => 'select', 'rules' => 'required|string|max:50', 'options' => ['academic' => 'Academic', 'social' => 'Social', 'contact' => 'Contact']],
            'is_visible' => ['label' => 'Visible', 'type' => 'checkbox', 'default' => true],
            'sort' => ['label' => 'Display order', 'type' => 'number', 'default' => 0, 'rules' => 'nullable|integer|min:0'],
        ];
    }

    protected function columns(): array
    {
        return [
            ['label' => 'Label', 'key' => 'label', 'type' => 'text'],
            ['label' => 'Icon', 'relation' => 'icon', 'type' => 'media'],
            ['label' => 'URL', 'key' => 'url', 'type' => 'text'],
            ['label' => 'Group', 'key' => 'group', 'type' => 'text'],
            ['label' => 'Visible', 'key' => 'is_visible', 'type' => 'bool'],
        ];
    }

    protected function searchColumns(): array
    {
        return ['label', 'url', 'handle'];
    }
}
