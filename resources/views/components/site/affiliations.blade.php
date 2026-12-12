@php
    $candidates = [
        'assets/images/logos/affiliations-strip.webp',
        'assets/images/logos/affiliations-strip.png',
        'assets/images/logos/affiliations-strip.jpg',
    ];

    // The public directory is served from public_html on shared hosting, while
    // Laravel's public_path() still points at the application copy. Check both.
    $roots = array_values(array_unique(array_filter([
        public_path(),
        dirname(base_path()).'/public_html',
    ], fn ($path) => is_dir($path))));

    $source = null;
    $width = null;
    $height = null;

    foreach ($candidates as $candidate) {
        foreach ($roots as $root) {
            if (! is_file($root.'/'.$candidate)) {
                continue;
            }

            $source = asset($candidate);
            $size = @getimagesize($root.'/'.$candidate);
            $width = $size[0] ?? null;
            $height = $size[1] ?? null;

            break 2;
        }
    }
@endphp

@if ($source)
    <section class="affiliations" aria-label="Institutional affiliations">
        <div class="frame">
            <div class="affiliations-head">
                <p class="eyebrow">Affiliations</p>
                <p class="affiliations-note">Universitas Mataram · IDTC · GRC &amp; ITPP SNU · S-Cube Center</p>
            </div>

            <div class="affiliations-strip">
                <img
                    src="{{ $source }}"
                    alt="Universitas Mataram, IDTC Indonesia Digital Twin Community, Global R&amp;D Center, GRC Seoul National University, ITPP Seoul National University, and S-Cube Center"
                    @if ($width && $height) width="{{ $width }}" height="{{ $height }}" @endif
                    loading="eager"
                    decoding="async"
                >
            </div>
        </div>
    </section>
@endif
