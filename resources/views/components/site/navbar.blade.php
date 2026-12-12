{{-- Primary navigation. Editorial bar; transparent over dark heroes. --}}
@php extract(\App\Support\SiteData::all()); @endphp
<header class="site-header" data-site-header>
    <div class="nav-shell">
        <a class="brand" href="{{ route('home') }}" aria-label="Home — {{ $profile->full_name }}">
            <span class="brand-mark">
                <img src="{{ asset('assets/images/logos/logo-unram-mark.png') }}" alt="University of Mataram crest" width="128" height="128">
            </span>
            <span class="brand-text">
                <span class="brand-name">{{ $profile->full_name }}</span>
                <span class="brand-role">{{ $profile->display_title ? 'Ph.D. · ' : '' }}{{ $profile->affiliation }}</span>
            </span>
        </a>

        <nav class="nav-links" aria-label="Primary navigation">
            @foreach (config('site.navigation') as $index => $item)
                @php
                    $itemPage = isset($item['template']) ? ($navPages[$item['template']] ?? null) : null;
                    $isActive = isset($item['template']) && isset($page) && $page->template === $item['template'];
                @endphp

                @if (isset($item['children']))
                    @php
                        $childActive = collect($item['children'])->contains(fn ($child) => isset($page) && $page->template === $child['template']);
                    @endphp
                    <details class="nav-dropdown">
                        <summary class="nav-link {{ $childActive ? 'is-active' : '' }}">
                            {{ $item['label'] }}
                            <x-site.icon name="chevron-down" :size="10" class="chevron" />
                        </summary>
                        <div class="nav-dropdown-panel">
                            @foreach ($item['children'] as $child)
                                @php $childPage = $navPages[$child['template']] ?? null; @endphp
                                @if ($childPage)
                                    <a class="dropdown-link {{ isset($page) && $page->template === $child['template'] ? 'is-active' : '' }}" href="{{ route($child['template']) }}" @if (isset($page) && $page->template === $child['template']) aria-current="page" @endif>
                                        <span>{{ $child['label'] }}</span>
                                        <x-site.icon name="arrow-up-right" :size="12" />
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    </details>
                @elseif ($itemPage)
                    <a class="nav-link {{ $isActive ? 'is-active' : '' }}" href="{{ route($item['template']) }}" @if ($isActive) aria-current="page" @endif>{{ $item['label'] }}</a>
                @endif
            @endforeach
        </nav>

        <div class="nav-actions">
            <a class="nav-toggle" href="#mobile-navigation" aria-label="Open menu">
                <x-site.icon name="menu" :size="18" />
            </a>
            <a class="nav-contact" href="{{ route('contact') }}">
                Let's talk
                <x-site.icon name="arrow-up-right" :size="12" />
            </a>
        </div>
    </div>
</header>
