<div class="mx-auto max-w-4xl">
    <div>
        <flux:heading size="xl">Profile</flux:heading>
        <flux:subheading class="mt-1">Identity, biography, contact details, portrait, and CV.</flux:subheading>
    </div>

    <form wire:submit="save" class="mt-6 space-y-6">
        <div class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-800">
            <flux:heading size="lg">Identity</flux:heading>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <flux:input wire:model="form.full_name" label="Full name" />
                <flux:input wire:model="form.display_title" label="Display title" />
                <flux:input wire:model="form.professional_title" label="Professional title" class="sm:col-span-2" />
                <flux:input wire:model="form.affiliation" label="Affiliation" />
                <flux:input wire:model="form.department" label="Department" />
                <flux:input wire:model="form.location" label="Location" />
                <flux:input wire:model="form.teaching_since" label="Teaching since" />
            </div>
        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-800">
            <flux:heading size="lg">Contact</flux:heading>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <flux:input wire:model="form.email" type="email" label="Email" />
                <flux:input wire:model="form.phone" label="Phone" />
                <flux:input wire:model="form.address" label="Address" class="sm:col-span-2" />
            </div>
        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-800">
            <flux:heading size="lg">Biography</flux:heading>
            <div class="mt-4 space-y-4">
                <flux:textarea wire:model="form.short_bio" label="Short biography (homepage)" rows="3" />
                <flux:textarea wire:model="form.biography" label="Full biography" rows="8" description="Separate paragraphs with a blank line." />
                <flux:textarea wire:model="form.research_principle" label="Research principle" rows="2" />
                <flux:input wire:model="form.footer_role" label="Footer role" />
            </div>
        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-800">
            <flux:heading size="lg">Portrait and CV</flux:heading>
            <p class="mt-1 text-xs text-zinc-500">Choose files already uploaded in the media library.</p>
            <div class="mt-4 grid gap-5 sm:grid-cols-2">
                <x-admin.media-picker
                    field-key="photo_media_id"
                    label="Profile photograph"
                    :options="$images->mapWithKeys(fn ($item) => [$item->id => '['.$item->folder.'] '.$item->filename])->all()"
                    :selected="$photo"
                    accept="image"
                />
                <x-admin.media-picker
                    field-key="cv_media_id"
                    label="Curriculum vitae (PDF)"
                    :options="$documents->mapWithKeys(fn ($item) => [$item->id => '['.$item->folder.'] '.$item->filename])->all()"
                    :selected="$cv"
                    accept="document"
                />
            </div>
        </div>

        <div class="flex justify-end">
            <flux:button type="submit" variant="primary" icon="check" wire:loading.attr="disabled" wire:target="save"><span wire:loading.remove wire:target="save">Save profile</span><span wire:loading wire:target="save">Saving…</span></flux:button>
        </div>
    </form>
</div>
