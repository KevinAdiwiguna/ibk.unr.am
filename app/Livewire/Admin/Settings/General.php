<?php

namespace App\Livewire\Admin\Settings;

use App\Livewire\Admin\Settings\Concerns\ManagesSettings;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('General settings')]
class General extends Component
{
    use ManagesSettings;

    protected function settingTitle(): string
    {
        return 'General settings';
    }

    protected function settingDescription(): string
    {
        return 'Identity, public URL, language, and footer details.';
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    protected function settingFields(): array
    {
        return [
            'general.site_name' => ['label' => 'Website name', 'group' => 'general', 'default' => 'Ida Bagus Ketut Widiartha, Ph.D.', 'rules' => 'required|string|max:255'],
            'general.site_description' => ['label' => 'Website description', 'type' => 'textarea', 'group' => 'general', 'rows' => 3, 'rules' => 'required|string'],
            'general.site_url' => ['label' => 'Website URL', 'group' => 'general', 'default' => config('app.url'), 'rules' => 'required|url|max:255'],
            'general.default_language' => ['label' => 'Default language', 'type' => 'select', 'group' => 'general', 'optional' => false, 'options' => ['en' => 'English', 'id' => 'Indonesian'], 'rules' => 'required|in:en,id'],
            'general.copyright' => ['label' => 'Copyright text', 'group' => 'general', 'rules' => 'nullable|string|max:255'],
            'general.credit_label' => ['label' => 'Credit label', 'group' => 'general', 'default' => 'kitacode.dev', 'rules' => 'nullable|string|max:255'],
            'general.credit_url' => ['label' => 'Credit URL', 'group' => 'general', 'default' => 'https://kitacode.dev', 'rules' => 'nullable|url|max:255'],
        ];
    }
}
