<?php

namespace App\Livewire\Admin\Settings;

use App\Livewire\Admin\Settings\Concerns\ManagesSettings;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Appearance settings')]
class Appearance extends Component
{
    use ManagesSettings;

    protected function settingTitle(): string
    {
        return 'Appearance';
    }

    protected function settingDescription(): string
    {
        return 'Theme colours and typography used by the public website.';
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    protected function settingFields(): array
    {
        return [
            'appearance.theme_mode' => ['label' => 'Colour mode', 'type' => 'select', 'group' => 'appearance', 'optional' => false, 'options' => [
                'auto' => 'Follow system preference',
                'light' => 'Always light',
                'dark' => 'Always dark',
            ], 'rules' => 'required|in:auto,light,dark'],
            'appearance.accent_light' => ['label' => 'Accent — light mode', 'type' => 'color', 'group' => 'appearance', 'default' => '#a94f22', 'rules' => 'required|string|max:20'],
            'appearance.accent_dark' => ['label' => 'Accent — dark mode', 'type' => 'color', 'group' => 'appearance', 'default' => '#df9865', 'rules' => 'required|string|max:20'],
            'appearance.background_light' => ['label' => 'Background — light mode', 'type' => 'color', 'group' => 'appearance', 'default' => '#f1ece1', 'rules' => 'required|string|max:20'],
            'appearance.background_dark' => ['label' => 'Background — dark mode', 'type' => 'color', 'group' => 'appearance', 'default' => '#0b0d0b', 'rules' => 'required|string|max:20'],
            'appearance.display_font' => ['label' => 'Display typeface', 'type' => 'select', 'group' => 'appearance', 'optional' => false, 'options' => [
                'serif' => 'Instrument Serif (editorial)',
                'sans' => 'Inter (modern)',
            ], 'rules' => 'required|in:serif,sans'],
        ];
    }
}
