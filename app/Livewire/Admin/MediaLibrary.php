<?php

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\RequiresAdmin;
use App\Models\CommunityProject;
use App\Models\GalleryItem;
use App\Models\Media;
use App\Models\Page;
use App\Models\Profile;
use App\Models\Project;
use App\Models\ResearchArea;
use App\Models\SocialLink;
use App\Support\MediaStorage;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Media library')]
class MediaLibrary extends Component
{
    use RequiresAdmin;
    use WithFileUploads;
    use WithPagination;

    /** @var mixed */
    public $upload = null;

    public string $search = '';

    public string $type = 'all';

    public function updatedUpload(): void
    {
        $this->validate([
            'upload' => 'required|file|max:10240|mimes:jpg,jpeg,png,webp,pdf,doc,docx',
        ]);

        MediaStorage::store($this->upload, 'uploads', auth()->id());

        $this->upload = null;
        $this->resetPage();

        Flux::toast(variant: 'success', text: 'File uploaded.');
    }

    public function delete(int $id): void
    {
        $media = Media::findOrFail($id);

        if ($media->disk === 'assets') {
            Flux::toast(variant: 'danger', text: 'Reference assets are retained by the theme.');

            return;
        }

        if ($this->isInUse($media)) {
            Flux::toast(variant: 'danger', text: 'This file is still used by website content.');

            return;
        }

        Storage::disk($media->disk)->delete($media->path);
        $media->delete();

        Flux::toast(variant: 'success', text: 'File deleted.');
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedType(): void
    {
        $this->resetPage();
    }

    private function isInUse(Media $media): bool
    {
        return Profile::where('photo_media_id', $media->id)->orWhere('cv_media_id', $media->id)->exists()
            || SocialLink::where('icon_media_id', $media->id)->exists()
            || Page::where('og_image_id', $media->id)->exists()
            || Project::where('thumbnail_media_id', $media->id)->exists()
            || ResearchArea::where('icon_media_id', $media->id)->exists()
            || CommunityProject::where('thumbnail_media_id', $media->id)->exists()
            || GalleryItem::where('media_id', $media->id)->exists();
    }

    public function render(): View
    {
        $media = Media::query()
            ->when($this->type === 'images', fn ($query) => $query->images())
            ->when($this->type === 'documents', fn ($query) => $query->documents())
            ->when($this->search, fn ($query) => $query->where(fn ($query) => $query->where('filename', 'like', '%'.$this->search.'%')->orWhere('title', 'like', '%'.$this->search.'%')))
            ->orderByDesc('id')
            ->paginate(24);

        return view('livewire.admin.media-library', ['media' => $media]);
    }
}
