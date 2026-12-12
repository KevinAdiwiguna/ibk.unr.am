<div class="mx-auto max-w-7xl">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <flux:heading size="xl">Media library</flux:heading>
            <flux:subheading class="mt-1">Images and documents available to every content form.</flux:subheading>
        </div>

        <label class="inline-flex cursor-pointer items-center gap-2 rounded-lg bg-zinc-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-zinc-700 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200">
            <flux:icon.arrow-up-tray class="size-4" />
            Upload file
            <input type="file" wire:model="upload" class="sr-only" accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx">
        </label>
    </div>

    @if ($upload)
        <div class="mt-4 flex items-center gap-3 rounded-lg border border-zinc-200 bg-white px-4 py-3 text-sm dark:border-zinc-700 dark:bg-zinc-800" aria-live="polite">
            <flux:icon.arrow-path class="size-4 animate-spin text-zinc-400" />
            <span wire:loading>Uploading {{ $upload->getClientOriginalName() }}…</span>
            <span wire:dirty wire:target="upload">Ready to upload</span>
        </div>
    @endif

    @error('upload')
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
    @enderror

    <div class="mt-5 flex flex-wrap items-center gap-3">
        <div class="w-full max-w-sm">
            <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass" placeholder="Search files…" aria-label="Search media files" />
        </div>
        <flux:select wire:model.live="type" class="w-40" aria-label="Filter media type">
            <flux:select.option value="all">All files</flux:select.option>
            <flux:select.option value="images">Images only</flux:select.option>
            <flux:select.option value="documents">Documents only</flux:select.option>
        </flux:select>
        <flux:badge color="zinc">{{ $media->total() }} files</flux:badge>
    </div>

    <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6">
        @forelse ($media as $item)
            <div class="group overflow-hidden rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-800" wire:key="media-{{ $item->id }}">
                <div class="flex aspect-[4/3] items-center justify-center bg-zinc-100 dark:bg-zinc-900/50">
                    @if ($item->is_image)
                        <img src="{{ $item->url }}" alt="{{ $item->alt }}" width="{{ $item->width ?? 400 }}" height="{{ $item->height ?? 300 }}" class="h-full w-full object-cover" loading="lazy">
                    @else
                        <flux:icon.document class="size-10 text-zinc-400" />
                    @endif
                </div>
                <div class="p-2.5">
                    <p class="truncate text-xs font-medium text-zinc-800 dark:text-zinc-100" title="{{ $item->filename }}">{{ $item->filename }}</p>
                    <p class="mt-0.5 truncate text-[10px] text-zinc-400">
                        {{ $item->disk === 'assets' ? 'Theme asset' : number_format($item->size / 1024, 0).' KB' }}
                        @if ($item->width) · {{ $item->width }}×{{ $item->height }} @endif
                    </p>
                    <div class="mt-2 flex items-center justify-between">
                        <a href="{{ $item->url }}" target="_blank" class="text-[10px] font-medium text-zinc-500 underline hover:text-zinc-800 dark:hover:text-zinc-200">Open</a>
                        @if ($item->disk !== 'assets')
                            <button
                                type="button"
                                wire:click="delete({{ $item->id }})"
                                wire:confirm="Delete this file if it is not in use?"
                                class="text-[10px] font-medium text-zinc-400 hover:text-red-600"
                            >Delete</button>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-xl border border-dashed border-zinc-300 px-6 py-16 text-center dark:border-zinc-600">
                <flux:icon.photo class="mx-auto size-8 text-zinc-400" />
                <p class="mt-3 text-sm font-medium text-zinc-700 dark:text-zinc-200">No media files found</p>
                <p class="mt-1 text-xs text-zinc-500">Upload an image or document to get started.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-5">{{ $media->links() }}</div>
</div>
