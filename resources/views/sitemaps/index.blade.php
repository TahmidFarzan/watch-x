<?xml version="1.0" encoding="UTF-8"?>
<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <sitemap>
        <loc>{{ route('sitemaps.upload-categories') }}</loc>
        <lastmod>{{ now()->format('Y-m-d\TH:i:sP') }}</lastmod>
    </sitemap>
    <sitemap>
        <loc>{{ route('sitemaps.upload-tags') }}</loc>
        <lastmod>{{ now()->format('Y-m-d\TH:i:sP') }}</lastmod>
    </sitemap>
    <sitemap>
        <loc>{{ route('sitemaps.uploads') }}</loc>
        <lastmod>{{ now()->format('Y-m-d\TH:i:sP') }}</lastmod>
    </sitemap>
    <sitemap>
        <loc>{{ route('sitemaps.latest-uploads') }}</loc>
        <lastmod>{{ now()->format('Y-m-d\TH:i:sP') }}</lastmod>
    </sitemap>

    @foreach ($pages as $page)
        <sitemap>
            <loc>{{ $page->public_url }}</loc>
            <lastmod>{{ now()->format('Y-m-d\TH:i:sP') }}</lastmod>
        </sitemap>
    @endforeach
</sitemapindex>
