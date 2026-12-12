@php
    $section = fn (string $key) => $page->sections->firstWhere('key', $key);
    $research = $section('research');
    $indicators = $section('indicators');
    $selectedWork = $section('selected_work');
    $aboutSection = $section('about');
    $publicationsSection = $section('publications');
    $teachingSection = $section('teaching');
    $activitiesSection = $section('activities');
    $ctaSection = $section('cta');

    $heroMainUrl = $heroMain?->url ?? asset('assets/images/profile/Ida-Bagus-Widiartha.webp');
    $heroSecondaryUrl = $heroSecondary?->url ?? asset('assets/images/profile/Ida-Bagus-Widiartha-warm.webp');
    $communityLead = $communityProjects->first();
    $internationalLead = $internationalActivities->first();
@endphp

<x-layouts::site :page="$page">
    <section class="hero">
        <div class="frame">
            <div class="hero-grid">
                <div>
                    <p class="hero-kicker" data-hero-kicker>{{ $page->eyebrow }}</p>

                    <h1 class="hero-title">
                        @foreach (\App\Support\Text::headingLines($page->heading) as $line)
                            <span class="line" data-hero-line><span>{!! $line !!}</span></span>
                        @endforeach
                    </h1>

                    <p class="hero-lede" data-hero-lede>{{ $page->intro }}</p>

                    <div class="hero-actions">
                        <a class="btn btn--solid" href="{{ route('about') }}" data-hero-action data-magnetic>
                            Explore profile
                            <x-site.icon name="arrow-up-right" :size="15" />
                        </a>
                        <a class="btn btn--light" href="{{ route('research') }}" data-hero-action>View research</a>
                    </div>

                    <div class="hero-meta" data-hero-meta>
                        @if ($heroMetaLocation)
                            <span><x-site.icon name="map-pin" :size="13" />{{ $heroMetaLocation }}</span>
                        @endif
                        @if ($heroMetaDegree)
                            <span><x-site.icon name="graduation" :size="13" />{{ $heroMetaDegree }}</span>
                        @endif
                    </div>
                </div>

                <div class="hero-visual" data-hero-visual>
                    <figure class="hero-image--main" data-hero-floating>
                        <img src="{{ $heroMainUrl }}" alt="Portrait of {{ $profile->full_name }}" width="600" height="800" fetchpriority="high" decoding="async">
                    </figure>
                    <figure class="hero-image--small" data-hero-floating>
                        <img src="{{ $heroSecondaryUrl }}" alt="Warm-toned portrait of {{ $profile->full_name }}" width="600" height="800" decoding="async">
                    </figure>
                    @if ($heroNoteTitle)
                        <div class="hero-note" data-hero-note>
                            {{ $heroNoteTitle }}
                            <small>{{ $heroNoteSubtitle }}</small>
                        </div>
                    @endif
                </div>
            </div>

            <div class="hero-scroll">
                <span>Scroll to explore</span>
                <span>Mataram · 2026 <x-site.icon name="arrow-down" :size="13" /></span>
            </div>
        </div>
    </section>

    <div class="profile-rail">
        <div class="frame">
            <span class="mono" style="color:var(--accent-2);flex:none">Profiles</span>
            @foreach ($socialLinks as $social)
                <a class="profile-pill" href="{{ $social->url }}" target="_blank" rel="me noopener noreferrer">
                    @if ($social->icon)
                        <img src="{{ $social->icon->url }}" alt="" width="18" height="18" decoding="async">
                    @else
                        <x-site.icon name="spark" :size="18" />
                    @endif
                    <span>{{ $social->label }}</span>
                    <small>{{ $social->handle }}</small>
                </a>
            @endforeach
        </div>
    </div>

    <section class="section" id="research-interests">
        <div class="frame">
            <x-site.section-head
                number="01"
                eyebrow="Research"
                :title="$research?->heading"
                :description="$research?->body"
                :actionHref="route('research')"
                actionLabel="All research"
            />

            <div class="research-list" data-preview-root>
                @foreach ($areas as $area)
                    <a
                        class="research-item"
                        href="{{ route('research') }}#{{ $area->slug }}"
                        data-preview
                        data-image="{{ $area->icon?->url ?? asset('assets/images/research/ai-vision.svg') }}"
                    >
                        <span class="research-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3 class="research-name">{{ $area->name }}</h3>
                        <p class="research-copy">{{ $area->description }}</p>
                        <span class="research-arrow"><x-site.icon name="arrow-up-right" :size="18" /></span>
                    </a>
                @endforeach
            </div>

            <div class="research-preview" data-preview-box aria-hidden="true">
                <img src="" alt="" data-preview-image>
            </div>
        </div>
    </section>

    <section class="section section--night section--tight">
        <div class="frame">
            <x-site.section-head
                number="02"
                :eyebrow="$indicators?->eyebrow"
                :title="$indicators?->heading"
                :description="$indicators?->body"
            />

            <div class="stat-band">
                <div class="stat">
                    <div class="stat-value" data-count="{{ $stats['gs'] }}">{{ $stats['gs'] }}</div>
                    <div class="stat-label">Google Scholar H-index</div>
                    <div class="stat-note">December 2025 CV</div>
                </div>
                <div class="stat">
                    <div class="stat-value" data-count="{{ $stats['scopus'] }}">{{ $stats['scopus'] }}</div>
                    <div class="stat-label">Scopus H-index</div>
                    <div class="stat-note">December 2025 CV</div>
                </div>
                <div class="stat">
                    <div class="stat-value" data-count="{{ $stats['ip'] }}">{{ $stats['ip'] }}</div>
                    <div class="stat-label">Intellectual property</div>
                    <div class="stat-note">Recorded in the CV</div>
                </div>
                <div class="stat">
                    <div class="stat-value" data-count="{{ $stats['granted'] }}">{{ $stats['granted'] }}</div>
                    <div class="stat-label">Granted records</div>
                    <div class="stat-note">Recorded in the CV</div>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="selected-work">
        <div class="frame">
            <x-site.section-head
                number="03"
                :eyebrow="$selectedWork?->eyebrow"
                :title="$selectedWork?->heading"
                :description="$selectedWork?->body"
                :actionHref="route('research')"
                actionLabel="Project archive"
            />

            <div class="project-list" data-reveal-group>
                @foreach ($projects as $project)
                    <article class="project">
                        <div class="project-media">
                            @if ($project->thumbnail)
                                <img src="{{ $project->thumbnail->url }}" alt="{{ $project->title }}" width="{{ $project->thumbnail->width ?? 800 }}" height="{{ $project->thumbnail->height ?? 600 }}" data-parallax="7" decoding="async">
                            @endif
                        </div>
                        <div class="project-info">
                            <div class="project-index">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }} / {{ $project->year_label ?: 'Research' }}</div>
                            <h3 class="project-title">{{ $project->title }}</h3>
                            <p class="project-summary">{{ $project->summary }}</p>
                            <div class="project-meta">
                                @if ($project->category)
                                    <span class="tag tag--accent">{{ $project->category }}</span>
                                @endif
                                @foreach ($project->researchAreas->take(3) as $area)
                                    <span class="tag">{{ $area->short_label ?? $area->name }}</span>
                                @endforeach
                            </div>
                            <a class="link-arrow" href="{{ route('research') }}#{{ $project->slug }}">
                                Project details
                                <x-site.icon name="arrow-up-right" :size="13" />
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section--paper" id="about-preview">
        <div class="frame split">
            <div class="portrait-frame" data-reveal>
                <img src="{{ $profile->photo?->url ?? asset('assets/images/profile/Ida-Bagus-Widiartha.webp') }}" alt="Portrait of {{ $profile->full_name }}" width="{{ $profile->photo?->width ?? 512 }}" height="{{ $profile->photo?->height ?? 512 }}" data-parallax="5" decoding="async">
            </div>

            <div>
                <p class="eyebrow" data-reveal>{{ $aboutSection?->eyebrow }}</p>
                <h2 class="section-title" data-reveal>{!! \App\Support\Text::heading($aboutSection?->heading) !!}</h2>
                <div class="prose-block" style="margin-top:1.6rem" data-reveal>
                    @foreach (\App\Support\Text::paragraphs($aboutSection?->body) as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
                @if ($profile->research_principle)
                    <blockquote class="quote" data-reveal>{{ $profile->research_principle }}</blockquote>
                @endif
                <div class="hero-actions" data-reveal>
                    <a class="btn btn--ghost" href="{{ route('about') }}">More about me</a>
                    <a class="link-arrow" href="{{ route('about') }}#academic-background">Academic background <x-site.icon name="arrow-up-right" :size="13" /></a>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="frame">
            <x-site.section-head
                number="04"
                :eyebrow="$publicationsSection?->eyebrow"
                :title="$publicationsSection?->heading"
                :description="$publicationsSection?->body"
                :actionHref="route('publications')"
                actionLabel="All publications"
            />

            <div class="pub-list" data-reveal-group>
                @foreach ($publications as $publication)
                    <article class="pub-row">
                        <div class="pub-year">{{ $publication->year }}</div>
                        <div>
                            <h3 class="pub-title">{{ $publication->title }}</h3>
                            @if ($publication->venue)
                                <p class="pub-meta">{{ $publication->venue }}</p>
                            @endif
                        </div>
                        <div class="pub-tags">
                            @if ($publication->researchArea)
                                <span class="tag">{{ $publication->researchArea->short_label ?? $publication->researchArea->name }}</span>
                            @endif
                            @if ($publication->type)
                                <span class="tag">{{ $publication->type }}</span>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section--night" id="teaching-preview">
        <div class="frame">
            <x-site.section-head
                number="05"
                :eyebrow="$teachingSection?->eyebrow"
                :title="$teachingSection?->heading"
                :description="$teachingSection?->body"
                :actionHref="route('teaching')"
                actionLabel="Teaching portfolio"
            />

            <div class="focus-grid" data-reveal-group>
                @foreach ($teachingGroups as $group)
                    <a class="focus-card" href="{{ route('teaching') }}#{{ $group->slug }}" style="background:var(--night-2);border-color:rgba(244,239,229,.16)">
                        <h3 style="color:var(--paper)">{{ $group->name }}</h3>
                        <p style="color:var(--paper-soft)">{{ $group->description }}</p>
                        <span class="link-arrow" style="margin-top:1rem">{{ $group->courses->count() }} courses <x-site.icon name="arrow-up-right" :size="13" /></span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section">
        <div class="frame">
            <x-site.section-head
                number="06"
                :eyebrow="$activitiesSection?->eyebrow"
                :title="$activitiesSection?->heading"
                :description="$activitiesSection?->body"
            />

            <div class="activity-grid" data-reveal-group>
                @if ($communityLead)
                    <a class="activity-panel" href="{{ route('community') }}">
                        @if ($communityLead->thumbnail)
                            <img src="{{ $communityLead->thumbnail->url }}" alt="" width="{{ $communityLead->thumbnail->width ?? 800 }}" height="{{ $communityLead->thumbnail->height ?? 600 }}" decoding="async">
                        @endif
                        <div>
                            <span class="mono" style="color:var(--accent-2)">Community · {{ $communityLead->year_label }}</span>
                            <h3 style="margin-top:.7rem">{{ $communityLead->title }}</h3>
                            <p>{{ $communityLead->summary }}</p>
                        </div>
                        <span class="mono" style="color:var(--paper)">Explore community <x-site.icon name="arrow-up-right" :size="13" /></span>
                    </a>
                @endif

                @if ($internationalLead)
                    <a class="activity-panel" href="{{ route('international') }}">
                        <img src="{{ asset('assets/images/activities/international.svg') }}" alt="" width="800" height="600" decoding="async">
                        <div>
                            <span class="mono" style="color:var(--accent-2)">International · {{ $internationalLead->year_label }}</span>
                            <h3 style="margin-top:.7rem">{{ $internationalLead->title }}</h3>
                            <p>{{ $internationalLead->description }}</p>
                        </div>
                        <span class="mono" style="color:var(--paper)">International activities <x-site.icon name="arrow-up-right" :size="13" /></span>
                    </a>
                @endif
            </div>
        </div>
    </section>

    <x-site.cta
        :title="$ctaSection?->heading"
        :description="$ctaSection?->body"
        :email="$profile->email"
        buttonLabel="Start a conversation"
    />
</x-layouts::site>
