@php

use App\Helpers\SettingHelper;

$isPublicPage = !request()->is('back-office/*') && !request()->is('auth-user/*');

$googleAdsClientId = data_get(
    $settingGoogleAds?->options,
    SettingHelper::GOOGLE_ADS_OPTION_GOOGLE_ADSENCE_CLIENT_ID . '.value',
    config('util.google-ad.test_client_id')
);

$googleAdsEnabled = filter_var(
    data_get($settingGoogleAds?->options, SettingHelper::GOOGLE_ADS_OPTION_SHOW_GOOGLE_AD . '.value', true),
    FILTER_VALIDATE_BOOLEAN
);

$rawHtmlOptions = [
    SettingHelper::GOOGLE_ADS_OPTION_GOOGLE_SEARCH_CONSOLE_HEADER,
    SettingHelper::GOOGLE_ADS_OPTION_GOOGLE_ANALYTIC_HEADER,
    SettingHelper::GOOGLE_ADS_OPTION_GOOGLE_TAG_MANAGER_HEADER,
];

$rawBodyOptions = [
    SettingHelper::GOOGLE_ADS_OPTION_GOOGLE_TAG_MANAGER_BODY,
];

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
            @foreach ($rawHtmlOptions as $rawHtmlOption)
                @php
                    $rawHtmlValue = data_get($settingGoogleAds?->options, $rawHtmlOption . '.value');
                @endphp

                @if ($rawHtmlValue)
                    {!! $renderRawHtml($rawHtmlValue) !!}
                @endif
            @endforeach

            @if ($googleAdsEnabled && $googleAdsClientId)
                <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client={{ $googleAdsClientId }}"
                    crossorigin="anonymous"></script>
            @endif
        @endif

        @routes

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        @inertiaHead
    </head>

    <body>
        @if ($isPublicPage)
            @foreach ($rawBodyOptions as $rawBodyOption)
                @php
                    $rawBodyValue = data_get($settingGoogleAds?->options, $rawBodyOption . '.value');
                @endphp

                @if ($rawBodyValue)
                    {!! $renderRawHtml($rawBodyValue) !!}
                @endif
            @endforeach
        @endif

        @inertia
    </body>

</html>
