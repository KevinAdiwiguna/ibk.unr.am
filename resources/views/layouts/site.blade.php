@php
    extract(\App\Support\SiteData::all());
    $mode = $appearance['mode'] ?? 'auto';
    $themeClass = $mode === 'light' ? 'theme-light' : ($mode === 'dark' ? 'theme-dark' : '');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="site {{ $themeClass }}">
<head>
    @include('partials.site-head', get_defined_vars())
</head>
<body class="site {{ $themeClass }}">
    <a class="skip-link" href="#main-content">Skip to content</a>

    <x-site.navbar :page="$page ?? null" />

    <main id="main-content">
        {{ $slot }}
    </main>

    <x-site.footer />
    <x-site.mobile-nav :page="$page ?? null" />
</body>
</html>
