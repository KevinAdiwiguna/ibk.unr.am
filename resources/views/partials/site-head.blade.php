@php
    extract(\App\Support\SiteData::all());
    $mode = $appearance['mode'] ?? 'auto';
    $themeClass = $mode === 'light' ? 'theme-light' : ($mode === 'dark' ? 'theme-dark' : '');
    $title = isset($page)
        ? ($page->template === 'home' ? $siteName : $page->title.' | '.$siteName)
        : $siteName;
    $description = isset($page) && filled($page->intro)
        ? $page->intro
        : ($seoDescription ?: $siteDescription);
    $description = \Illuminate\Support\Str::limit($description, 158);
    $robots = isset($page) ? 'index, follow' : 'noindex, follow';
    $ogImage = $profile->photo?->url ?? ($ogMedia?->url ?? asset('assets/og/academic-card.png'));
    $canonical = url()->current();
@endphp

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="light dark">
<meta name="theme-color" content="{{ $appearance['background_light'] }}" media="(prefers-color-scheme: light)">
<meta name="theme-color" content="{{ $appearance['background_dark'] }}" media="(prefers-color-scheme: dark)">

<title>{{ $title }}</title>
<meta name="description" content="{{ $description }}">
@if ($seoKeywords ?? null)
    <meta name="keywords" content="{{ $seoKeywords }}">
@endif
<meta name="robots" content="{{ $robots }}">
<link rel="canonical" href="{{ $canonical }}">

<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
<link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
<link rel="manifest" href="{{ asset('manifest.webmanifest') }}">

<meta property="og:type" content="website">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:locale" content="en_US">
<meta property="og:image" content="{{ $ogImage }}">
<meta property="og:image:alt" content="{{ $siteName }} — lecturer and researcher at the University of Mataram">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="{{ $ogImage }}">

<link rel="preload" as="font" type="font/woff2" href="{{ asset('fonts/inter/latin.woff2') }}" crossorigin>
<link rel="preload" as="font" type="font/woff2" href="{{ asset('fonts/instrument-serif/latin.woff2') }}" crossorigin>
<link rel="preload" as="font" type="font/woff2" href="{{ asset('fonts/instrument-serif/italic-latin.woff2') }}" crossorigin>

@vite(['resources/css/app.css', 'resources/js/app.js'])

<noscript>
    <style>
        .site-header { background: var(--bg); color: var(--fg); border-bottom: 1px solid var(--line); }
    </style>
</noscript>

@if ($mode !== 'auto')
    <style>
        html {
            --accent: {{ $mode === 'dark' ? $appearance['accent_dark'] : $appearance['accent_light'] }};
            --bg: {{ $mode === 'dark' ? $appearance['background_dark'] : $appearance['background_light'] }};
            --font-display: {!! ($appearance['display_font'] ?? 'serif') === 'sans' ? 'var(--font-sans)' : "'Instrument Serif', 'Iowan Old Style', 'Times New Roman', serif" !!};
        }
    </style>
@else
    <style>
        :root {
            --accent: {{ $appearance['accent_light'] }};
            --bg: {{ $appearance['background_light'] }};
            --font-display: {!! ($appearance['display_font'] ?? 'serif') === 'sans' ? 'var(--font-sans)' : "'Instrument Serif', 'Iowan Old Style', 'Times New Roman', serif" !!};
        }
        @media (prefers-color-scheme: dark) {
            :root:not(.theme-light) {
                --accent: {{ $appearance['accent_dark'] }};
                --bg: {{ $appearance['background_dark'] }};
            }
        }
    </style>
@endif

<script type="application/ld+json">
{!! json_encode([
    '@'.'context' => 'https://schema.org',
    '@type' => 'Person',
    'name' => $profile->full_name,
    'honorificSuffix' => 'Ph.D.',
    'jobTitle' => $profile->professional_title,
    'email' => $profile->email ? 'mailto:'.$profile->email : null,
    'url' => url('/'),
    'affiliation' => [
        '@type' => 'CollegeOrUniversity',
        'name' => $profile->affiliation,
    ],
    'address' => [
        '@type' => 'PostalAddress',
        'addressLocality' => 'Mataram',
        'addressRegion' => 'West Nusa Tenggara',
        'addressCountry' => 'ID',
    ],
    'sameAs' => $socialLinks->pluck('url')->all(),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
</script>
