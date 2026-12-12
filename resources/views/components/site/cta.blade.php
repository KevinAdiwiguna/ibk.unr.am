@props([
    'title' => null,
    'description' => null,
    'email' => null,
    'buttonLabel' => 'Get in touch',
])

<section class="cta">
    <div class="frame">
        <p class="eyebrow">Collaboration</p>
        <h2 class="cta-title">{!! \App\Support\Text::heading($title ?: "Let's work **together.**") !!}</h2>
        @if ($description)
            <p class="cta-copy">{{ $description }}</p>
        @endif
        <div class="cta-actions">
            <a class="btn btn--solid" href="{{ route('contact') }}" data-magnetic>
                {{ $buttonLabel }}
                <x-site.icon name="arrow-up-right" :size="15" />
            </a>
            @if ($email)
                <a class="cta-email" href="mailto:{{ $email }}">{{ $email }}</a>
            @endif
        </div>
    </div>
</section>
