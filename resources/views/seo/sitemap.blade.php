<?php echo '<'.'?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>{{ url('/') }}</loc>
        <priority>1.0</priority>
        <changefreq>daily</changefreq>
    </url>
    <url>
        <loc>{{ url('/about') }}</loc>
        <priority>0.8</priority>
        <changefreq>monthly</changefreq>
    </url>
    <url>
        <loc>{{ url('/activities') }}</loc>
        <priority>0.7</priority>
        <changefreq>weekly</changefreq>
    </url>
    <url>
        <loc>{{ url('/committee') }}</loc>
        <priority>0.6</priority>
        <changefreq>monthly</changefreq>
    </url>
    <url>
        <loc>{{ url('/contact') }}</loc>
        <priority>0.5</priority>
        <changefreq>monthly</changefreq>
    </url>
    <url>
        <loc>{{ url('/opinions') }}</loc>
        <priority>0.9</priority>
        <changefreq>daily</changefreq>
    </url>
    @foreach($opinions as $opinion)
    <url>
        <loc>{{ route('opinions.show', $opinion) }}</loc>
        <lastmod>{{ $opinion->updated_at->toW3cString() }}</lastmod>
        <priority>0.6</priority>
        <changefreq>monthly</changefreq>
    </url>
    @endforeach
</urlset>
