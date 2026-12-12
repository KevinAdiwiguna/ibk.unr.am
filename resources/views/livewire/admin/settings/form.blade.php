<div class="mx-auto max-w-3xl">
    <div>
        <flux:heading size="xl">{{ $heading }}</flux:heading>
        <flux:subheading class="mt-1">{{ $description }}</flux:subheading>
    </div>

    <form wire:submit="save" class="mt-6 space-y-5 rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-800">
        @foreach ($fields as $field)
            <div wire:key="setting-{{ $field['key'] }}">
                @switch($field['type'] ?? 'text')
                    @case('textarea')
                        <flux:textarea wire:model="form.{{ $field['form_key'] }}" :label="$field['label']" :description="$field['help'] ?? null" rows="{{ $field['rows'] ?? 4 }}" />
                        @break

                    @case('media')
                    @case('select')
                        <flux:select wire:model="form.{{ $field['form_key'] }}" :label="$field['label']" :description="$field['help'] ?? null">
                            @if (($field['optional'] ?? true))
                                <flux:select.option value="">— None —</flux:select.option>
                            @endif
                            @foreach (($field['options'] ?? []) as $value => $label)
                                <flux:select.option value="{{ $value }}">{{ $label }}</flux:select.option>
                            @endforeach
                        </flux:select>
                        @if (($field['type'] ?? 'text') === 'media' && ! empty($form[$field['key']]))
                            @php $selected = \App\Models\Media::find($form[$field['key']]); @endphp
                            @if ($selected)
                                <img src="{{ $selected->url }}" alt="" width="144" height="96" class="mt-2 h-24 w-36 rounded-lg border border-zinc-200 object-cover dark:border-zinc-600">
                            @endif
                        @endif
                        @break

                    @case('color')
                        <div>
                            <flux:label>{{ $field['label'] }}</flux:label>
                            <div class="mt-1.5 flex items-center gap-3">
                                <input type="color" wire:model.live="form.{{ $field['form_key'] }}" aria-label="{{ $field['label'] }}" class="h-10 w-12 cursor-pointer rounded border border-zinc-300 bg-transparent dark:border-zinc-600">
                                <flux:input wire:model="form.{{ $field['form_key'] }}" aria-label="{{ $field['label'] }} hex value" class="max-w-40 font-mono text-sm" />
                            </div>
                            @if (! empty($field['help']))
                                <p class="mt-1 text-xs text-zinc-500">{{ $field['help'] }}</p>
                            @endif
                        </div>
                        @break

                    @default
                        <flux:input wire:model="form.{{ $field['form_key'] }}" :label="$field['label']" :description="$field['help'] ?? null" />
                @endswitch

                @error('form.'.($field['form_key'] ?? $field['key']))
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
        @endforeach

        <div class="flex justify-end border-t border-zinc-200 pt-5 dark:border-zinc-700">
            <flux:button type="submit" variant="primary" icon="check" wire:loading.attr="disabled" wire:target="save"><span wire:loading.remove wire:target="save">Save settings</span><span wire:loading wire:target="save">Saving…</span></flux:button>
        </div>
    </form>
</div>
