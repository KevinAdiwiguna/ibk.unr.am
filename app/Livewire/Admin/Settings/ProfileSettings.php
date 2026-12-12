<?php

namespace App\Livewire\Admin\Settings;

use App\Models\Media;
use App\Models\Profile;
use App\Support\MediaStorage;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Profile settings')]
class ProfileSettings extends Component
{
    use WithFileUploads;

    /** @var array<string, mixed> */
    public array $form = [];

    /** @var array<string, mixed> */
    public array $uploads = [];

    public function mount(): void
    {
        $profile = Profile::current();

        $this->form = [
            'full_name' => $profile->full_name ?? 'Ida Bagus Ketut Widiartha',
            'display_title' => $profile->display_title ?? 'Ida Bagus Ketut Widiartha, Ph.D.',
            'professional_title' => $profile->professional_title ?? 'Lecturer · Researcher · Technology Practitioner',
            'location' => $profile->location ?? 'Mataram, Lombok, West Nusa Tenggara, Indonesia',
            'email' => $profile->email ?? 'widi@unram.ac.id',
            'phone' => $profile->phone,
            'affiliation' => $profile->affiliation ?? 'University of Mataram',
            'department' => $profile->department ?? 'Department of Informatics Engineering, Faculty of Engineering',
            'address' => $profile->address,
            'biography' => $profile->biography,
            'short_bio' => $profile->short_bio,
            'teaching_since' => $profile->teaching_since ?? '2019',
            'research_principle' => $profile->research_principle,
            'footer_role' => $profile->footer_role ?? 'Lecturer, researcher & technology practitioner.',
            'photo_media_id' => $profile->photo_media_id,
            'cv_media_id' => $profile->cv_media_id,
        ];
    }

    public function updatedUploads(mixed $value, string $key): void
    {
        if (! $value || ! in_array($key, ['photo_media_id', 'cv_media_id'], true)) {
            return;
        }

        $isCv = $key === 'cv_media_id';

        $this->validate([
            'uploads.'.$key => [
                'required',
                'file',
                'max:10240',
                $isCv ? 'mimes:pdf' : 'mimes:jpg,jpeg,png,webp',
            ],
        ]);

        $media = MediaStorage::store($value, 'uploads', auth()->id());

        $this->form[$key] = $media->id;
        unset($this->uploads[$key]);
        $this->resetErrorBag('uploads.'.$key);

        Flux::toast(variant: 'success', text: $isCv ? 'CV uploaded.' : 'Profile photo uploaded.');
    }

    public function save(): void
    {
        $this->validate([
            'form.full_name' => 'required|string|max:255',
            'form.display_title' => 'nullable|string|max:255',
            'form.professional_title' => 'nullable|string|max:255',
            'form.location' => 'nullable|string|max:255',
            'form.email' => 'nullable|email|max:255',
            'form.phone' => 'nullable|string|max:50',
            'form.affiliation' => 'nullable|string|max:255',
            'form.department' => 'nullable|string|max:255',
            'form.address' => 'nullable|string|max:255',
            'form.biography' => 'nullable|string',
            'form.short_bio' => 'nullable|string',
            'form.teaching_since' => 'nullable|string|max:20',
            'form.research_principle' => 'nullable|string',
            'form.footer_role' => 'nullable|string|max:255',
            'form.photo_media_id' => 'nullable|integer|exists:media,id',
            'form.cv_media_id' => 'nullable|integer|exists:media,id',
        ]);

        $data = $this->form;
        $data['photo_media_id'] = $data['photo_media_id'] ?: null;
        $data['cv_media_id'] = $data['cv_media_id'] ?: null;

        Profile::updateOrCreate(['id' => 1], $data);

        $this->uploads = [];

        Flux::toast(variant: 'success', text: 'Profile saved.');
    }

    public function render(): View
    {
        return view('livewire.admin.settings.profile', [
            'images' => Media::query()->images()->orderBy('folder')->orderBy('filename')->get(),
            'documents' => Media::query()->documents()->orderBy('folder')->orderBy('filename')->get(),
            'photo' => $this->form['photo_media_id'] ? Media::find($this->form['photo_media_id']) : null,
            'cv' => $this->form['cv_media_id'] ? Media::find($this->form['cv_media_id']) : null,
        ]);
    }
}
