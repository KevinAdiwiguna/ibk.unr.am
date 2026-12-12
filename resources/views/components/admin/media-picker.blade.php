@props([
    'fieldKey',
    'label',
    'options' => [],
    'selected' => null,
    'accept' => 'image',
    'description' => null,
])

<div>
    <p class="text-sm font-medium text-zinc-800 dark:text-zinc-100">{{ $label }}</p>
    @if ($description)
        <p class="mt-0.5 text-xs text-zinc-500">{{ $description }}</p>
    @endif

    @if ($selected)
        <div class="mt-3 flex items-center gap-3">
            @if (str_starts_with((string) $selected->mime_type, 'image/'))
                <img src="{{ $selected->url }}" alt="" width="120" height="80" class="h-20 w-30 rounded-md border border-zinc-200 object-cover dark:border-zinc-600">
            @else
                <flux:icon.document class="size-8 text-zinc-400" />
            @endif
            <div class="min-w-0">
                <p class="truncate text-xs font-medium text-zinc-700 dark:text-zinc-200">{{ $selected->filename }}</p>
                <a href="{{ $selected->url }}" target="_blank" class="text-[10px] text-zinc-400 underline hover:text-zinc-700 dark:hover:text-zinc-200">Open file</a>
            </div>
        </div>
    @endif

    <div class="mt-3 rounded-lg border border-dashed border-zinc-300 p-3 dark:border-zinc-600">
        <label class="block text-xs font-medium text-zinc-600 dark:text-zinc-300">
            {{ $selected ? 'Replace with a new upload' : 'Upload directly' }}
            <span class="block font-normal text-zinc-400">JPG, PNG, WebP{{ $accept === 'document' ? ' or PDF' : '' }} · max 10 MB</span>
        </label>
        <input
            type="file"
            wire:model="uploads.{{ $fieldKey }}"
            accept="{{ $accept === 'document' ? '.pdf' : '.jpg,.jpeg,.png,.webp' }}"
            class="mt-2 block w-full text-xs text-zinc-500 file:mr-3 file:rounded-md file:border-0 file:bg-zinc-900 file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-white hover:file:bg-zinc-700 dark:file:bg-white dark:file:text-zinc-900"
        >
        <div wire:loading wire:target="uploads.{{ $fieldKey }}" class="mt-1 text-xs text-zinc-500">Uploading…</div>
        @error('uploads.'.$fieldKey)
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <details class="mt-3">
        <summary class="cursor-pointer text-xs text-zinc-500 hover:text-zinc-800 dark:hover:text-zinc-200">Or choose an existing file</summary>
        <div class="mt-2">
            <flux:select wire:model="form.{{ $fieldKey }}">
                <flux:select.option value="">— None —</flux:select.option>
                @foreach ($options as $value => $optionLabel)
                    <flux:select.option value="{{ $value }}">{{ $optionLabel }}</flux:select.option>
                @endforeach
            </flux:select>
        </div>
    </details>
</div>
