@foreach ($uploads as $upload)
    @if ($feedType === 'atom')
        <entry>
            <title><![CDATA[{{ $upload->title ?? 'Untitled Upload' }}]]></title>
            <id>{{ $upload->public_url }}</id>
            <link href="{{ $upload->public_url }}" />
            <updated>{{ optional($upload->updated_at)->format('Y-m-d\TH:i:sP') }}</updated>
            <summary type="html"><![CDATA[{!! Str::limit(strip_tags($upload->description ?? ''), 200) !!}]]></summary>
            <author>
                <name>{{ config('app.name') }}</name>
            </author>
        </entry>
    @else
        <item>
            <title><![CDATA[{{ $upload->title ?? 'Untitled Upload' }}]]></title>
            <link>{{ $upload->public_url }}</link>
            <guid isPermaLink="true">{{ $upload->public_url }}</guid>
            <description><![CDATA[{!! strip_tags($upload->brief?? '') !!}]]></description>
            <pubDate>{{ optional($upload->updated_at)->format('D, d M Y H:i:s O') }}</pubDate>
        </item>
    @endif
@endforeach
