<?php
namespace App\Helpers;

class SettingHelper
{
    public const NAME_THEME_SETTING = 'Theme Setting';
    public const NAME_GOOGLE_SEO_SETTING = 'Google SEO Setting';
    public const NAME_GOOGLE_AD_SETTING = 'Google Ad Setting';

    public const THEME_OPTION_GROUP_TOPBAR_FOOTER_MENU = 'topbar-footer-menu';
    public const THEME_OPTION_GROUP_SOCIAL_LINK = 'social-link';

    public const THEME_OPTION_INPUT_SHOW_TOPBAR_MENU = 'show_topbar_menu';
    public const THEME_OPTION_INPUT_SHOW_FOOTER_MENU = 'show_footer_menu';

    public const THEME_OPTION_INPUT_FB_SOCIAL_LINK = 'fb_social_link';
    public const THEME_OPTION_INPUT_YOUTUBE_SOCIAL_LINK = 'youtube_social_link';

    public const GOOGLE_SEO_OPTION_INPUT_GOOGLE_SEARCH_CONSOLE_HEADER = 'google_search_console_header';
    public const GOOGLE_SEO_OPTION_INPUT_GOOGLE_ANALYTIC_HEADER = 'google_analytic_header';
    public const GOOGLE_SEO_OPTION_INPUT_GOOGLE_TAG_MANAGER_HEADER = 'google_tag_manager_header';
    public const GOOGLE_SEO_OPTION_INPUT_GOOGLE_TAG_MANAGER_BODY = 'google_tag_manager_body';

    public const GOOGLE_AD_OPTION_INPUT_GOOGLE_AD_ENABLE = 'google_ad_enable';
    public const GOOGLE_AD_OPTION_INPUT_GOOGLE_ADSENCE_CLIENT_ID = 'google_adsence_client_id';

    public static function themeOptions(): array
    {
        return [
            self::THEME_OPTION_GROUP_TOPBAR_FOOTER_MENU => [
                self::THEME_OPTION_INPUT_SHOW_TOPBAR_MENU => true,
                self::THEME_OPTION_INPUT_SHOW_FOOTER_MENU => true,
            ],

            self::THEME_OPTION_GROUP_SOCIAL_LINK => [
                self::THEME_OPTION_INPUT_FB_SOCIAL_LINK => 'https://facebook.com',
                self::THEME_OPTION_INPUT_YOUTUBE_SOCIAL_LINK => 'https://youtube.com',
            ],
        ];
    }

    public static function googleSEOOptions(): array
    {
        return [
            self::GOOGLE_SEO_OPTION_INPUT_GOOGLE_SEARCH_CONSOLE_HEADER => null,
            self::GOOGLE_SEO_OPTION_INPUT_GOOGLE_ANALYTIC_HEADER => null,
            self::GOOGLE_SEO_OPTION_INPUT_GOOGLE_TAG_MANAGER_HEADER => null,
            self::GOOGLE_SEO_OPTION_INPUT_GOOGLE_TAG_MANAGER_BODY => null,
        ];
    }

    public static function googleADOptions(): array
    {
        return [
            self::GOOGLE_AD_OPTION_INPUT_GOOGLE_AD_ENABLE => false,
            self::GOOGLE_AD_OPTION_INPUT_GOOGLE_ADSENCE_CLIENT_ID => config('util.google-ad.test_client_id', null),
        ];
    }
}