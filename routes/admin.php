<?php

use App\Livewire\Admin\Content\Awards;
use App\Livewire\Admin\Content\CommunityProjects;
use App\Livewire\Admin\Content\Courses;
use App\Livewire\Admin\Content\Educations;
use App\Livewire\Admin\Content\Experiences;
use App\Livewire\Admin\Content\GalleryItems;
use App\Livewire\Admin\Content\IntellectualPropertyRecords;
use App\Livewire\Admin\Content\InternationalActivities;
use App\Livewire\Admin\Content\Memberships;
use App\Livewire\Admin\Content\Projects;
use App\Livewire\Admin\Content\Publications;
use App\Livewire\Admin\Content\ResearchAreas;
use App\Livewire\Admin\Content\SupervisionThemes;
use App\Livewire\Admin\Content\TeachingGroups;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\MediaLibrary;
use App\Livewire\Admin\PageEditor;
use App\Livewire\Admin\Pages;
use App\Livewire\Admin\Settings\Appearance;
use App\Livewire\Admin\Settings\General;
use App\Livewire\Admin\Settings\ProfileSettings;
use App\Livewire\Admin\Settings\SocialLinks;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::livewire('/', Dashboard::class)->name('dashboard');

    Route::livewire('/settings/general', General::class)->name('settings.general');
    Route::livewire('/settings/profile', ProfileSettings::class)->name('settings.profile');
    Route::livewire('/settings/social', SocialLinks::class)->name('settings.social');
    Route::livewire('/settings/appearance', Appearance::class)->name('settings.appearance');

    Route::livewire('/pages', Pages::class)->name('pages.index');
    Route::livewire('/pages/{page}/edit', PageEditor::class)->name('pages.edit');

    Route::livewire('/projects', Projects::class)->name('projects.index');
    Route::livewire('/research-areas', ResearchAreas::class)->name('research-areas.index');
    Route::livewire('/publications', Publications::class)->name('publications.index');
    Route::livewire('/intellectual-property', IntellectualPropertyRecords::class)->name('intellectual-property.index');
    Route::livewire('/education', Educations::class)->name('education.index');
    Route::livewire('/experience', Experiences::class)->name('experience.index');
    Route::livewire('/memberships', Memberships::class)->name('memberships.index');
    Route::livewire('/awards', Awards::class)->name('awards.index');
    Route::livewire('/teaching-groups', TeachingGroups::class)->name('teaching-groups.index');
    Route::livewire('/courses', Courses::class)->name('courses.index');
    Route::livewire('/supervision', SupervisionThemes::class)->name('supervision.index');
    Route::livewire('/community', CommunityProjects::class)->name('community.index');
    Route::livewire('/international', InternationalActivities::class)->name('international.index');
    Route::livewire('/gallery', GalleryItems::class)->name('gallery.index');

    Route::livewire('/media', MediaLibrary::class)->name('media');
});
