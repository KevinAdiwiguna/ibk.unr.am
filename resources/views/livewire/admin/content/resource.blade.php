@php
    $formatCell = function ($record, array $column) {
        $type = $column['type'] ?? 'text';
        $value = isset($column['relation'])
            ? data_get($record, $column['relation'].'.'.($column['attribute'] ?? 'name'))
            : data_get($record, $column['key'] ?? '');

        return match ($type) {
            'bool' => (bool) $value,
            'media' => isset($column['relation']) ? data_get($record, $column['relation']) : null,
            default => $value,
        };
    };
@endphp

<div class="mx-auto max-w-7xl">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <flux:heading size="xl">{{ $title }}</flux:heading>
            <flux:subheading class="mt-1">Create, edit, reorder, and publish content shown on the public website.</flux:subheading>
        </div>

        <flux:button variant="primary" icon="plus" wire:click="openCreate">
            Add {{ strtolower($singular) }}
        </flux:button>
    </div>

    <div class="mt-6 flex flex-wrap items-center gap-3">
        <div class="w-full max-w-sm">
            <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass" placeholder="Search {{ strtolower($title) }}…" aria-label="Search {{ strtolower($title) }}" />
        </div>
        <flux:badge color="zinc">{{ $records->total() }} records</flux:badge>
    </div>

    <div class="mt-4 overflow-hidden rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-800">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-zinc-200 text-sm dark:divide-zinc-700" aria-label="{{ $title }}">
                <thead class="sticky top-0 z-10 bg-zinc-50 dark:bg-zinc-900/90">
                    <tr>
                        @foreach ($tableColumns as $column)
                            <th scope="col" class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-[0.08em] text-zinc-500">
                                {{ $column['label'] }}
                            </th>
                        @endforeach
                        <th class="px-4 py-3 text-right text-[11px] font-semibold uppercase tracking-[0.08em] text-zinc-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-700/70">
                    @forelse ($records as $record)
                        <tr class="align-top transition hover:bg-zinc-50 dark:hover:bg-zinc-700/30" wire:key="row-{{ $record->getKey() }}">
                            @foreach ($tableColumns as $column)
                                @php $value = $formatCell($record, $column); @endphp
                                <td class="px-4 py-3">
                                    @if (($column['type'] ?? 'text') === 'bool')
                                        @php $stateLabel = in_array($column['key'] ?? '', ['is_published', 'is_visible'], true) ? ($value ? 'Visible' : 'Hidden') : ($value ? 'Yes' : 'No'); @endphp
                                        <flux:badge :color="$value ? 'green' : 'zinc'" size="sm">
                                            {{ $stateLabel }}
                                        </flux:badge>
                                    @elseif (($column['type'] ?? 'text') === 'media')
                                        @if ($value)
                                            <img src="{{ $value->url }}" alt="" width="56" height="40" class="h-10 w-14 rounded-md border border-zinc-200 object-cover dark:border-zinc-600">
                                        @else
                                            <span class="text-zinc-400">—</span>
                                        @endif
                                    @elseif (($column['type'] ?? 'text') === 'number')
                                        <span class="tabular-nums text-zinc-600 dark:text-zinc-300">{{ $value }}</span>
                                    @else
                                        <span class="block max-w-[46ch] truncate text-zinc-800 dark:text-zinc-100" title="{{ $value }}">
                                            {{ $value ?: '—' }}
                                        </span>
                                    @endif
                                </td>
                            @endforeach
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-1">
                                    <flux:button size="sm" variant="subtle" icon="pencil-square" wire:click="openEdit({{ $record->getKey() }})">Edit</flux:button>
                                    <flux:button
                                        size="sm"
                                        variant="subtle"
                                        icon="trash"
                                        wire:click="delete({{ $record->getKey() }})"
                                        wire:confirm="Delete this {{ strtolower($singular) }}? This cannot be undone."
                                        aria-label="Delete {{ $singular }}"
                                    />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($tableColumns) + 1 }}" class="px-4 py-16 text-center">
                                <div class="mx-auto max-w-sm">
                                    <flux:icon.document-text class="mx-auto size-8 text-zinc-400" />
                                    <p class="mt-3 text-sm font-medium text-zinc-700 dark:text-zinc-200">No {{ strtolower($title) }} yet</p>
                                    <p class="mt-1 text-xs text-zinc-500">Add the first record to start publishing content.</p>
                                    <flux:button class="mt-4" size="sm" variant="primary" wire:click="openCreate">Add {{ strtolower($singular) }}</flux:button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $records->links() }}
    </div>

    @if ($showModal)
        <div
            class="fixed inset-0 z-[60] flex items-start justify-center overflow-y-auto overscroll-contain bg-zinc-950/45 p-4 backdrop-blur-sm sm:p-8"
            wire:click.self="closeModal"
            wire:keydown.escape.window="closeModal"
            role="dialog"
            aria-modal="true"
            aria-labelledby="resource-modal-title"
        >
            <div class="my-6 w-full max-w-2xl rounded-2xl border border-zinc-200 bg-white shadow-2xl dark:border-zinc-700 dark:bg-zinc-800">
                <div class="flex items-start justify-between gap-4 border-b border-zinc-200 px-6 py-5 dark:border-zinc-700">
                    <div>
                        <flux:heading size="lg" id="resource-modal-title">{{ $editingId ? 'Edit' : 'Add' }} {{ strtolower($singular) }}</flux:heading>
                        <flux:text class="mt-1 text-xs">Changes appear on the public website immediately after saving.</flux:text>
                    </div>
                    <flux:button variant="subtle" icon="x-mark" wire:click="closeModal" aria-label="Close dialog" />
                </div>

                <form wire:submit="save" class="space-y-5 px-6 py-5">
                    @foreach ($fieldDefinitions as $key => $field)
                        @php
                            $type = $field['type'] ?? 'text';
                            $label = $field['label'] ?? \Illuminate\Support\Str::headline($key);
                            $help = $field['help'] ?? null;
                        @endphp

                        <div wire:key="field-{{ $key }}">
                            @switch($type)
                                @case('textarea')
                                @case('lines')
                                    <flux:textarea
                                        wire:model="form.{{ $key }}"
                                        :label="$label"
                                        :description="$help"
                                        rows="{{ $field['rows'] ?? 4 }}"
                                    />
                                    @break

                                @case('checkbox')
                                    <flux:checkbox wire:model="form.{{ $key }}" :label="$label" :description="$help" />
                                    @break

                                @case('number')
                                    <flux:input wire:model="form.{{ $key }}" type="number" :label="$label" :description="$help" />
                                    @break

                                @case('select')
                                    <flux:select wire:model="form.{{ $key }}" :label="$label" :description="$help">
                                        <flux:select.option value="">— None —</flux:select.option>
                                        @foreach (($field['options'] ?? []) as $optionValue => $optionLabel)
                                            <flux:select.option value="{{ $optionValue }}">{{ $optionLabel }}</flux:select.option>
                                        @endforeach
                                    </flux:select>
                                    @break

                                @case('media')
                                    <x-admin.media-picker
                                        :field-key="$key"
                                        :label="$label"
                                        :options="$field['options'] ?? []"
                                        :selected="! empty($form[$key]) ? \App\Models\Media::find($form[$key]) : null"
                                        :accept="$field['accept'] ?? 'image'"
                                        :description="$help"
                                    />
                                    @break

                                @case('multiselect')
                                    <fieldset>
                                        <legend class="text-sm font-medium text-zinc-800 dark:text-zinc-100">{{ $label }}</legend>
                                        @if ($help)
                                            <p class="mt-0.5 text-xs text-zinc-500">{{ $help }}</p>
                                        @endif
                                        <div class="mt-2 grid max-h-48 grid-cols-2 gap-2 overflow-y-auto rounded-lg border border-zinc-200 p-3 dark:border-zinc-700">
                                            @foreach (($field['options'] ?? []) as $optionValue => $optionLabel)
                                                <label class="flex items-center gap-2 text-sm text-zinc-700 dark:text-zinc-200">
                                                    <input type="checkbox" value="{{ $optionValue }}" wire:model="form.{{ $key }}" class="rounded border-zinc-300 text-zinc-900">
                                                    {{ $optionLabel }}
                                                </label>
                                            @endforeach
                                        </div>
                                    </fieldset>
                                    @break

                                @default
                                    <flux:input wire:model="form.{{ $key }}" :label="$label" :description="$help" />
                            @endswitch

                            @error('form.'.$key)
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    @endforeach

                    <div class="flex items-center justify-end gap-2 border-t border-zinc-200 pt-4 dark:border-zinc-700">
                        <flux:button type="button" variant="ghost" wire:click="closeModal">Cancel</flux:button>
                        <flux:button type="submit" variant="primary" icon="check" wire:loading.attr="disabled" wire:target="save"><span wire:loading.remove wire:target="save">Save {{ strtolower($singular) }}</span><span wire:loading wire:target="save">Saving…</span></flux:button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
