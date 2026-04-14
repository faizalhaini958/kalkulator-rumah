@php echo '<?xml version="1.0" encoding="UTF-8"?>'; @endphp
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>{{ url('/') }}</loc>
        <changefreq>weekly</changefreq>
        <priority>1.0</priority>
    </url>
    <url>
        <loc>{{ route('contractors.index') }}</loc>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
@foreach ($houseTypes as $ht)
    <url>
        <loc>{{ route('estimate.show', ['houseType' => $ht->slug, 'sqft' => $ht->min_sqft, 'floors' => 1, 'state' => 1]) }}</loc>
        <lastmod>{{ $ht->updated_at->toW3cString() }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.9</priority>
    </url>
@endforeach
@foreach ($contractors as $contractor)
    <url>
        <loc>{{ route('contractors.show', $contractor) }}</loc>
        <lastmod>{{ $contractor->updated_at->toW3cString() }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.6</priority>
    </url>
@endforeach
</urlset>
