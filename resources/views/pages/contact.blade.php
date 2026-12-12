@php
    $section = fn (string $key) => $page->sections->firstWhere('key', $key);
    $direct = $section('direct');
    $guidance = $section('guidance');
    $note = $section('note');
    $guidanceParts = \App\Support\Text::paragraphs($guidance?->body);
    $guidanceItems = \App\Support\Text::lines($guidanceParts[0] ?? null);
    $guidanceNote = $guidanceParts[1] ?? null;
@endphp

<x-layouts::site :page="$page">
    <x-site.page-intro :page="$page" label="Contact">
        <x-slot:actions>
            <a class="btn btn--solid" href="mailto:{{ $profile->email }}" data-magnetic>Send an email</a>
            <a class="btn btn--light" href="{{ $mapUrl }}" target="_blank" rel="noopener noreferrer">Google Maps</a>
        </x-slot:actions>

        <x-slot:aside>
            <div style="padding:clamp(1.4rem,3vw,2.5rem);border:1px solid rgba(244,239,229,.18);background:var(--night-2)">
                <p class="eyebrow" style="color:var(--accent-on-dark)">Direct contact</p>
                @if ($profile->email)
                    <a href="mailto:{{ $profile->email }}" style="display:block;margin-top:1rem;font-family:var(--font-display);font-size:clamp(1.5rem,3vw,2.6rem);line-height:1;color:var(--paper)">{{ $profile->email }}</a>
                @endif
                <p style="margin-top:1.2rem;color:var(--paper-soft);font-size:.8rem;line-height:1.6">
                    {{ $profile->department }}<br>
                    {{ $profile->affiliation }}<br>
                    {{ $profile->location }}
                </p>
                <a class="link-arrow" style="margin-top:1.2rem" href="{{ $mapUrl }}" target="_blank" rel="noopener noreferrer">Open map <x-site.icon name="arrow-up-right" :size="13" /></a>
            </div>
        </x-slot:aside>
    </x-site.page-intro>

    <section class="section">
        <div class="frame split">
            <div>
                <p class="eyebrow">Institutional contact</p>
                <h2 class="section-title" style="margin-top:.7rem">{{ $profile->display_title }}</h2>
                <p class="section-copy">{{ $profile->professional_title }}</p>

                <dl class="glance" style="margin-top:1.6rem">
                    <div class="glance-row">
                        <dt>Department</dt>
                        <dd>{{ $profile->department }}</dd>
                    </div>
                    <div class="glance-row">
                        <dt>Address</dt>
                        <dd>{{ $profile->address }}</dd>
                    </div>
                    <div class="glance-row">
                        <dt>Email</dt>
                        <dd><a class="link-arrow" href="mailto:{{ $profile->email }}">{{ $profile->email }}</a></dd>
                    </div>
                </dl>

                <div class="hero-actions">
                    <a class="btn btn--solid" href="mailto:{{ $profile->email }}">Send an email</a>
                    <a class="btn btn--ghost" href="{{ $mapUrl }}" target="_blank" rel="noopener noreferrer">View map</a>
                </div>
            </div>

            <div>
                <p class="eyebrow">{{ $guidance?->eyebrow }}</p>
                <h2 class="section-title" style="margin-top:.7rem">{!! \App\Support\Text::heading($guidance?->heading) !!}</h2>
                <ul style="display:grid;gap:.6rem;margin:1.3rem 0 0;padding:0;list-style:none">
                    @foreach ($guidanceItems as $line)
                        <li style="display:flex;gap:.6rem;color:var(--fg-soft);font-size:.86rem;line-height:1.6">
                            <x-site.icon name="check" :size="15" style="color:var(--accent);flex:none;margin-top:.2rem" />
                            <span>{{ $line }}</span>
                        </li>
                    @endforeach
                </ul>
                @if ($guidanceNote)
                    <p class="pub-meta" style="margin-top:1.2rem">{{ $guidanceNote }}</p>
                @endif
                @if ($note?->body)
                    <div class="quote" style="font-size:clamp(1.2rem,2vw,1.8rem)">{{ $note->body }}</div>
                @endif
            </div>
        </div>
    </section>

    <section class="section section--paper">
        <div class="frame">
            <x-site.section-head
                number="02"
                eyebrow="Academic profiles"
                title="Find my **work.**"
                description="Verified profiles, identifiers, and research outputs."
            />

            <div class="focus-grid focus-grid--three" data-reveal-group>
                @foreach ($socialLinks as $social)
                    <a class="focus-card" href="{{ $social->url }}" target="_blank" rel="me noopener noreferrer">
                        <h3>{{ $social->label }}</h3>
                        <p>{{ $social->handle }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section--tight">
        <div class="frame">
            <div class="activity-panel" style="min-height:18rem;background:var(--night)">
                <div>
                    <p class="eyebrow" style="color:var(--accent-on-dark)">Location</p>
                    <h2 class="section-title" style="color:var(--paper);margin-top:.7rem">Mataram, Lombok</h2>
                    <p style="color:var(--paper-soft);margin-top:.6rem">West Nusa Tenggara, Indonesia</p>
                </div>
                <a class="btn btn--light" href="{{ $mapUrl }}" target="_blank" rel="noopener noreferrer">Open Google Maps <x-site.icon name="arrow-up-right" :size="13" /></a>
            </div>
        </div>
    </section>
</x-layouts::site>
