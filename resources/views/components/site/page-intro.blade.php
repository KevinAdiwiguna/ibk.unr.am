@props([
    'page',
    'label' => null,
    'showBreadcrumbs' => true,
])

<section class="page-hero">
    <div class="frame page-hero-grid">
        <div>
            @if ($showBreadcrumbs)
                <nav class="breadcrumbs" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <span aria-hidden="true">/</span>
                    <span aria-current="page">{{ $label ?? $page->title }}</span>
                </nav>
            @endif

            @if ($page->eyebrow)
                <p class="eyebrow" data-reveal>{{ $page->eyebrow }}</p>
            @endif

            <h1 class="page-title" data-reveal>
                @foreach (\App\Support\Text::headingLines($page->heading) as $line)
                    <span style="display:block">{!! $line !!}</span>
                @endforeach
            </h1>

            @if ($page->intro)
                <p class="page-lede" data-reveal>{{ $page->intro }}</p>
            @endif

            @if (isset($actions))
                <div class="page-actions" data-reveal>{{ $actions }}</div>
            @endif
        </div>

        @if (isset($aside))
            <div class="page-aside" data-reveal>
                {{ $aside }}
            </div>
        @endif
    </div>
</section>
