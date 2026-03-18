<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    @php
        $staticUrls = [
            route('home'),
            route('services'),
            route('portfolio'),
            route('about'),
            route('contact'),
        ];
    @endphp

    @foreach($staticUrls as $url)
    <url>
        <loc>{{ $url }}</loc>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
    @endforeach

    @foreach($projects as $project)
    <url>
        <loc>{{ route('portfolio') }}#{{ $project->slug }}</loc>
        <lastmod>{{ $project->updated_at?->toAtomString() }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.6</priority>
    </url>
    @endforeach
</urlset>
