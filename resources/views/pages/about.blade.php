@php
    $section = fn (string $key) => $page->sections->firstWhere('key', $key);
    $biography = $section('biography');
    $principle = $section('principle');
    $educationSection = $section('education');
    $experienceSection = $section('experience');
    $recognitionSection = $section('recognition');
    $ctaSection = $section('cta');
@endphp

<x-layouts::site :page="$page">
    <x-site.page-intro :page="$page" label="About">
        <x-slot:actions>
            <a class="btn btn--solid" href="mailto:{{ $profile->email }}" data-magnetic>Contact me</a>
            <a class="btn btn--light" href="{{ route('publications') }}">Publications</a>
        </x-slot:actions>

        <x-slot:aside>
            <img src="{{ $profile->photo?->url ?? asset('assets/images/profile/Ida-Bagus-Widiartha.webp') }}" alt="Portrait of {{ $profile->full_name }}" width="{{ $profile->photo?->width ?? 512 }}" height="{{ $profile->photo?->height ?? 512 }}" data-parallax="5" decoding="async">
        </x-slot:aside>
    </x-site.page-intro>

    <section class="section">
        <div class="frame">
            <div class="section-head">
                <div class="section-index">01</div>
                <div>
                    <p class="eyebrow" style="margin-bottom:.9rem">At a glance</p>
                    <h2 class="section-title">A researcher at the meeting point of systems and <em>society.</em></h2>
                </div>
                <div>
                    <p class="section-copy">{{ $profile->short_bio }}</p>
                </div>
            </div>

            <div class="split">
                <div data-reveal>
                    <dl class="glance">
                        <div class="glance-row">
                            <dt>Location</dt>
                            <dd>{{ $profile->location }}</dd>
                        </div>
                        <div class="glance-row">
                            <dt>Doctorate</dt>
                            <dd>Technology Management, Economics &amp; Policy · Smart City Digital Convergence</dd>
                        </div>
                        <div class="glance-row">
                            <dt>Affiliation</dt>
                            <dd>{{ $profile->department }}, {{ $profile->affiliation }}</dd>
                        </div>
                        <div class="glance-row">
                            <dt>Teaching since</dt>
                            <dd>{{ $profile->teaching_since }}</dd>
                        </div>
                        <div class="glance-row">
                            <dt>Email</dt>
                            <dd><a class="link-arrow" href="mailto:{{ $profile->email }}">{{ $profile->email }}</a></dd>
                        </div>
                    </dl>

                    <div class="research-tags" style="margin-top:1.5rem">
                        @foreach ($socialLinks as $social)
                            <a class="tag" href="{{ $social->url }}" target="_blank" rel="me noopener noreferrer">{{ $social->label }}</a>
                        @endforeach
                    </div>
                </div>

                <div data-reveal>
                    <p class="eyebrow">{{ $biography?->eyebrow }}</p>
                    <h2 class="section-title" style="margin-top:.6rem">{!! \App\Support\Text::heading($biography?->heading) !!}</h2>
                    <div class="prose-block" style="margin-top:1.6rem">
                        @foreach (\App\Support\Text::paragraphs($biography?->body) as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                    @if ($principle?->body)
                        <blockquote class="quote">{{ $principle->body }}</blockquote>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section class="section section--paper" id="academic-background">
        <div class="frame">
            <x-site.section-head
                number="02"
                :eyebrow="$educationSection?->eyebrow"
                :title="$educationSection?->heading"
                :description="$educationSection?->body"
            />

            <div class="timeline" data-reveal-group>
                @foreach ($educations as $education)
                    <article class="timeline-row">
                        <div class="timeline-year">{{ $education->period_label }}</div>
                        <div class="timeline-body">
                            <h3>{{ $education->degree }}</h3>
                            <p>{{ $education->institution }}</p>
                            @if ($education->field)
                                <p>{{ $education->field }}</p>
                            @endif
                            @if ($education->description)
                                <p>{{ $education->description }}</p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section">
        <div class="frame">
            <x-site.section-head
                number="03"
                :eyebrow="$experienceSection?->eyebrow"
                :title="$experienceSection?->heading"
                :description="$experienceSection?->body"
            />

            <div class="timeline" data-reveal-group>
                @foreach ($experiences as $experience)
                    <article class="timeline-row">
                        <div class="timeline-year">{{ $experience->period_label }}</div>
                        <div class="timeline-body">
                            <h3>{{ $experience->role }}</h3>
                            <p>{{ $experience->organization }}</p>
                            @if ($experience->description)
                                <p>{{ $experience->description }}</p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section--night">
        <div class="frame">
            <x-site.section-head
                number="04"
                :eyebrow="$recognitionSection?->eyebrow"
                :title="$recognitionSection?->heading"
                :description="$recognitionSection?->body"
            />

            <div class="split">
                <div data-reveal>
                    <p class="eyebrow" style="color:var(--accent-2)">Professional memberships</p>
                    <div class="timeline" style="margin-top:1.2rem">
                        @foreach ($memberships as $membership)
                            <article class="timeline-row" style="grid-template-columns:6rem 1fr;border-color:rgba(244,239,229,.16)">
                                <div class="timeline-year" style="font-size:1.1rem">{{ $membership->since }}</div>
                                <div class="timeline-body">
                                    <h3 style="color:var(--paper)">{{ $membership->name }}</h3>
                                    <p>{{ $membership->description ?? $membership->role }}</p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>

                <div data-reveal>
                    <p class="eyebrow" style="color:var(--accent-2)">Awards &amp; recognition</p>
                    <div class="timeline" style="margin-top:1.2rem">
                        @foreach ($awards as $award)
                            <article class="timeline-row" style="grid-template-columns:6rem 1fr;border-color:rgba(244,239,229,.16)">
                                <div class="timeline-year" style="font-size:1.1rem">{{ $award->year }}</div>
                                <div class="timeline-body">
                                    <h3 style="color:var(--paper)">{{ $award->title }}</h3>
                                    @if ($award->issuer)
                                        <p>{{ $award->issuer }}</p>
                                    @endif
                                    @if ($award->description)
                                        <p>{{ $award->description }}</p>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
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
