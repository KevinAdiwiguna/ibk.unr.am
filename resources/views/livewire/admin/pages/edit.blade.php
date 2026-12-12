<div class="mx-auto max-w-5xl">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-zinc-500">
                <a href="{{ route('admin.pages.index') }}" wire:navigate class="hover:text-zinc-800 dark:hover:text-zinc-200">Pages</a>
                <span>/</span>
                <span>{{ $page->title }}</span>
            </div>
            <flux:heading size="xl" class="mt-2">Edit page</flux:heading>
            <flux:subheading class="mt-1">{{ $page->is_core ? 'Core page with a fixed public route.' : 'Custom page available at /p/'.$page->slug }}</flux:subheading>
        </div>
        <div class="flex gap-2">
            <flux:button :href="route('admin.pages.index')" wire:navigate variant="subtle">Back</flux:button>
            @if ($page->is_published)
                <flux:button :href="$page->template === 'home' ? route('home') : route('page.show', $page->slug)" target="_blank" variant="subtle" icon="arrow-top-right-on-square">View</flux:button>
            @endif
            <flux:button wire:click="save" variant="primary" icon="check" wire:loading.attr="disabled" wire:target="save">Save page</flux:button>
        </div>
    </div>

    <form wire:submit="save" class="mt-6 space-y-6">
        <div class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-800">
            <div class="flex items-center justify-between">
                <flux:heading size="lg">Page content</flux:heading>
                <flux:text class="mt-1 text-xs">SEO title, description, and social image are generated automatically from this page and your profile.</flux:text>
                <flux:badge :color="$form['is_published'] ? 'green' : 'amber'">{{ $form['is_published'] ? 'Published' : 'Draft' }}</flux:badge>
            </div>

            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <flux:input wire:model="form.title" label="Title" />
                <flux:input wire:model="form.slug" label="Slug" />
                <flux:input wire:model="form.eyebrow" label="Eyebrow" class="sm:col-span-2" />
                <flux:textarea wire:model="form.heading" label="Heading" rows="2" class="sm:col-span-2" description="Wrap a word with **double asterisks** for the accent italic. Use | for line breaks." />
                <flux:textarea wire:model="form.intro" label="Intro / lede" rows="3" class="sm:col-span-2" />
                <flux:input wire:model="form.sort" type="number" label="Display order" />
                <div class="flex items-end">
                    <flux:checkbox wire:model="form.is_published" label="Published" />
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-800">
            <div class="flex items-center justify-between">
                <div>
                    <flux:heading size="lg">Sections</flux:heading>
                    <flux:text class="text-xs">Section copy used by the page template.</flux:text>
                </div>
                @unless ($page->is_core)
                    <flux:button type="button" size="sm" variant="subtle" icon="plus" wire:click="addSection">Add section</flux:button>
                @endunless
            </div>

            <div class="mt-4 space-y-4">
                @foreach ($sections as $index => $section)
                    <div class="rounded-lg border border-zinc-200 p-4 dark:border-zinc-700" wire:key="section-{{ $index }}">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2">
                                <flux:badge size="sm" color="zinc">{{ $section['key'] }}</flux:badge>
                                <flux:checkbox wire:model="sections.{{ $index }}.is_visible" label="Visible" />
                            </div>
                            @unless ($page->is_core)
                                <flux:button type="button" size="sm" variant="subtle" icon="trash" wire:click="removeSection({{ $index }})" wire:confirm="Remove this section?" aria-label="Remove section" />
                            @endunless
                        </div>
                        <div class="mt-3 grid gap-3 sm:grid-cols-2">
                            <flux:input wire:model="sections.{{ $index }}.eyebrow" label="Eyebrow" />
                            <flux:input wire:model="sections.{{ $index }}.heading" label="Heading" />
                        </div>
                        <div class="mt-3">
                            <flux:textarea wire:model="sections.{{ $index }}.body" label="Body" rows="4" description="Blank lines create paragraphs. **Double asterisks** create accent italics in headings." />
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="flex justify-end">
            <flux:button type="submit" variant="primary" icon="check" wire:loading.attr="disabled" wire:target="save"><span wire:loading.remove wire:target="save">Save page</span><span wire:loading wire:target="save">Saving…</span></flux:button>
        </div>
    </form>
</div>
