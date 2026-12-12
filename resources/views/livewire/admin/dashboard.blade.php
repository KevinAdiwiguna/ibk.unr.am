<div class="mx-auto max-w-7xl">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <flux:heading size="xl">Dashboard</flux:heading>
            <flux:subheading class="mt-1">A working overview of the public website content.</flux:subheading>
        </div>
        <div class="flex gap-2">
            <flux:button :href="route('home')" target="_blank" icon="arrow-top-right-on-square" variant="subtle">View website</flux:button>
            <flux:button :href="route('admin.projects.index')" wire:navigate icon="plus" variant="primary">Add project</flux:button>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-2 gap-3 md:grid-cols-3 xl:grid-cols-6">
        @foreach ($stats as $stat)
            <a href="{{ $stat['href'] }}" wire:navigate class="group rounded-xl border border-zinc-200 bg-white p-4 transition hover:border-zinc-300 hover:shadow-sm dark:border-zinc-700 dark:bg-zinc-800">
                <div class="flex items-center justify-between">
                    <flux:icon :name="$stat['icon']" class="size-5 text-zinc-400" />
                    <flux:icon.arrow-up-right class="size-3.5 text-zinc-300 transition group-hover:text-zinc-500" />
                </div>
                <div class="mt-4 font-display text-3xl leading-none tracking-tight">{{ $stat['value'] }}</div>
                <div class="mt-1 text-xs text-zinc-500">{{ $stat['label'] }}</div>
            </a>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-[minmax(0,2fr)_minmax(0,1fr)]">
        <div class="rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-800">
            <div class="flex items-center justify-between border-b border-zinc-200 px-5 py-4 dark:border-zinc-700">
                <div>
                    <flux:heading size="lg">Recently updated</flux:heading>
                    <flux:text class="text-xs">Content changes across the CMS.</flux:text>
                </div>
            </div>
            <div class="divide-y divide-zinc-100 dark:divide-zinc-700/70">
                @forelse ($recent as $item)
                    <a href="{{ $item['url'] }}" wire:navigate class="flex items-center justify-between gap-4 px-5 py-3.5 transition hover:bg-zinc-50 dark:hover:bg-zinc-700/30">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <flux:badge size="sm" color="zinc">{{ $item['label'] }}</flux:badge>
                                <span class="text-[11px] text-zinc-400">{{ $item['time']?->diffForHumans() }}</span>
                            </div>
                            <p class="mt-1 truncate text-sm text-zinc-800 dark:text-zinc-100">{{ $item['title'] }}</p>
                        </div>
                        <flux:icon.chevron-right class="size-4 flex-none text-zinc-300" />
                    </a>
                @empty
                    <div class="px-5 py-12 text-center text-sm text-zinc-500">No content yet.</div>
                @endforelse
            </div>
        </div>

        <div class="space-y-6">
            <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-800">
                <flux:heading size="lg">Quick access</flux:heading>
                <div class="mt-4 grid gap-2">
                    @foreach ([
                        ['label' => 'Add a project', 'href' => route('admin.projects.index'), 'icon' => 'rectangle-stack'],
                        ['label' => 'Add a publication', 'href' => route('admin.publications.index'), 'icon' => 'book-open'],
                        ['label' => 'Edit pages', 'href' => route('admin.pages.index'), 'icon' => 'document-text'],
                        ['label' => 'Media library', 'href' => route('admin.media'), 'icon' => 'photo'],
                        ['label' => 'Website settings', 'href' => route('admin.settings.general'), 'icon' => 'cog-6-tooth'],
                    ] as $link)
                        <a href="{{ $link['href'] }}" wire:navigate class="flex items-center justify-between rounded-lg border border-zinc-200 px-3 py-2.5 text-sm transition hover:bg-zinc-50 dark:border-zinc-700 dark:hover:bg-zinc-700/30">
                            <span class="flex items-center gap-2"><flux:icon :name="$link['icon']" class="size-4 text-zinc-400" />{{ $link['label'] }}</span>
                            <flux:icon.chevron-right class="size-3.5 text-zinc-300" />
                        </a>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</div>
