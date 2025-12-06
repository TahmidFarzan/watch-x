@switch($feedType)
    @case('atom')
        <?xml version="1.0" encoding="UTF-8" ?>
        <feed xmlns="http://www.w3.org/2005/Atom">
            <title>Latest upload feeds (Atom)</title>
            <id>{{ route('home') }}</id>
            <link href="{{ route('feeds.latest-uploads', ['feedType' => 'atom']) }}" />
            <link href="{{ route('feeds.latest-uploads', ['feedType' => 'atom']) }}" type="application/rss+xml" rel="self" />
            <updated>{{ now()->format('Y-m-d\TH:i:sP') }}</updated>
            <author>
                <name>{{ config('app.name') }}</name>
            </author>

            @include('feeds.partials.upload-list', ['uploads' => $records, 'feedType' => $feedType])
        </feed>
    @break

    @default
        <?xml version="1.0" encoding="UTF-8"?>
        <rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
            <channel>
                <title>Latest upload feeds (RSS)</title>
                <link>{{ route('feeds.latest-uploads', ['feedType' => 'rss']) }}</link>
                <description>Showing all latest upload form {{ now()->subDays(7)->format('d-M-Y') }} to till now.</description>
                <language>{{ config('app.locale') }}</language>
                <pubDate>{{ now()->format('D, d M Y H:i:s O') }}</pubDate>
                <atom:link href="{{ route('feeds.latest-uploads', ['feedType' => 'rss']) }}" rel="self"
                    type="application/rss+xml" />

                @include('feeds.partials.upload-list', ['uploads' => $records, 'feedType' => $feedType])
            </channel>
        </rss>
@endswitch
