@php
    $section = fn (string $key) => $page->sections->firstWhere('key', $key);
    $timeline = $section('timeline');
    $gallerySection = $section('gallery');
    $collaboration = $section('collaboration');
    $ctaSection = $section('cta');
    $collaborationParts = \App\Support\Text::paragraphs($collaboration?->body);
    $collaborationIntro = $collaborationParts[0] ?? null;
    $collaborationItems = \App\Support\Text::lines($collaborationParts[1] ?? null);
    $collaborationNote = $collaborationParts[2] ?? null;
@endphp

<x-layouts::site :page="$page">
    <x-site.page-intro :page="$page" label="International Activities">
        <x-slot:actions>
            <a class="btn btn--solid" href="#international-timeline" data-magnetic>Explore the timeline</a>
            <a class="btn btn--light" href="{{ route('contact') }}">Discuss collaboration</a>
        </x-slot:actions>

        <x-slot:aside>
            <img src="{{ $galleryItems->first()?->media?->url ?? asset('assets/images/activities/international.svg') }}" alt="Illustration of international academic collaboration" width="800" height="600" data-parallax="5" decoding="async">
        </x-slot:aside>
    </x-site.page-intro>

    <section class="section section--tight">
        <div class="frame">
            <div class="research-tags">
                <span class="tag tag--accent">Seoul</span>
                <span class="tag">Mataram</span>
                <span class="tag">Research · teaching · collaboration</span>
            </div>
        </div>
    </section>

    <section class="section" id="international-timeline">
        <div class="frame">
            <x-site.section-head
                number="01"
                :eyebrow="$timeline?->eyebrow"
                :title="$timeline?->heading"
                :description="$timeline?->body"
            />

            <div class="timeline" data-reveal-group>
                @foreach ($activities as $activity)
                    <article class="timeline-row">
                        <div class="timeline-year">{{ $activity->year_label }}</div>
                        <div class="timeline-body">
                            <span class="timeline-type">{{ $activity->type }} · {{ $activity->location }}</span>
                            <h3>{{ $activity->title }}</h3>
                            @if ($activity->description)
                                <p>{{ $activity->description }}</p>
                            @endif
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
                :eyebrow="$gallerySection?->eyebrow"
                :title="$gallerySection?->heading"
                :description="$gallerySection?->body"
            />

            <div class="gallery-grid">
                @foreach ($galleryItems as $item)
                    <figure class="gallery-item">
                        @if ($item->media)
                            <img src="{{ $item->media->url }}" alt="{{ $item->caption ?? $item->title }}" width="{{ $item->media->width ?? 800 }}" height="{{ $item->media->height ?? 600 }}" decoding="async">
                        @endif
                        <figcaption class="gallery-caption">
                            <span class="gallery-category">{{ $item->category }}</span>
                            <p>{{ $item->title }}</p>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section">
        <div class="frame split">
            <div>
                <p class="eyebrow">{{ $collaboration?->eyebrow ?: 'Future collaborations' }}</p>
                <h2 class="section-title" style="margin-top:.7rem">{!! \App\Support\Text::heading($collaboration?->heading) !!}</h2>
            </div>
            <div>
                @if ($collaborationIntro)
                    <p class="section-copy">{{ $collaborationIntro }}</p>
                @endif
                <ul style="display:grid;gap:.55rem;margin:1.2rem 0 0;padding:0;list-style:none">
                    @foreach ($collaborationItems as $line)
                        <li style="display:flex;gap:.6rem;color:var(--fg-soft);font-size:.84rem;line-height:1.6">
                            <x-site.icon name="check" :size="15" style="color:var(--accent);flex:none;margin-top:.2rem" />
                            <span>{{ $line }}</span>
                        </li>
                    @endforeach
                </ul>
                @if ($collaborationNote)
                    <p class="pub-meta" style="margin-top:1.2rem">{{ $collaborationNote }}</p>
                @endif
            </div>
        </div>
    </section>

    <x-site.cta
        :title="$ctaSection?->heading"
        :description="$ctaSection?->body"
        :email="$profile->email"
        buttonLabel="Contact me"
    />
</x-layouts::site>
