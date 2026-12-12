<?php

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\RequiresAdmin;
use App\Models\GalleryItem;
use App\Models\Media;
use App\Models\Page;
use App\Models\Project;
use App\Models\Publication;
use App\Models\ResearchArea;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Dashboard')]
class Dashboard extends Component
{
    use RequiresAdmin;

    public function render(): View
    {
        $recent = collect()
            ->merge(Project::latest('updated_at')->limit(3)->get()->map(fn ($item) => [
                'label' => 'Project', 'title' => $item->title, 'url' => route('admin.projects.index'), 'time' => $item->updated_at,
            ]))
            ->merge(Publication::latest('updated_at')->limit(3)->get()->map(fn ($item) => [
                'label' => 'Publication', 'title' => $item->title, 'url' => route('admin.publications.index'), 'time' => $item->updated_at,
            ]))
            ->merge(Page::latest('updated_at')->limit(3)->get()->map(fn ($item) => [
                'label' => 'Page', 'title' => $item->title, 'url' => route('admin.pages.index'), 'time' => $item->updated_at,
            ]))
            ->merge(GalleryItem::latest('updated_at')->limit(2)->get()->map(fn ($item) => [
                'label' => 'Gallery', 'title' => $item->title, 'url' => route('admin.gallery.index'), 'time' => $item->updated_at,
            ]))
            ->sortByDesc('time')
            ->take(7);

        return view('livewire.admin.dashboard', [
            'stats' => [
                ['label' => 'Published pages', 'value' => Page::where('is_published', true)->count(), 'href' => route('admin.pages.index'), 'icon' => 'document-text'],
                ['label' => 'Projects', 'value' => Project::count(), 'href' => route('admin.projects.index'), 'icon' => 'rectangle-stack'],
                ['label' => 'Publications', 'value' => Publication::count(), 'href' => route('admin.publications.index'), 'icon' => 'book-open'],
                ['label' => 'Gallery entries', 'value' => GalleryItem::count(), 'href' => route('admin.gallery.index'), 'icon' => 'photo'],
                ['label' => 'Media files', 'value' => Media::count(), 'href' => route('admin.media'), 'icon' => 'folder'],
                ['label' => 'Research areas', 'value' => ResearchArea::count(), 'href' => route('admin.research-areas.index'), 'icon' => 'squares-2x2'],
            ],
            'recent' => $recent,
        ]);
    }
}
