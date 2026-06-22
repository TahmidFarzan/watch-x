@php
    $isPublicPage = !request()->is('back-office/*') && !request()->is('auth-user/*');

    $renderRawHtml = function ($value) {
        return html_entity_decode((string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    };
@endphp


<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="copyright"
            content="Copyright &copy; {{ now()->format('Y') }}. All Rights &reg; Reserved by {{ env('APP_URL') }}">

        @if (request()->is('/'))
            <meta http-equiv="refresh" content="300">
        @endif

        @if ($isPublicPage)
            <meta name="robots" content="index, follow">
            <link rel="canonical" href="{{ request()->fullUrl() }}">
        @endif

        <title inertia>{{ env('APP_NAME', 'Ecommerce') }}</title>

        <link href="{{ env('APP_FAVICON') }}" rel="icon" loading="lazy">

        @if (!request()->is('back-office/*') && !request()->is('auth-user/*'))
            <link rel="preconnect" href="https://fonts.googleapis.com">
            <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        @endif

        <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;600&display=swap"
            rel="stylesheet">

        @if ($isPublicPage)
            @foreach ($themeHeader ?? [] as $perHeaderMeta)
                {!! $renderRawHtml($perHeaderMeta->value) !!}
                
            @endforeach
        @endif

        @routes

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        @php
            $googleAdsClientId = config('util.client_id') ?? config('util.test_client_id');

            if (config('app.env') == 'local' || config('app.debug') == true) {
                $googleAdsClientId = config('util.test_client_id');
            }
            $googleAdsClientId = $googleAdsClientId ?? config('util.test_client_id');
        @endphp

        <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client={{ $googleAdsClientId }}" crossorigin="anonymous"></script>

        @inertiaHead
    </head>

    <body>
        @if ($isPublicPage)
            @foreach ($themeBody ?? [] as $perBodyMeta)
                {!! $renderRawHtml($perBodyMeta->value) !!}
            @endforeach
        @endif

        @inertia
    </body>

</html>
