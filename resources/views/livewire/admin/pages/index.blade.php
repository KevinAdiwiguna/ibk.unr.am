<div class="mx-auto max-w-7xl">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <flux:heading size="xl">Pages</flux:heading>
            <flux:subheading class="mt-1">Edit the copy, structure, and visibility of every public page.</flux:subheading>
        </div>
        <flux:button variant="primary" icon="plus" wire:click="$set('showCreate', true)">New page</flux:button>
    </div>

    <div class="mt-6 max-w-sm">
        <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass" placeholder="Search pages…" aria-label="Search pages" />
    </div>

    <div class="mt-4 overflow-hidden rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-800">
        <table class="min-w-full divide-y divide-zinc-200 text-sm dark:divide-zinc-700" aria-label="Pages">
            <thead class="bg-zinc-50 dark:bg-zinc-900/40">
                <tr>
                    <th scope="col" class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-[0.08em] text-zinc-500">Page</th>
                    <th scope="col" class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-[0.08em] text-zinc-500">Template</th>
                    <th scope="col" class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-[0.08em] text-zinc-500">Status</th>
                    <th scope="col" class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-[0.08em] text-zinc-500">Updated</th>
                    <th class="px-4 py-3 text-right text-[11px] font-semibold uppercase tracking-[0.08em] text-zinc-500">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100 dark:divide-zinc-700/70">
                @foreach ($pages as $page)
                    <tr wire:key="page-{{ $page->id }}" class="hover:bg-zinc-50 dark:hover:bg-zinc-700/30">
                        <td class="px-4 py-3">
                            <div class="font-medium text-zinc-800 dark:text-zinc-100">{{ $page->title }}</div>
                            <div class="text-xs text-zinc-400">/{{ $page->template === 'home' ? '' : $page->slug }}</div>
                        </td>
                        <td class="px-4 py-3"><flux:badge size="sm" color="zinc">{{ $page->template }}</flux:badge></td>
                        <td class="px-4 py-3">
                            <flux:badge size="sm" :color="$page->is_published ? 'green' : 'amber'">{{ $page->is_published ? 'Published' : 'Draft' }}</flux:badge>
                        </td>
                        <td class="px-4 py-3 text-xs text-zinc-500">{{ $page->updated_at?->diffForHumans() }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-1">
                                <flux:button size="sm" variant="subtle" icon="pencil-square" :href="route('admin.pages.edit', $page->id)" wire:navigate>Edit</flux:button>
                                @unless ($page->is_core)
                                    <flux:button size="sm" variant="subtle" icon="trash" wire:click="delete({{ $page->id }})" wire:confirm="Delete this page?" aria-label="Delete page" />
                                @endunless
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if ($showCreate)
        <div class="fixed inset-0 z-[60] flex items-start justify-center overflow-y-auto overscroll-contain bg-zinc-950/45 p-4 backdrop-blur-sm sm:p-8" wire:click.self="$set('showCreate', false)" wire:keydown.escape.window="$set('showCreate', false)" role="dialog" aria-modal="true" aria-labelledby="new-page-title">
            <div class="mt-10 w-full max-w-lg rounded-2xl border border-zinc-200 bg-white shadow-2xl dark:border-zinc-700 dark:bg-zinc-800">
                <div class="border-b border-zinc-200 px-6 py-5 dark:border-zinc-700">
                    <flux:heading size="lg" id="new-page-title">New page</flux:heading>
                    <flux:text class="mt-1 text-xs">Custom pages use the standard content template and live at /p/{slug}.</flux:text>
                </div>
                <form wire:submit="create" class="space-y-4 px-6 py-5">
                    <flux:input wire:model="newTitle" label="Page title" autofocus />
                    @error('newTitle') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                    <flux:input wire:model="newSlug" label="Slug" description="Leave blank to generate from the title." />
                    @error('newSlug') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                    <div class="flex justify-end gap-2 pt-2">
                        <flux:button type="button" variant="ghost" wire:click="$set('showCreate', false)">Cancel</flux:button>
                        <flux:button type="submit" variant="primary">Create page</flux:button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
