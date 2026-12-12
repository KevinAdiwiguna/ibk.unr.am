<x-layouts::site>
    <section class="page-hero" style="min-height:78svh">
        <div class="frame" style="max-width:960px">
            <p class="eyebrow">404 · Page not found</p>
            <h1 class="page-title" style="max-width:12ch">This page has moved <em>elsewhere.</em></h1>
            <p class="page-lede">The address may have changed. Return to the homepage or continue into the research, publications, or teaching sections.</p>
            <div class="page-actions">
                <a class="btn btn--solid" href="{{ route('home') }}">Back to home</a>
                <a class="btn btn--light" href="{{ route('research') }}">Research</a>
                <a class="btn btn--light" href="{{ route('publications') }}">Publications</a>
            </div>
        </div>
    </section>
</x-layouts::site>
