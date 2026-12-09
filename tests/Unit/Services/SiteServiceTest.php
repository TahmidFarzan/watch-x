<?php

namespace Tests\Unit\Services;

use App\Helpers\SettingHelper;
use App\Models\Setting;
use App\Services\SiteService;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Collection;
use Tests\TestCase;

class SiteServiceTest extends TestCase
{
    use DatabaseMigrations;

    protected SiteService $siteService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->siteService = app(SiteService::class);
    }

    /* -------------------------------------------------
    | TESTS
    |-------------------------------------------------*/

    public function test_themes_returns_flattened_theme_and_google_ads_options(): void
    {
        Setting::updateOrCreate(
            ['name' => SettingHelper::NAME_THEME_SETTING],
            [
                'options' => [
                    [
                        'name'    => SettingHelper::GROUP_MENU,
                        'options' => [
                            SettingHelper::THEME_OPTION_SHOW_TOPBAR_MENU => ['value' => true],
                        ],
                    ],
                    [
                        'name'    => SettingHelper::GROUP_SOCIAL_LINK,
                        'options' => [
                            SettingHelper::THEME_OPTION_FB_SOCIAL_LINK => ['value' => 'https://facebook.com/watch-x'],
                        ],
                    ],
                ],
            ]
        );

        Setting::updateOrCreate(
            ['name' => SettingHelper::NAME_GOOGLE_ADS_SETTING],
            [
                'options' => [
                    SettingHelper::GOOGLE_ADS_OPTION_SHOW_GOOGLE_AD => ['value' => true],
                    SettingHelper::GOOGLE_ADS_OPTION_GOOGLE_ADSENCE_CLIENT_ID => ['value' => 'ca-pub-1234567890123456'],
                ],
            ]
        );

        $themes = $this->siteService->themes();

        $this->assertInstanceOf(Collection::class, $themes);

        $topbarMenu = $themes->firstWhere('key', SettingHelper::THEME_OPTION_SHOW_TOPBAR_MENU);
        $facebook = $themes->firstWhere('key', SettingHelper::THEME_OPTION_FB_SOCIAL_LINK);
        $googleAd = $themes->firstWhere('key', SettingHelper::GOOGLE_ADS_OPTION_SHOW_GOOGLE_AD);

        $this->assertSame('Menu', $topbarMenu['group']);
        $this->assertSame('Social Link', $facebook['group']);
        $this->assertSame('App', $googleAd['group']);
        $this->assertTrue($googleAd['value']);
    }

    public function test_themes_creates_default_settings_when_missing(): void
    {
        Setting::query()->delete();

        $themes = $this->siteService->themes();

        $this->assertCount(10, $themes);
        $this->assertSame(2, Setting::count());
        $this->assertDatabaseHas('settings', ['name' => SettingHelper::NAME_THEME_SETTING]);
        $this->assertDatabaseHas('settings', ['name' => SettingHelper::NAME_GOOGLE_ADS_SETTING]);
    }

    public function test_google_ads_setting_returns_google_ads_setting_record(): void
    {
        $setting = $this->siteService->googleAdsSetting();

        $this->assertSame(SettingHelper::NAME_GOOGLE_ADS_SETTING, $setting->name);
        $this->assertArrayHasKey(
            SettingHelper::GOOGLE_ADS_OPTION_GOOGLE_ADSENCE_CLIENT_ID,
            $setting->options
        );
    }
}
