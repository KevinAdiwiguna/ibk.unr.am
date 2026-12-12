<?php

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\RequiresAdmin;
use App\Models\Page;
use App\Models\PageSection;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Edit page')]
class PageEditor extends Component
{
    use RequiresAdmin;

    public Page $page;

    /** @var array<string, mixed> */
    public array $form = [];

    /** @var array<int, array<string, mixed>> */
    public array $sections = [];

    public function mount(Page $page): void
    {
        $this->page = $page;
        $this->form = [
            'title' => $page->title,
            'slug' => $page->slug,
            'eyebrow' => $page->eyebrow,
            'heading' => $page->heading,
            'intro' => $page->intro,
            'is_published' => $page->is_published,
            'sort' => $page->sort,
        ];

        $this->sections = $page->sections()->get()->map(fn (PageSection $section) => [
            'id' => $section->id,
            'key' => $section->key,
            'eyebrow' => $section->eyebrow,
            'heading' => $section->heading,
            'body' => $section->body,
            'is_visible' => $section->is_visible,
            'sort' => $section->sort,
        ])->all();
    }

    public function addSection(): void
    {
        if ($this->page->is_core) {
            return;
        }

        $this->sections[] = [
            'id' => null,
            'key' => 'section_'.Str::lower(Str::random(6)),
            'eyebrow' => null,
            'heading' => '',
            'body' => '',
            'is_visible' => true,
            'sort' => count($this->sections),
        ];
    }

    public function removeSection(int $index): void
    {
        if ($this->page->is_core) {
            return;
        }

        unset($this->sections[$index]);
        $this->sections = array_values($this->sections);
    }

    public function save(): void
    {
        $this->validate([
            'form.title' => 'required|string|max:255',
            'form.slug' => 'required|string|max:255|alpha_dash',
            'form.eyebrow' => 'nullable|string|max:255',
            'form.heading' => 'nullable|string',
            'form.intro' => 'nullable|string',
            'form.is_published' => 'boolean',
            'form.sort' => 'nullable|integer|min:0',
            'sections.*.key' => 'required|string|max:100',
            'sections.*.heading' => 'nullable|string',
            'sections.*.body' => 'nullable|string',
            'sections.*.is_visible' => 'boolean',
        ]);

        if (Page::where('slug', $this->form['slug'])->whereKeyNot($this->page->id)->exists()) {
            $this->addError('form.slug', 'That slug is already in use.');

            return;
        }

        $this->page->update([
            'title' => $this->form['title'],
            'slug' => $this->form['slug'],
            'eyebrow' => $this->form['eyebrow'],
            'heading' => $this->form['heading'],
            'intro' => $this->form['intro'],
            'is_published' => (bool) $this->form['is_published'],
            'sort' => $this->form['sort'] ?? 0,
        ]);

        $kept = [];

        foreach ($this->sections as $index => $section) {
            if ($section['id']) {
                $record = PageSection::query()->whereKey($section['id'])->first();

                if (! $record || $record->page_id !== $this->page->id) {
                    continue;
                }

                $record->update([
                    'eyebrow' => $section['eyebrow'] ?: null,
                    'heading' => $section['heading'] ?: null,
                    'body' => $section['body'] ?: null,
                    'is_visible' => (bool) $section['is_visible'],
                    'sort' => $index,
                ]);

                $kept[] = $record->id;
            } else {
                $record = PageSection::create([
                    'page_id' => $this->page->id,
                    'key' => $section['key'],
                    'eyebrow' => $section['eyebrow'] ?: null,
                    'heading' => $section['heading'] ?: null,
                    'body' => $section['body'] ?: null,
                    'is_visible' => (bool) $section['is_visible'],
                    'sort' => $index,
                ]);

                $kept[] = $record->id;
            }
        }

        if (! $this->page->is_core) {
            $this->page->sections()->whereNotIn('id', $kept)->delete();
        }

        Flux::toast(variant: 'success', text: 'Page saved.');
    }

    public function render(): View
    {
        return view('livewire.admin.pages.edit');
    }
}
