<?php

namespace App\Livewire\Admin\Settings\Concerns;

use App\Livewire\Admin\Concerns\RequiresAdmin;
use App\Models\Media;
use App\Models\Setting;
use Flux\Flux;
use Illuminate\Contracts\View\View;

trait ManagesSettings
{
    use RequiresAdmin;

    /** @var array<string, mixed> */
    public array $form = [];

    /**
     * @return array<string, array<string, mixed>>
     */
    abstract protected function settingFields(): array;

    abstract protected function settingTitle(): string;

    abstract protected function settingDescription(): string;

    public function mount(): void
    {
        foreach ($this->settingFields() as $key => $field) {
            $this->form[$this->formKey($key)] = Setting::get($key, $field['default'] ?? '');
        }
    }

    public function save(): void
    {
        $rules = [];

        foreach ($this->settingFields() as $key => $field) {
            $rules['form.'.$this->formKey($key)] = $field['rules'] ?? 'nullable';
        }

        $this->validate($rules);

        foreach ($this->settingFields() as $key => $field) {
            Setting::set(
                $key,
                $this->form[$this->formKey($key)] ?? null,
                $field['group'] ?? 'general',
                $field['type'] ?? 'string',
            );
        }

        Flux::toast(variant: 'success', text: $this->settingTitle().' saved.');
    }

    public function render(): View
    {
        $fields = collect($this->settingFields())->map(function (array $field, string $key): array {
            if (($field['type'] ?? 'text') === 'media' && empty($field['options'])) {
                $field['options'] = Media::query()
                    ->orderBy('folder')
                    ->orderBy('filename')
                    ->get()
                    ->mapWithKeys(fn (Media $media) => [$media->id => '['.$media->folder.'] '.$media->filename])
                    ->all();
            } elseif (isset($field['options']) && is_callable($field['options'])) {
                $field['options'] = $field['options']();
            }

            $field['key'] = $key;
            $field['form_key'] = $this->formKey($key);

            return $field;
        })->all();

        return view('livewire.admin.settings.form', [
            'fields' => $fields,
            'heading' => $this->settingTitle(),
            'description' => $this->settingDescription(),
        ]);
    }

    private function formKey(string $settingKey): string
    {
        return str_replace(['.', '-'], '_', $settingKey);
    }
}
