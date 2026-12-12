@php
    $section = fn (string $key) => $page->sections->firstWhere('key', $key);
    $approach = $section('approach');
    $groupsSection = $section('groups');
    $supervisionSection = $section('supervision');
    $ctaSection = $section('cta');
@endphp

<x-layouts::site :page="$page">
    <x-site.page-intro :page="$page" label="Teaching">
        <x-slot:actions>
            <a class="btn btn--solid" href="#course-groups" data-magnetic>Browse courses</a>
            <a class="btn btn--light" href="#supervision">Supervision</a>
        </x-slot:actions>

        <x-slot:aside>
            <div style="padding:clamp(1.4rem,3vw,2.5rem);border:1px solid rgba(244,239,229,.18);background:var(--night-2)">
                <p class="eyebrow" style="color:var(--accent-2)">Teaching portfolio</p>
                <div style="display:flex;gap:2rem;margin-top:1.4rem;flex-wrap:wrap">
                    <div><div class="stat-value" style="color:var(--paper);font-size:clamp(2.6rem,5vw,4.5rem)">{{ $groups->count() }}</div><div class="stat-label" style="color:var(--paper-soft)">Groups</div></div>
                    <div><div class="stat-value" style="color:var(--paper);font-size:clamp(2.6rem,5vw,4.5rem)">{{ $courseCount }}</div><div class="stat-label" style="color:var(--paper-soft)">Courses</div></div>
                    <div><div class="stat-value" style="color:var(--paper);font-size:clamp(2.6rem,5vw,4.5rem)">{{ $supervisionThemes->count() }}</div><div class="stat-label" style="color:var(--paper-soft)">Themes</div></div>
                </div>
            </div>
        </x-slot:aside>
    </x-site.page-intro>

    <section class="section section--tight">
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
        </div>
    </section>

    <section class="section" id="course-groups">
        <div class="frame">
            <x-site.section-head
                number="02"
                :eyebrow="$groupsSection?->eyebrow"
                :title="$groupsSection?->heading"
                :description="$groupsSection?->body"
            />

            @foreach ($groups as $group)
                <div class="course-group" id="{{ $group->slug }}">
                    <div class="course-group-head">
                        <div>
                            <h3>{{ $group->name }}</h3>
                            <p>{{ $group->description }}</p>
                        </div>
                        <span class="tag">{{ $group->courses->count() }} courses</span>
                    </div>

                    @foreach ($group->courses as $course)
                        <details class="course-item">
                            <summary>
                                <span class="course-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <div class="course-item-title">
                                    <h3>{{ $course->title }}</h3>
                                    <p>{{ $course->description }}</p>
                                </div>
                                <span class="course-toggle" aria-hidden="true"></span>
                            </summary>
                            <div class="course-body">
                                <div>
                                    <h4>Practical exercises</h4>
                                    <ul>
                                        @foreach ($course->exercises ?? [] as $exercise)
                                            <li>{{ $exercise }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                                <div>
                                    <h4>Course materials</h4>
                                    <p>{{ $course->materials }}</p>
                                </div>
                                <div>
                                    <h4>External resources</h4>
                                    @if ($course->resource_url)
                                        <p><a href="{{ $course->resource_url }}" target="_blank" rel="noopener noreferrer">{{ $course->resource_label }}</a></p>
                                    @else
                                        <p>Recommended reading is shared in class.</p>
                                    @endif
                                </div>
                            </div>
                        </details>
                    @endforeach
                </div>
            @endforeach
        </div>
    </section>

    <section class="section section--paper" id="supervision">
        <div class="frame">
            <x-site.section-head
                number="03"
                :eyebrow="$supervisionSection?->eyebrow"
                :title="$supervisionSection?->heading"
                :description="$supervisionSection?->body"
            />

            <div class="focus-grid" data-reveal-group>
                @foreach ($supervisionThemes as $theme)
                    <article class="focus-card">
                        <div class="section-index">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</div>
                        <h3 style="margin-top:1rem">{{ $theme->title }}</h3>
                        <p>{{ $theme->description }}</p>
                    </article>
                @endforeach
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
