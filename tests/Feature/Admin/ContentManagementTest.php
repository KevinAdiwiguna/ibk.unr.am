<?php

namespace Tests\Feature\Admin;

use App\Livewire\Admin\Content\Projects;
use App\Livewire\Admin\MediaLibrary;
use App\Livewire\Admin\PageEditor;
use App\Livewire\Admin\Pages;
use App\Livewire\Admin\Settings\Appearance;
use App\Livewire\Admin\Settings\General;
use App\Models\Media;
use App\Models\Page;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ContentManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
        $this->admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($this->admin);
    }

    public function test_project_can_be_created_updated_and_deleted_from_the_cms(): void
    {
        Livewire::test(Projects::class)
            ->call('openCreate')
            ->set('form.title', 'A New Research Project')
            ->set('form.summary', 'A concise project summary.')
            ->set('form.description', 'A longer description.')
            ->set('form.is_published', true)
            ->call('save')
            ->assertHasNoErrors();

        $project = Project::where('title', 'A New Research Project')->firstOrFail();

        $this->assertSame('a-new-research-project', $project->slug);

        $this->get('/research')->assertOk()->assertSee('A New Research Project');

        Livewire::test(Projects::class)
            ->call('openEdit', $project->id)
            ->set('form.title', 'A Revised Research Project')
            ->call('save')
            ->assertHasNoErrors();

        $this->get('/research')->assertSee('A Revised Research Project');

        Livewire::test(Projects::class)->call('delete', $project->id);

        $this->assertSoftDeleted('projects', ['id' => $project->id]);
        $this->get('/research')->assertDontSee('A Revised Research Project');
    }

    public function test_custom_page_can_be_created_from_the_cms(): void
    {
        Livewire::test(Pages::class)
            ->set('newTitle', 'Privacy Policy')
            ->set('newSlug', 'privacy-policy')
            ->call('create')
            ->assertHasNoErrors();

        $page = Page::where('slug', 'privacy-policy')->firstOrFail();

        $this->assertSame('standard', $page->template);
        $this->assertFalse($page->is_published);
        $this->assertDatabaseHas('page_sections', ['page_id' => $page->id, 'key' => 'content']);
    }

    public function test_general_settings_are_persisted(): void
    {
        $component = Livewire::test(General::class);
        $form = $component->get('form');
        $form['general_site_name'] = 'Updated Academic Website';

        $component->set('form', $form)->call('save')->assertHasNoErrors();

        $this->assertDatabaseHas('settings', [
            'key' => 'general.site_name',
            'value' => 'Updated Academic Website',
        ]);
    }

    public function test_appearance_settings_reach_the_public_site(): void
    {
        $component = Livewire::test(Appearance::class);
        $form = $component->get('form');
        $form['appearance_accent_light'] = '#ff0000';

        $component->set('form', $form)->call('save')->assertHasNoErrors();

        $this->get('/')->assertOk()->assertSee('--accent: #ff0000', false);
    }

    public function test_page_copy_can_be_edited_and_appears_on_the_public_site(): void
    {
        $page = Page::where('template', 'home')->firstOrFail();

        Livewire::test(PageEditor::class, ['page' => $page])
            ->set('form.heading', 'A completely new heading')
            ->call('save')
            ->assertHasNoErrors();

        $this->get('/')->assertOk()->assertSee('A completely new heading');
    }

    public function test_media_can_be_uploaded_and_deleted_when_unused(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->create('research-photo.jpg', 120, 'image/jpeg');

        Livewire::test(MediaLibrary::class)
            ->set('upload', $file)
            ->assertHasNoErrors();

        $media = Media::where('filename', 'research-photo.jpg')->firstOrFail();

        $this->assertSame('public', $media->disk);
        Storage::disk('public')->assertExists($media->path);

        Livewire::test(MediaLibrary::class)->call('delete', $media->id);

        $this->assertDatabaseMissing('media', ['id' => $media->id]);
        Storage::disk('public')->assertMissing($media->path);
    }

    public function test_reference_media_cannot_be_deleted(): void
    {
        $media = Media::where('disk', 'assets')->firstOrFail();
        $before = $media->id;

        Livewire::test(MediaLibrary::class)->call('delete', $before);

        $this->assertDatabaseHas('media', ['id' => $before]);
    }
}
