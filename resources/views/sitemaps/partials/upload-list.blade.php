<url>
    <loc>{{ $upload->public_url }}</loc>
    <changefreq>{{ $upload->is_recent_created ? 'hourly' : 'never' }}</changefreq>
    <priority>0.8</priority>
    <lastmod>{{ ($upload->updated_at ?? now())->format('Y-m-d\TH:i:sP') }}</lastmod>

    @if ($upload->feature_image_url)
        <image:image>
            <image:loc>{{ $upload->feature_image_url }}</image:loc>
            <image:title>{{ $upload->name }}</image:title>
            <image:caption>{{ $upload->name }}</image:caption>
        </image:image>
    @endif

    @if ($upload->social_thumbnail_url)
        <image:image>
            <image:loc>{{ $upload->social_thumbnail_url }}</image:loc>
            <image:title>{{ $upload->name }}</image:title>
            <image:caption>{{ $upload->name }}</image:caption>
        </image:image>
    @endif



    @foreach ($upload->uploadDownloadLinks as $uploadDownloadLink)
        <video:video>
            <video:content_loc>{{ $uploadDownloadLink->url }}</video:content_loc>
            <video:title>{{ $upload->name }}</video:title>
            <video:description>{{ $upload->brief }}</video:description>
            <video:publication_date>{{ $uploadDownloadLink->created_at->format('Y-m-d\TH:i:sP') }}</video:publication_date>
        </video:video>
    @endforeach
</url>
