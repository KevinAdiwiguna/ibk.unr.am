<?php

namespace App\Livewire\Admin\Content;

use App\Livewire\Admin\Concerns\RequiresAdmin;
use App\Models\Media;
use App\Support\MediaStorage;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

abstract class ResourceComponent extends Component
{
    use RequiresAdmin;
    use WithFileUploads;
    use WithPagination;

    public string $search = '';

    public bool $showModal = false;

    public ?int $editingId = null;

    /** @var array<string, mixed> */
    public array $form = [];

    /** @var array<string, mixed> */
    public array $uploads = [];

    abstract protected function modelClass(): string;

    abstract protected function resourceTitle(): string;

    abstract protected function resourceSingular(): string;

    /**
     * @return array<string, array<string, mixed>>
     */
    abstract protected function fields(): array;

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function columns(): array
    {
        return [
            ['label' => 'Title', 'key' => 'title', 'type' => 'text'],
            ['label' => 'Sort', 'key' => 'sort', 'type' => 'number'],
            ['label' => 'Visible', 'key' => 'is_visible', 'type' => 'bool'],
        ];
    }

    /**
     * @return array<int, string>
     */
    protected function searchColumns(): array
    {
        return ['title'];
    }

    /**
     * @return array<int, string>
     */
    protected function eagerLoad(): array
    {
        return [];
    }

    protected function orderBy(): string
    {
        return 'sort';
    }

    protected function orderDirection(): string
    {
        return 'asc';
    }

    protected function perPage(): int
    {
        return 15;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function prepareForSave(array $data): array
    {
        return $data;
    }

    protected function afterSave(Model $record): void
    {
        //
    }

    public function mount(): void
    {
        $this->form = $this->emptyForm();
    }

    public function openCreate(): void
    {
        $this->editingId = null;
        $this->form = $this->emptyForm();
        $this->uploads = [];
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        $record = $this->query()->findOrFail($id);
        $this->editingId = $record->getKey();
        $this->form = $this->formFromRecord($record);
        $this->uploads = [];
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->editingId = null;
        $this->uploads = [];
        $this->resetErrorBag();
    }

    public function updatedUploads(mixed $value, string $key): void
    {
        $field = $this->fields()[$key] ?? null;

        if (! $value || ! $field) {
            return;
        }

        $isDocument = ($field['accept'] ?? 'image') === 'document';

        $this->validate([
            'uploads.'.$key => [
                'required',
                'file',
                'max:10240',
                $isDocument ? 'mimes:pdf' : 'mimes:jpg,jpeg,png,webp',
            ],
        ], [], [
            'uploads.'.$key => $field['label'] ?? $key,
        ]);

        $media = MediaStorage::store($value, 'uploads', auth()->id());

        $this->form[$key] = $media->id;
        unset($this->uploads[$key]);
        $this->resetErrorBag('uploads.'.$key);

        Flux::toast(variant: 'success', text: ($field['label'] ?? 'Image').' uploaded.');
    }

    public function save(): void
    {
        $rules = [];

        foreach ($this->fields() as $key => $field) {
            $rules['form.'.$key] = $field['rules'] ?? 'nullable';
        }

        $this->validate($rules);

        /** @var class-string<Model> $modelClass */
        $modelClass = $this->modelClass();
        $record = $this->editingId
            ? $this->query()->findOrFail($this->editingId)
            : new $modelClass;

        $record->fill($this->attributesForSave());
        $record->save();

        $this->syncRelations($record);
        $this->afterSave($record);

        $this->showModal = false;
        $this->editingId = null;
        $this->uploads = [];
        $this->form = $this->emptyForm();

        Flux::toast(variant: 'success', text: $this->resourceSingular().' saved.');
    }

    public function delete(int $id): void
    {
        $record = $this->query()->findOrFail($id);
        $record->delete();

        Flux::toast(variant: 'success', text: $this->resourceSingular().' deleted.');
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function render(): View
    {
        $fields = collect($this->fields())->map(function (array $field): array {
            if (($field['type'] ?? null) === 'media' && empty($field['options'])) {
                $query = Media::query()
                    ->when(
                        ($field['accept'] ?? 'image') === 'document',
                        fn ($query) => $query->documents(),
                        fn ($query) => $query->images(),
                    )
                    ->orderBy('folder')
                    ->orderBy('filename');

                $field['options'] = $query->get()
                    ->mapWithKeys(fn (Media $media) => [$media->id => '['.$media->folder.'] '.$media->filename])
                    ->all();
            } elseif (isset($field['options']) && is_callable($field['options'])) {
                $field['options'] = $field['options']();
            }

            return $field;
        })->all();

        return view('livewire.admin.content.resource', [
            'records' => $this->query()->paginate($this->perPage()),
            'fieldDefinitions' => $fields,
            'tableColumns' => $this->columns(),
            'title' => $this->resourceTitle(),
            'singular' => $this->resourceSingular(),
        ]);
    }

    /**
     * @return Builder<Model>
     */
    protected function query(): Builder
    {
        $modelClass = $this->modelClass();
        $query = $modelClass::query()->with($this->eagerLoad());

        if (filled($this->search)) {
            $query->where(function ($query) {
                foreach ($this->searchColumns() as $column) {
                    $query->orWhere($column, 'like', '%'.$this->search.'%');
                }
            });
        }

        return $query->orderBy($this->orderBy(), $this->orderDirection());
    }

    /**
     * @return array<string, mixed>
     */
    protected function emptyForm(): array
    {
        $form = [];

        foreach ($this->fields() as $key => $field) {
            $form[$key] = $field['default'] ?? match ($field['type'] ?? 'text') {
                'checkbox' => false,
                'multiselect' => [],
                'number' => null,
                default => '',
            };
        }

        return $form;
    }

    /**
     * @return array<string, mixed>
     */
    protected function formFromRecord(Model $record): array
    {
        $form = [];

        foreach ($this->fields() as $key => $field) {
            $value = $record->getAttribute($key);

            if (($field['type'] ?? null) === 'lines') {
                $value = is_array($value) ? implode("\n", $value) : (string) $value;
            }

            if (($field['type'] ?? null) === 'multiselect') {
                $relation = $field['relation'] ?? null;
                $value = $relation
                    ? $record->{$relation}()->pluck('id')->all()
                    : (array) $value;
            }

            $form[$key] = $value ?? $field['default'] ?? (($field['type'] ?? null) === 'checkbox' ? false : '');
        }

        return $form;
    }

    /**
     * @return array<string, mixed>
     */
    protected function attributesForSave(): array
    {
        $attributes = [];

        foreach ($this->fields() as $key => $field) {
            $type = $field['type'] ?? 'text';
            $value = $this->form[$key] ?? null;

            if ($type === 'multiselect') {
                continue;
            }

            if ($type === 'lines') {
                $value = collect(preg_split('/\R/', (string) $value) ?: [])
                    ->map(fn (string $line) => trim($line))
                    ->filter()
                    ->values()
                    ->all();
                $value = $value === [] ? null : $value;
            }

            if ($type === 'checkbox') {
                $value = (bool) $value;
            }

            if (in_array($type, ['media', 'select'], true) && $value === '') {
                $value = null;
            }

            $attributes[$key] = $value;
        }

        return $this->prepareForSave($attributes);
    }

    protected function syncRelations(Model $record): void
    {
        foreach ($this->fields() as $key => $field) {
            if (($field['type'] ?? null) !== 'multiselect' || empty($field['relation'])) {
                continue;
            }

            $record->{$field['relation']}()->sync($this->form[$key] ?? []);
        }
    }
}
