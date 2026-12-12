<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    @include('partials.head')
</head>
<body class="min-h-screen bg-zinc-50 text-zinc-900 dark:bg-zinc-900 dark:text-zinc-100">
    <a class="skip-link" href="#admin-content">Skip to content</a>

    <flux:sidebar sticky collapsible="mobile" class="border-e border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900">
        <flux:sidebar.header>
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5" wire:navigate>
                <img src="{{ asset('assets/images/logos/logo-unram-mark.png') }}" alt="" width="32" height="32" class="size-8 object-contain">
                <span class="flex flex-col leading-tight">
                    <span class="text-sm font-semibold tracking-tight">IBK Admin</span>
                    <span class="text-[10px] font-medium uppercase tracking-[0.12em] text-zinc-500">Content studio</span>
                </span>
            </a>
            <flux:sidebar.collapse class="lg:hidden" />
        </flux:sidebar.header>

        <flux:sidebar.nav>
            <flux:sidebar.group heading="Overview" class="grid">
                <flux:sidebar.item icon="home" :href="route('admin.dashboard')" :current="request()->routeIs('admin.dashboard')" wire:navigate>
                    Dashboard
                </flux:sidebar.item>
            </flux:sidebar.group>

            <flux:sidebar.group heading="Website" class="grid">
                <flux:sidebar.item icon="cog-6-tooth" :href="route('admin.settings.general')" :current="request()->routeIs('admin.settings.general')" wire:navigate>General</flux:sidebar.item>
                <flux:sidebar.item icon="user" :href="route('admin.settings.profile')" :current="request()->routeIs('admin.settings.profile')" wire:navigate>Profile</flux:sidebar.item>
                <flux:sidebar.item icon="link" :href="route('admin.settings.social')" :current="request()->routeIs('admin.settings.social')" wire:navigate>Social links</flux:sidebar.item>
                <flux:sidebar.item icon="swatch" :href="route('admin.settings.appearance')" :current="request()->routeIs('admin.settings.appearance')" wire:navigate>Appearance</flux:sidebar.item>
            </flux:sidebar.group>

            <flux:sidebar.group heading="Content" class="grid">
                <flux:sidebar.item icon="document-text" :href="route('admin.pages.index')" :current="request()->routeIs('admin.pages.*')" wire:navigate>Pages</flux:sidebar.item>
                <flux:sidebar.item icon="rectangle-stack" :href="route('admin.projects.index')" :current="request()->routeIs('admin.projects.*')" wire:navigate>Projects</flux:sidebar.item>
                <flux:sidebar.item icon="book-open" :href="route('admin.publications.index')" :current="request()->routeIs('admin.publications.*')" wire:navigate>Publications</flux:sidebar.item>
                <flux:sidebar.item icon="squares-2x2" :href="route('admin.research-areas.index')" :current="request()->routeIs('admin.research-areas.*')" wire:navigate>Research areas</flux:sidebar.item>
                <flux:sidebar.item icon="shield-check" :href="route('admin.intellectual-property.index')" :current="request()->routeIs('admin.intellectual-property.*')" wire:navigate>Intellectual property</flux:sidebar.item>
                <flux:sidebar.item icon="photo" :href="route('admin.gallery.index')" :current="request()->routeIs('admin.gallery.*')" wire:navigate>Gallery</flux:sidebar.item>
                <flux:sidebar.item icon="folder" :href="route('admin.media')" :current="request()->routeIs('admin.media')" wire:navigate>Media library</flux:sidebar.item>
            </flux:sidebar.group>

            <flux:sidebar.group heading="Academic" icon="academic-cap" expandable :expanded="false" class="grid">
                <flux:sidebar.item icon="academic-cap" :href="route('admin.education.index')" :current="request()->routeIs('admin.education.*')" wire:navigate>Education</flux:sidebar.item>
                <flux:sidebar.item icon="briefcase" :href="route('admin.experience.index')" :current="request()->routeIs('admin.experience.*')" wire:navigate>Experience</flux:sidebar.item>
                <flux:sidebar.item icon="users" :href="route('admin.memberships.index')" :current="request()->routeIs('admin.memberships.*')" wire:navigate>Memberships</flux:sidebar.item>
                <flux:sidebar.item icon="star" :href="route('admin.awards.index')" :current="request()->routeIs('admin.awards.*')" wire:navigate>Awards</flux:sidebar.item>
            </flux:sidebar.group>

            <flux:sidebar.group heading="Teaching" icon="book-open" expandable :expanded="false" class="grid">
                <flux:sidebar.item icon="folder" :href="route('admin.teaching-groups.index')" :current="request()->routeIs('admin.teaching-groups.*')" wire:navigate>Teaching groups</flux:sidebar.item>
                <flux:sidebar.item icon="document" :href="route('admin.courses.index')" :current="request()->routeIs('admin.courses.*')" wire:navigate>Courses</flux:sidebar.item>
                <flux:sidebar.item icon="light-bulb" :href="route('admin.supervision.index')" :current="request()->routeIs('admin.supervision.*')" wire:navigate>Supervision</flux:sidebar.item>
            </flux:sidebar.group>

            <flux:sidebar.group heading="Activities" icon="globe-alt" expandable :expanded="false" class="grid">
                <flux:sidebar.item icon="globe-alt" :href="route('admin.community.index')" :current="request()->routeIs('admin.community.*')" wire:navigate>Community projects</flux:sidebar.item>
                <flux:sidebar.item icon="globe-asia-australia" :href="route('admin.international.index')" :current="request()->routeIs('admin.international.*')" wire:navigate>International</flux:sidebar.item>
            </flux:sidebar.group>
        </flux:sidebar.nav>

        <flux:spacer />

        <flux:sidebar.nav>
            <flux:sidebar.item icon="arrow-top-right-on-square" :href="route('home')" target="_blank">View website</flux:sidebar.item>
            <flux:sidebar.item icon="cog" :href="route('profile.edit')" wire:navigate>Account settings</flux:sidebar.item>
        </flux:sidebar.nav>

        <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
    </flux:sidebar>

    <flux:header class="lg:hidden">
        <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" aria-label="Toggle sidebar" />
        <flux:spacer />
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <flux:button type="submit" variant="subtle" size="sm" icon="arrow-right-start-on-rectangle">Log out</flux:button>
        </form>
    </flux:header>

    <flux:main id="admin-content" class="!bg-zinc-50 dark:!bg-zinc-900">
        {{ $slot }}
    </flux:main>

    @persist('toast')
        <flux:toast.group>
            <flux:toast />
        </flux:toast.group>
    @endpersist

    @fluxScripts
</body>
</html>
