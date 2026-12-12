@php
    $section = fn (string $key) => $page->sections->firstWhere('key', $key);
    $archive = $section('archive');
    $ctaSection = $section('cta');
    $scholar = $socialLinks->firstWhere('label', 'Google Scholar');
@endphp

<x-layouts::site :page="$page">
    <x-site.page-intro :page="$page" label="Publications">
        <x-slot:actions>
            <a class="btn btn--solid" href="#publication-archive" data-magnetic>Browse publications</a>
            @if ($scholar)
                <a class="btn btn--light" href="{{ $scholar->url }}" target="_blank" rel="me noopener noreferrer">Google Scholar</a>
            @endif
        </x-slot:actions>

        <x-slot:aside>
            <div style="padding:clamp(1.4rem,3vw,2.5rem);border:1px solid rgba(244,239,229,.18);background:var(--night-2)">
                <p class="eyebrow" style="color:var(--accent-2)">Publication record</p>
                <div class="stat-value" style="color:var(--paper);margin-top:1rem">{{ $publications->count() }}</div>
                <p style="color:var(--paper-soft);font-size:.8rem;line-height:1.6;margin-top:.8rem">verified records across AI, computer vision, smart systems, education, tourism, and information systems.</p>
            </div>
        </x-slot:aside>
    </x-site.page-intro>

    <section class="section" id="publication-archive">
        <div class="frame">
            <x-site.section-head
                number="01"
                :eyebrow="$archive?->eyebrow"
                :title="$archive?->heading"
                :description="$archive?->body"
            />

            <div class="gallery-toolbar" style="margin-bottom:1.8rem">
                @foreach ($areas as $area)
                    <span class="tag">{{ $area->short_label ?? $area->name }}</span>
                @endforeach
            </div>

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
                                <span class="tag tag--accent">{{ $publication->researchArea->short_label ?? $publication->researchArea->name }}</span>
                            @endif
                            @if ($publication->type)
                                <span class="tag">{{ $publication->type }}</span>
                            @endif
                            @if ($publication->url)
                                <a class="link-arrow" href="{{ $publication->url }}" target="_blank" rel="noopener noreferrer" aria-label="View publication">View <x-site.icon name="arrow-up-right" :size="12" /></a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section--night section--tight">
        <div class="frame split">
            <div>
                <p class="eyebrow" style="color:var(--accent-2)">{{ $ctaSection?->eyebrow }}</p>
                <h2 class="section-title" style="color:var(--paper)">{!! \App\Support\Text::heading($ctaSection?->heading) !!}</h2>
            </div>
            <div>
                <p class="section-copy" style="color:var(--paper-soft)">{{ $ctaSection?->body }}</p>
                <div class="focus-grid focus-grid--two" style="margin-top:1.5rem;border-color:rgba(244,239,229,.16)">
                    @foreach ($socialLinks as $social)
                        <a class="focus-card" href="{{ $social->url }}" target="_blank" rel="me noopener noreferrer" style="background:var(--night-2);border-color:rgba(244,239,229,.16)">
                            <h3 style="color:var(--paper)">{{ $social->label }}</h3>
                            <p style="color:var(--paper-soft)">{{ $social->handle }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <x-site.cta
        title="Build the next project with **us.**"
        description="I welcome collaboration on applied artificial intelligence, smart systems, computer vision, decision support, and technology management."
        :email="$profile->email"
        buttonLabel="Start a conversation"
    />
</x-layouts::site>
