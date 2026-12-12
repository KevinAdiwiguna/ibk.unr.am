@php
    $section = fn (string $key) => $page->sections->firstWhere('key', $key);
    $projectsSection = $section('projects');
    $focus = $section('focus');
    $notes = $section('notes');
    $ctaSection = $section('cta');
@endphp

<x-layouts::site :page="$page">
    <x-site.page-intro :page="$page" label="Community Engagement">
        <x-slot:actions>
            <a class="btn btn--solid" href="#community-projects" data-magnetic>View projects</a>
            <a class="btn btn--light" href="{{ route('contact') }}">Collaborate</a>
        </x-slot:actions>

        <x-slot:aside>
            <img src="{{ $projects->first()?->thumbnail?->url ?? asset('assets/images/activities/community-digitalization.svg') }}" alt="Illustration of community business digitalisation" width="800" height="600" data-parallax="5" decoding="async">
        </x-slot:aside>
    </x-site.page-intro>

    <section class="section" id="community-projects">
        <div class="frame">
            <x-site.section-head
                number="01"
                :eyebrow="$projectsSection?->eyebrow"
                :title="$projectsSection?->heading"
                :description="$projectsSection?->body"
            />

            <div class="project-list" data-reveal-group>
                @foreach ($projects as $project)
                    <article class="project">
                        <div class="project-media">
                            @if ($project->thumbnail)
                                <img src="{{ $project->thumbnail->url }}" alt="{{ $project->title }}" width="{{ $project->thumbnail->width ?? 800 }}" height="{{ $project->thumbnail->height ?? 600 }}" data-parallax="6" decoding="async">
                            @endif
                        </div>
                        <div class="project-info">
                            <div class="project-index">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }} · {{ $project->year_label }}</div>
                            <h3 class="project-title">{{ $project->title }}</h3>
                            <p class="project-summary">{{ $project->summary }}</p>
                            <div class="project-meta">
                                @foreach ($project->focus_tags ?? [] as $tag)
                                    <span class="tag">{{ $tag }}</span>
                                @endforeach
                            </div>
                            <p class="pub-meta" style="margin-top:1rem">{{ $project->location }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section--paper">
        <div class="frame">
            <x-site.section-head
                number="02"
                :eyebrow="$focus?->eyebrow"
                :title="$focus?->heading"
                :description="$focus?->body"
            />

            <div class="focus-grid" data-reveal-group>
                @foreach ($focusSections as $item)
                    <article class="focus-card">
                        <h3>{{ $item->heading }}</h3>
                        <p>{{ $item->body }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section">
        <div class="frame split">
            <div>
                <p class="eyebrow">{{ $notes?->eyebrow }}</p>
                <h2 class="section-title" style="margin-top:.7rem">{!! \App\Support\Text::heading($notes?->heading) !!}</h2>
            </div>
            <div>
                @foreach ($projects as $project)
                    <div style="padding:1.2rem 0;border-bottom:1px solid var(--line)">
                        <div class="section-index">{{ $project->year_label }}</div>
                        <h3 style="font-family:var(--font-display);font-size:1.6rem;line-height:1;margin-top:.5rem">{{ $project->title }}</h3>
                        <p class="pub-meta">{{ $project->description }}</p>
                        <p class="pub-meta" style="margin-top:.6rem">{{ $project->location }} · {{ $project->funding }}</p>
                    </div>
                @endforeach
                @if ($notes?->body)
                    <p class="pub-meta" style="margin-top:1rem">{{ $notes->body }}</p>
                @endif
            </div>
        </div>
    </section>

    <x-site.cta
        :title="$ctaSection?->heading"
        :description="$ctaSection?->body"
        :email="$profile->email"
        buttonLabel="Get in touch"
    />
</x-layouts::site>
