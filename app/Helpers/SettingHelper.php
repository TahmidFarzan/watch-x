<?php
namespace App\Helpers;

class SettingHelper
{
    public const NAME_THEME_SETTING      = 'Theme Setting';
    public const NAME_GOOGLE_ADS_SETTING = 'Google Ads Setting';

    public const GROUP_MENU        = 'menu';
    public const GROUP_SOCIAL_LINK = 'social-link';
    public const GROUP_GOOGLE_ADS  = 'google-ads';

    public const THEME_OPTION_SHOW_TOPBAR_MENU    = 'show-topbar-menu';
    public const THEME_OPTION_SHOW_FOOTER_MENU    = 'show-footer-menu';
    public const THEME_OPTION_FB_SOCIAL_LINK      = 'fb-social-link';
    public const THEME_OPTION_YOUTUBE_SOCIAL_LINK = 'youtube-social-link';

    public const GOOGLE_ADS_OPTION_SHOW_GOOGLE_AD              = 'show-google-ad';
    public const GOOGLE_ADS_OPTION_GOOGLE_SEARCH_CONSOLE_HEADER = 'google-search-console-header';
    public const GOOGLE_ADS_OPTION_GOOGLE_ANALYTIC_HEADER       = 'google-analytic-header';
    public const GOOGLE_ADS_OPTION_GOOGLE_TAG_MANAGER_HEADER    = 'google-tag-manager-header';
    public const GOOGLE_ADS_OPTION_GOOGLE_TAG_MANAGER_BODY      = 'google-tag-manager-body';
    public const GOOGLE_ADS_OPTION_GOOGLE_ADSENCE_CLIENT_ID     = 'google-adsence-client-id';

    public const GROUP_LABELS = [
        self::GROUP_MENU        => 'Menu',
        self::GROUP_SOCIAL_LINK => 'Social Link',
        self::GROUP_GOOGLE_ADS  => 'Google Ads',
    ];

    public const OPTION_LABELS = [
        self::THEME_OPTION_SHOW_TOPBAR_MENU    => 'Show Topbar Menu',
        self::THEME_OPTION_SHOW_FOOTER_MENU    => 'Show Footer Menu',
        self::THEME_OPTION_FB_SOCIAL_LINK      => 'Fb Social Link',
        self::THEME_OPTION_YOUTUBE_SOCIAL_LINK => 'Youtube Social Link',
        self::GOOGLE_ADS_OPTION_SHOW_GOOGLE_AD              => 'Show Google Ad',
        self::GOOGLE_ADS_OPTION_GOOGLE_SEARCH_CONSOLE_HEADER => 'Google Search Console Header',
        self::GOOGLE_ADS_OPTION_GOOGLE_ANALYTIC_HEADER       => 'Google Analytic Header',
        self::GOOGLE_ADS_OPTION_GOOGLE_TAG_MANAGER_HEADER    => 'Google Tag Manager Header',
        self::GOOGLE_ADS_OPTION_GOOGLE_TAG_MANAGER_BODY      => 'Google Tag Manager Body',
        self::GOOGLE_ADS_OPTION_GOOGLE_ADSENCE_CLIENT_ID     => 'Google Adsence Client Id',
    ];

    /**
     * Default theme option values grouped by theme group.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function themeOptions(): array
    {
        return [
            self::GROUP_MENU        => [
                self::THEME_OPTION_SHOW_TOPBAR_MENU => true,
                self::THEME_OPTION_SHOW_FOOTER_MENU => true,
            ],
            self::GROUP_SOCIAL_LINK => [
                self::THEME_OPTION_FB_SOCIAL_LINK      => 'https://facebook.com',
                self::THEME_OPTION_YOUTUBE_SOCIAL_LINK => 'https://youtube.com',
            ],
        ];
    }

    /**
     * Default Google Ads option values.
     *
     * @return array<string, mixed>
     */
    public static function googleAdsOptions(): array
    {
        return [
            self::GOOGLE_ADS_OPTION_SHOW_GOOGLE_AD               => true,
            self::GOOGLE_ADS_OPTION_GOOGLE_SEARCH_CONSOLE_HEADER => null,
            self::GOOGLE_ADS_OPTION_GOOGLE_ANALYTIC_HEADER       => null,
            self::GOOGLE_ADS_OPTION_GOOGLE_TAG_MANAGER_HEADER    => null,
            self::GOOGLE_ADS_OPTION_GOOGLE_TAG_MANAGER_BODY      => null,
            self::GOOGLE_ADS_OPTION_GOOGLE_ADSENCE_CLIENT_ID     => config('util.google-ad.test_client_id', null),
        ];
    }

    /**
     * Theme options wrapped in the reference "{value: ...}" storage format.
     *
     * @return array<int, array{name: string, options: array<string, array{value: mixed}>}>
     */
    public static function wrappedThemeOptions(): array
    {
        $groups = [];

        foreach (self::themeOptions() as $groupName => $options) {
            $groups[] = [
                'name'    => $groupName,
                'options' => array_map(fn ($value) => ['value' => $value], $options),
            ];
        }

        return $groups;
    }

    /**
     * Google Ads options wrapped in the reference "{value: ...}" storage format.
     *
     * @return array<string, array{value: mixed}>
     */
    public static function wrappedGoogleAdsOptions(): array
    {
        return array_map(fn ($value) => ['value' => $value], self::googleAdsOptions());
    }

    public static function optionLabel(string $optionKey): string
    {
        return self::OPTION_LABELS[$optionKey] ?? self::formatLabel($optionKey);
    }

    /**
     * Option keys that must always be stored as booleans.
     *
     * @return array<int, string>
     */
    public static function booleanOptionKeys(): array
    {
        return [
            self::THEME_OPTION_SHOW_TOPBAR_MENU,
            self::THEME_OPTION_SHOW_FOOTER_MENU,
            self::GOOGLE_ADS_OPTION_SHOW_GOOGLE_AD,
        ];
    }

    public static function normalizeOptionValue(string $optionKey, mixed $value): mixed
    {
        if (in_array($optionKey, self::booleanOptionKeys(), true)) {
            return filter_var($value, FILTER_VALIDATE_BOOLEAN);
        }

        return $value;
    }

    public static function groupLabel(string $groupKey): string
    {
        return self::GROUP_LABELS[$groupKey] ?? self::formatLabel($groupKey);
    }

    /**
     * Group label exposed through the legacy `site.themes` payload so the
     * public layout keeps working without changes.
     */
    public static function groupSiteLabel(string $groupKey): string
    {
        return $groupKey === self::GROUP_GOOGLE_ADS
            ? 'App'
            : self::groupLabel($groupKey);
    }

    /**
     * Map legacy theme row labels to the new option keys.
     *
     * @return array<string, string>
     */
    public static function optionKeyByLabel(): array
    {
        return array_flip(self::OPTION_LABELS);
    }

    public static function formatLabel(string $value): string
    {
        return ucwords(str_replace(['-', '_'], ' ', $value));
    }
}
