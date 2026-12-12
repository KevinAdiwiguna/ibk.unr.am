@php
    $section = fn (string $key) => $page->sections->firstWhere('key', $key);
    $archive = $section('archive');
    $note = $section('note');
@endphp

<x-layouts::site :page="$page">
    <x-site.page-intro :page="$page" label="Gallery">
        <x-slot:actions>
            <a class="btn btn--solid" href="#gallery-archive" data-magnetic>Visual archive</a>
            <a class="btn btn--light" href="{{ route('research') }}">Research</a>
        </x-slot:actions>

        <x-slot:aside>
            <img src="{{ $profile->photo?->url ?? asset('assets/images/profile/Ida-Bagus-Widiartha.webp') }}" alt="Portrait of {{ $profile->full_name }}" width="{{ $profile->photo?->width ?? 512 }}" height="{{ $profile->photo?->height ?? 512 }}" data-parallax="4" decoding="async">
        </x-slot:aside>
    </x-site.page-intro>

    <section class="section" id="gallery-archive">
        <div class="frame">
            <x-site.section-head
                number="01"
                :eyebrow="$archive?->eyebrow"
                :title="$archive?->heading"
                :description="$archive?->body"
            />

            <div class="gallery-toolbar">
                <span class="tag tag--accent">All</span>
                @foreach ($categories as $category)
                    <span class="tag">{{ $category }}</span>
                @endforeach
                <span class="tag" style="margin-left:auto">{{ $items->count() }} entries</span>
            </div>

            <div class="gallery-grid" data-reveal-group>
                @foreach ($items as $item)
                    <figure class="gallery-item">
                        @if ($item->media)
                            <img src="{{ $item->media->url }}" alt="{{ $item->caption ?? $item->title }}" width="{{ $item->media->width ?? 800 }}" height="{{ $item->media->height ?? 600 }}" decoding="async">
                        @endif
                        <button
                            type="button"
                            class="gallery-open"
                            data-lightbox
                            data-src="{{ $item->media?->url }}"
                            data-caption="{{ $item->title }}"
                            aria-label="View {{ $item->title }}"
                        ><span class="sr-only">View {{ $item->title }}</span></button>
                        <figcaption class="gallery-caption">
                            <span class="gallery-category">{{ $item->category }}</span>
                            <p>{{ $item->title }}</p>
                            @if ($item->kind === 'illustration')
                                <span class="mono" style="display:block;margin-top:.3rem;font-size:.48rem;opacity:.7">Illustration</span>
                            @endif
                        </figcaption>
                    </figure>
                @endforeach
            </div>

            @if ($note?->body)
                <p class="pub-meta" style="margin-top:1.5rem;max-width:70ch">{{ $note->body }}</p>
            @endif
        </div>
    </section>

    <dialog class="lightbox" data-lightbox-dialog aria-labelledby="lightbox-caption">
        <button type="button" class="lightbox-close" data-lightbox-close aria-label="Close image">Close</button>
        <img src="" alt="" data-lightbox-image>
        <p id="lightbox-caption" data-lightbox-caption></p>
    </dialog>
</x-layouts::site>
