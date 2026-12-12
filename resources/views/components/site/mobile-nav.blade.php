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
        <a class="mobile-close" href="#">Close</a>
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

    <div style="margin-top:auto;padding-top:2rem;border-top:1px solid rgba(244,239,229,.16);color:var(--paper-soft);font-family:var(--font-mono);font-size:.62rem;letter-spacing:.08em;text-transform:uppercase">
        @if ($profile->email)
            <a href="mailto:{{ $profile->email }}" style="color:var(--accent-2)">{{ $profile->email }}</a>
        @endif
        <span style="display:block;margin-top:.4rem">{{ $profile->location }}</span>
    </div>
</div>
