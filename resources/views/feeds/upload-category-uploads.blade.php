@switch($feedType)
    @case('atom')
        <?xml version="1.0" encoding="UTF-8" ?>
        <feed xmlns="http://www.w3.org/2005/Atom">
            <title>{{ $category->name }} post feeds (Atom)</title>
            <id>{{ route('home') }}</id>
            <link href="{{ route('feeds.upload-categories.uploads', ['feedType' => 'atom', 'slug' => $category->slug]) }}" />
            <link href="{{ route('feeds.upload-categories.uploads', ['feedType' => 'atom', 'slug' => $category->slug]) }}"
                type="application/rss+xml" rel="self" />
            <updated>{{ now()->format('Y-m-d\TH:i:sP') }}</updated>

            @include('feeds.partials.upload-list', ['uploads' => $uploads, 'feedType' => $feedType])
        </feed>
    @break

    @default
        <?xml version="1.0" encoding="UTF-8"?>
        <rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
            <channel>
                <title>{{ $category->name }} post feed (RSS)</title>
                <link>{{ route('feeds.upload-categories.uploads', ['feedType' => 'rss', 'slug' => $category->slug]) }}</link>
                <description>Latest post rss</description>
                <language>{{ config('app.locale') }}</language>
                <pubDate>{{ now()->format('D, d M Y H:i:s O') }}</pubDate>
                <atom:link href="{{ route('feeds.upload-categories.uploads', ['feedType' => 'rss', 'slug' => $category->slug]) }}"
                    rel="self" type="application/rss+xml" />

                @include('feeds.partials.upload-list', ['uploads' => $uploads, 'feedType' => $feedType])
            </channel>
        </rss>
@endswitch
