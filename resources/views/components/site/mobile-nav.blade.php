@php extract(\App\Support\SiteData::all()); @endphp
<div id="mobile-navigation" class="mobile-nav">
    <div class="mobile-head">
        <a class="brand" href="{{ route('home') }}" aria-label="Home — {{ $profile->full_name }}">
            <span class="brand-mark">
                <img src="{{ asset('assets/images/logos/logo-unram-mark.png') }}" alt="University of Mataram crest" width="128" height="128">
            </span>
            <span class="brand-text">
                <span class="brand-name">{{ $profile->full_name }}</span>
                <span class="brand-role">{{ $profile->affiliation }}</span>
            </span>
        </a>
        <div class="mobile-head-actions">
            <button type="button" class="theme-toggle" data-theme-toggle aria-pressed="false" aria-label="Switch theme" title="Switch theme">
                <svg class="theme-toggle__icon theme-toggle__icon--sun" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.6"/>
                    <path d="M12 3v2m0 14v2M3 12h2m14 0h2M5.6 5.6l1.4 1.4m10 10 1.4 1.4m0-12.8-1.4 1.4m-10 10-1.4 1.4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                </svg>
                <svg class="theme-toggle__icon theme-toggle__icon--moon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M20 14.5A8 8 0 0 1 9.5 4 8 8 0 1 0 20 14.5Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                </svg>
            </button>
            <a class="mobile-close" href="#">Close</a>
        </div>
    </div>

    <nav aria-label="Mobile navigation">
        @foreach (config('site.navigation') as $index => $item)
            @if (isset($item['children']))
                <div class="mobile-section-label">0{{ $loop->iteration }} — {{ $item['label'] }}</div>
                @foreach ($item['children'] as $child)
                    @php $childPage = $navPages[$child['template']] ?? null; @endphp
                    @if ($childPage)
                        <a class="mobile-link mobile-link--child {{ isset($page) && $page->template === $child['template'] ? 'is-active' : '' }}" href="{{ route($child['template']) }}" @if (isset($page) && $page->template === $child['template']) aria-current="page" @endif>
                            {{ $child['label'] }}
                        </a>
                    @endif
                @endforeach
            @else
                @php $itemPage = $navPages[$item['template']] ?? null; @endphp
                @if ($itemPage)
                    <a class="mobile-link {{ isset($page) && $page->template === $item['template'] ? 'is-active' : '' }}" href="{{ route($item['template']) }}" data-index="0{{ $loop->iteration }}" @if (isset($page) && $page->template === $item['template']) aria-current="page" @endif>
                        {{ $item['label'] }}
                    </a>
                @endif
            @endif
        @endforeach
    </nav>

    <div style="margin-top:auto;padding-top:2rem;border-top:1px solid var(--line);color:var(--muted);font-family:var(--font-mono);font-size:.62rem;letter-spacing:.08em;text-transform:uppercase">
        @if ($profile->email)
            <a href="mailto:{{ $profile->email }}" style="color:var(--accent)">{{ $profile->email }}</a>
        @endif
        <span style="display:block;margin-top:.4rem">{{ $profile->location }}</span>
    </div>
</div>
