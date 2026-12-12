@props([
    'number' => null,
    'eyebrow' => null,
    'title' => null,
    'description' => null,
    'actionHref' => null,
    'actionLabel' => null,
])

<div class="section-head" data-reveal>
    <div class="section-index">
        @if ($number)
            <span>{{ $number }}</span>
        @elseif ($eyebrow)
            <span>{{ $eyebrow }}</span>
        @endif
    </div>

    <div>
        @if ($eyebrow)
            <p class="eyebrow" style="margin-bottom:.9rem">{{ $eyebrow }}</p>
        @endif
        @if ($title)
            <h2 class="section-title">{!! \App\Support\Text::heading($title) !!}</h2>
        @endif
    </div>

    <div>
        @if ($description)
            <p class="section-copy">{{ $description }}</p>
        @endif
        @if ($actionHref && $actionLabel)
            <div class="section-action">
                <a class="link-arrow" href="{{ $actionHref }}">
                    {{ $actionLabel }}
                    <x-site.icon name="arrow-up-right" :size="13" />
                </a>
            </div>
        @elseif (isset($action))
            <div class="section-action">{{ $action }}</div>
        @endif
    </div>
</div>
