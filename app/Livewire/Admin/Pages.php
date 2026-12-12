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
#[Title('Pages')]
class Pages extends Component
{
    use RequiresAdmin;

    public string $search = '';

    public bool $showCreate = false;

    public string $newTitle = '';

    public string $newSlug = '';

    public function create(): void
    {
        $this->validate([
            'newTitle' => 'required|string|max:255',
            'newSlug' => 'nullable|string|max:255|alpha_dash',
        ]);

        $slug = $this->newSlug ?: Str::slug($this->newTitle);

        if (Page::where('slug', $slug)->exists()) {
            $this->addError('newSlug', 'That slug is already in use.');

            return;
        }

        $page = Page::create([
            'slug' => $slug,
            'title' => $this->newTitle,
            'template' => 'standard',
            'heading' => $this->newTitle,
            'is_published' => false,
            'robots' => 'index, follow',
            'sort' => (int) Page::max('sort') + 1,
        ]);

        PageSection::create([
            'page_id' => $page->id,
            'key' => 'content',
            'heading' => $this->newTitle,
            'is_visible' => true,
            'sort' => 0,
        ]);

        $this->showCreate = false;
        $this->newTitle = '';
        $this->newSlug = '';

        Flux::toast(variant: 'success', text: 'Page created. Add content and publish when ready.');

        $this->redirectRoute('admin.pages.edit', ['page' => $page->id], navigate: true);
    }

    public function delete(int $id): void
    {
        $page = Page::findOrFail($id);

        if ($page->is_core) {
            Flux::toast(variant: 'danger', text: 'Core pages use fixed routes and cannot be deleted. Unpublish instead.');

            return;
        }

        $page->delete();

        Flux::toast(variant: 'success', text: 'Page deleted.');
    }

    public function render(): View
    {
        $pages = Page::query()
            ->when($this->search, fn ($query) => $query->where('title', 'like', '%'.$this->search.'%')->orWhere('slug', 'like', '%'.$this->search.'%'))
            ->orderBy('sort')
            ->get();

        return view('livewire.admin.pages.index', ['pages' => $pages]);
    }
}
