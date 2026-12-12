@props([
    'number' => null,
    'eyebrow' => null,
    'title' => null,
    'description' => null,
    'actionHref' => null,
    'actionLabel' => null,
])

@php
    $label = trim(implode(' / ', array_filter([$number, $eyebrow])));
@endphp

<div class="section-head" data-reveal>
    <div class="section-head__main">
        @if ($label !== '')
            <p class="label-mono">{{ $label }}</p>
        @endif

        @if ($title)
            <h2 class="section-title">{!! \App\Support\Text::heading($title) !!}</h2>
        @endif
    </div>

    <div class="section-head__side">
        @if ($description)
            <p class="section-copy">{{ $description }}</p>
        @endif

        @if ($actionHref && $actionLabel)
            <a class="link-arrow" href="{{ $actionHref }}">
                {{ $actionLabel }}
                <x-site.icon name="arrow-up-right" :size="13" />
            </a>
        @elseif (isset($action))
            <div class="section-action">{{ $action }}</div>
        @endif
    </div>
</div>
