@php
    extract(\App\Support\SiteData::all());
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
        <div class="footer-grid">
            <div>
                <p class="footer-name">{{ $profile->full_name }}</p>
                <p class="footer-about">
                    {{ $profile->department }}<br>
                    {{ $profile->affiliation }}
                </p>
                @if ($profile->email)
                    <p class="footer-contact">
                        <a class="footer-email" href="mailto:{{ $profile->email }}">{{ $profile->email }}</a>
                    </p>
                @endif
                <p class="footer-about">
                    <a href="{{ $mapUrl }}" target="_blank" rel="noopener noreferrer">{{ $profile->location }}</a>
                </p>
            </div>

            <nav aria-label="Footer">
                <p class="label-mono">Sections</p>
                <ul class="footer-list">
                    @foreach ($explore as $link)
                        @if ($navPages[$link['template']] ?? null)
                            <li><a href="{{ route($link['template']) }}">{{ $link['label'] }}</a></li>
                        @endif
                    @endforeach
                </ul>
            </nav>

            <div>
                <p class="label-mono">Academic profiles</p>
                <ul class="footer-list">
                    @foreach ($socialLinks as $social)
                        <li>
                            <a href="{{ $social->url }}" target="_blank" rel="me noopener noreferrer">{{ $social->label }}</a>
                        </li>
                    @endforeach
                </ul>

                <p class="label-mono" style="margin-top:1.5rem">Based in</p>
                <p class="footer-about">
                    Mataram, Lombok<br>
                    West Nusa Tenggara, Indonesia
                </p>

                <p class="footer-credit">
                    <a href="https://kitacode.dev" target="_blank" rel="noopener noreferrer">Designed by {{ $creditLabel }}</a>
                </p>
            </div>
        </div>

        <div class="footer-bottom">
            <span>{{ $copyright }}</span>
            <span>Ph.D. · Technology Management, Economics &amp; Policy</span>
        </div>
    </div>
</footer>
