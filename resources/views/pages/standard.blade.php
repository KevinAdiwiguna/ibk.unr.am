@php
    $content = $page->sections->firstWhere('key', 'content');
@endphp

<x-layouts::site :page="$page">
    <x-site.page-intro :page="$page" :label="$page->title" />

    <section class="section">
        <div class="frame" style="max-width:900px">
            <div class="prose-block">
                @foreach (\App\Support\Text::paragraphs($content?->body) as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts::site>
