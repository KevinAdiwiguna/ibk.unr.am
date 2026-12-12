@php
    extract(\App\Support\SiteData::all());
    $nameParts = preg_split('/\s+/', trim($profile->full_name ?: 'Ida Bagus Ketut Widiartha'));
    $lastParts = array_splice($nameParts, -2);
    $explore = [
        ['label' => 'About', 'template' => 'about'],
        ['label' => 'Research', 'template' => 'research'],
        ['label' => 'Publications', 'template' => 'publications'],
        ['label' => 'Teaching', 'template' => 'teaching'],
        ['label' => 'Gallery', 'template' => 'gallery'],
        ['label' => 'Contact', 'template' => 'contact'],
    ];
    $mapUrl = 'https://www.google.com/maps/search/?api=1&query='.urlencode($profile->address ?: 'University of Mataram Jl. Majapahit No. 62 Mataram');
@endphp

<footer class="site-footer">
    <div class="frame">
        <p class="eyebrow" style="color:var(--accent-2)">Let's work together</p>
        <h2 class="footer-name">
            {{ implode(' ', $nameParts) }}<br>
            <em>{{ implode(' ', $lastParts) }}</em>
        </h2>

        <div class="footer-grid">
            <div>
                <h2>Contact</h2>
                @if ($profile->email)
                    <a href="mailto:{{ $profile->email }}" style="font-family:var(--font-display);font-size:1.5rem;color:var(--paper)">{{ $profile->email }}</a>
                @endif
                <a href="{{ $mapUrl }}" target="_blank" rel="noopener noreferrer">{{ $profile->location }}</a>
                <span>{{ $profile->department }}</span>
            </div>

            <div>
                <h2>Explore</h2>
                @foreach ($explore as $link)
                    @if ($navPages[$link['template']] ?? null)
                        <a href="{{ route($link['template']) }}">{{ $link['label'] }}</a>
                    @endif
                @endforeach
            </div>

            <div>
                <h2>Academic profiles</h2>
                @foreach ($socialLinks as $social)
                    <a href="{{ $social->url }}" target="_blank" rel="me noopener noreferrer">{{ $social->label }}</a>
                @endforeach
            </div>

            <div>
                <h2>Based in</h2>
                <span>Mataram, Lombok</span>
                <span>West Nusa Tenggara</span>
                <span>Indonesia</span>
                <a href="https://kitacode.dev" target="_blank" rel="noopener noreferrer" style="margin-top:1rem;color:var(--accent-2)">Designed by {{ $creditLabel }}</a>
            </div>
        </div>

        <div class="footer-bottom">
            <span>{{ $copyright }}</span>
            <span>Ph.D. · Technology Management, Economics &amp; Policy</span>
        </div>
    </div>
</footer>
