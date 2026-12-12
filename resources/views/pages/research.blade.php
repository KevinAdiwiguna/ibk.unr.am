@php
    $section = fn (string $key) => $page->sections->firstWhere('key', $key);
    $approach = $section('approach');
    $areasSection = $section('areas');
    $projectsSection = $section('projects');
    $ipSection = $section('ip');
    $ctaSection = $section('cta');
    $approachItems = collect([$section('approach_1'), $section('approach_2'), $section('approach_3')])->filter();
@endphp

<x-layouts::site :page="$page">
    <x-site.page-intro :page="$page" label="Research">
        <x-slot:actions>
            <a class="btn btn--solid" href="#research-projects" data-magnetic>Explore projects</a>
            <a class="btn btn--light" href="#intellectual-property">Intellectual property</a>
        </x-slot:actions>

        <x-slot:aside>
            <img src="{{ $featuredAreas->first()?->icon?->url ?? asset('assets/images/research/ai-vision.svg') }}" alt="Illustration of artificial intelligence and computer vision" width="800" height="600" data-parallax="5" decoding="async">
        </x-slot:aside>
    </x-site.page-intro>

    <section class="section section--tight">
        <div class="frame">
            <div class="stat-band">
                <div class="stat">
                    <div class="stat-value" data-count="{{ $projects->count() }}">{{ $projects->count() }}</div>
                    <div class="stat-label">Projects &amp; records</div>
                </div>
                <div class="stat">
                    <div class="stat-value" data-count="{{ $intellectualProperties->count() }}">{{ $intellectualProperties->count() }}</div>
                    <div class="stat-label">Intellectual property</div>
                </div>
                <div class="stat">
                    <div class="stat-value" data-count="{{ $allAreas->count() }}">{{ $allAreas->count() }}</div>
                    <div class="stat-label">Research areas</div>
                </div>
                <div class="stat">
                    <div class="stat-value" data-count="{{ $allAreas->where('is_featured', true)->count() }}">{{ $allAreas->where('is_featured', true)->count() }}</div>
                    <div class="stat-label">Core expertise</div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="frame">
            <div class="section-head">
                <div class="section-index">01</div>
                <div>
                    <p class="eyebrow" style="margin-bottom:.9rem">{{ $approach?->eyebrow }}</p>
                    <h2 class="section-title">{!! \App\Support\Text::heading($approach?->heading) !!}</h2>
                </div>
                <div>
                    <div class="prose-block">
                        @foreach (\App\Support\Text::paragraphs($approach?->body) as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="focus-grid focus-grid--three" data-reveal-group>
                @foreach ($approachItems as $item)
                    <article class="focus-card">
                        <div class="section-index">0{{ $loop->iteration }}</div>
                        <h3 style="margin-top:1rem">{{ $item->heading }}</h3>
                        <p>{{ $item->body }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section--paper" id="research-areas">
        <div class="frame">
            <x-site.section-head
                number="02"
                :eyebrow="$areasSection?->eyebrow"
                :title="$areasSection?->heading"
                :description="$areasSection?->body"
            />

            <div class="area-grid" data-reveal-group>
                @foreach ($featuredAreas as $area)
                    <article class="area-card" id="{{ $area->slug }}">
                        @if ($area->icon)
                            <img src="{{ $area->icon->url }}" alt="{{ $area->name }}" width="{{ $area->icon->width ?? 800 }}" height="{{ $area->icon->height ?? 600 }}" decoding="async">
                        @endif
                        <h3>{{ $area->name }}</h3>
                        <p>{{ $area->description }}</p>
                        <span class="tag">{{ $area->short_label }}</span>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section" id="research-projects">
        <div class="frame">
            <x-site.section-head
                number="03"
                :eyebrow="$projectsSection?->eyebrow"
                :title="$projectsSection?->heading"
                :description="$projectsSection?->body"
            />

            <div class="pub-list" data-reveal-group>
                @foreach ($projects as $project)
                    <article class="pub-row" id="{{ $project->slug }}">
                        <div class="pub-year">{{ $project->year_label ?: '—' }}</div>
                        <div>
                            <h3 class="pub-title">{{ $project->title }}</h3>
                            <p class="pub-meta">{{ $project->summary }}</p>
                            @if ($project->funding)
                                <p class="pub-meta">Funded by {{ $project->funding }}</p>
                            @endif
                        </div>
                        <div class="pub-tags">
                            @if ($project->category)
                                <span class="tag tag--accent">{{ $project->category }}</span>
                            @endif
                            @foreach ($project->researchAreas->take(2) as $area)
                                <span class="tag">{{ $area->short_label ?? $area->name }}</span>
                            @endforeach
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section--night" id="intellectual-property">
        <div class="frame">
            <x-site.section-head
                number="04"
                :eyebrow="$ipSection?->eyebrow"
                :title="$ipSection?->heading"
                :description="$ipSection?->body"
            />

            <div class="pub-list" style="border-color:rgba(244,239,229,.16)" data-reveal-group>
                @foreach ($intellectualProperties as $record)
                    <article class="pub-row" style="border-color:rgba(244,239,229,.16)">
                        <div class="pub-year">{{ $record->year }}</div>
                        <div>
                            <h3 class="pub-title" style="color:var(--paper)">{{ $record->title }}</h3>
                            <p class="pub-meta">Intellectual property record</p>
                        </div>
                        <div class="pub-tags">
                            <span class="tag" style="border-color:rgba(244,239,229,.22);color:var(--paper-soft)">{{ ucfirst($record->status) }}</span>
                            @if ($record->reference)
                                <span class="tag" style="border-color:rgba(244,239,229,.22);color:var(--paper-soft)">{{ $record->reference }}</span>
                            @endif
                        </div>
                    </article>
                @endforeach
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
