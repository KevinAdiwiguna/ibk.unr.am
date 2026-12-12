<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach ($pages as $page)
    @php
        $loc = $page->is_core
            ? url($page->template === 'home' ? '/' : '/'.$page->template)
            : url('/p/'.$page->slug);
    @endphp
    <url>
        <loc>{{ $loc }}</loc>
        <lastmod>{{ $page->updated_at?->toAtomString() }}</lastmod>
        <changefreq>{{ $page->template === 'home' ? 'monthly' : 'yearly' }}</changefreq>
        <priority>{{ $page->template === 'home' ? '1.0' : '0.7' }}</priority>
    </url>
@endforeach
</urlset>
