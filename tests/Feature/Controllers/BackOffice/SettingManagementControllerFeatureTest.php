<?php

namespace Tests\Feature\Controllers\BackOffice;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Concerns\InteractsWithFeatureTestCase;
use Tests\TestCase;

class SettingManagementControllerFeatureTest extends TestCase
{
    use RefreshDatabase, InteractsWithFeatureTestCase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAsAdmin();
    }

    /*
    |--------------------------------------------------------------------------
    | Settings Dashboard
    |--------------------------------------------------------------------------
    */

    public function test_settings_index_loads()
    {
        $this->get(route('back-office.settings.index'))
            ->assertOk()
            ->assertInertia(fn ($page) =>
                $page->component('back-office/settings/Index')
                    ->where('themeSetting.name', 'Theme Setting')
                    ->where('googleAdsSetting.name', 'Google Ads Setting')
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Theme Setting
    |--------------------------------------------------------------------------
    */

    public function test_theme_setting_edit_loads()
    {
        $this->get(route('back-office.settings.theme.edit'))
            ->assertOk()
            ->assertInertia(fn ($page) =>
                $page->component('back-office/settings/ThemeEdit')
                    ->has('setting')
                    ->where('setting.name', 'Theme Setting')
            );
    }

    public function test_theme_setting_can_be_saved()
    {
        $this->post(route('back-office.settings.theme.save'), [
            'show_topbar_menu' => 0,
            'show_footer_menu' => 1,
            'fb_social_link' => 'https://facebook.com/watch-x',
            'youtube_social_link' => 'https://youtube.com/@watch-x',
        ])->assertRedirect(route('back-office.settings.index'));

        $setting = \App\Models\Setting::where('name', 'Theme Setting')->firstOrFail();
        $options = collect($setting->options);

        $menu = $options->firstWhere('name', 'menu');
        $social = $options->firstWhere('name', 'social-link');

        $this->assertFalse($menu['options']['show-topbar-menu']['value']);
        $this->assertTrue($menu['options']['show-footer-menu']['value']);
        $this->assertSame('https://facebook.com/watch-x', $social['options']['fb-social-link']['value']);
        $this->assertSame('https://youtube.com/@watch-x', $social['options']['youtube-social-link']['value']);
    }

    /*
    |--------------------------------------------------------------------------
    | Google Ads Setting
    |--------------------------------------------------------------------------
    */

    public function test_google_ads_setting_edit_loads()
    {
        $this->get(route('back-office.settings.google-ads.edit'))
            ->assertOk()
            ->assertInertia(fn ($page) =>
                $page->component('back-office/settings/GoogleAdsEdit')
                    ->has('setting')
                    ->where('setting.name', 'Google Ads Setting')
            );
    }

    public function test_google_ads_setting_can_be_saved()
    {
        $this->post(route('back-office.settings.google-ads.save'), [
            'show_google_ad' => 1,
            'google_search_console_header' => '<meta name="google-site-verification" content="test" />',
            'google_analytic_header' => '<script>window.analytics = true;</script>',
            'google_tag_manager_header' => '<script>window.tagManagerHeader = true;</script>',
            'google_tag_manager_body' => '<noscript>tag manager body</noscript>',
            'google_adsence_client_id' => 'ca-pub-1234567890123456',
        ])->assertRedirect(route('back-office.settings.index'));

        $setting = \App\Models\Setting::where('name', 'Google Ads Setting')->firstOrFail();
        $options = $setting->options;

        $this->assertTrue($options['show-google-ad']['value']);
        $this->assertSame('<meta name="google-site-verification" content="test" />', $options['google-search-console-header']['value']);
        $this->assertSame('<script>window.analytics = true;</script>', $options['google-analytic-header']['value']);
        $this->assertSame('<script>window.tagManagerHeader = true;</script>', $options['google-tag-manager-header']['value']);
        $this->assertSame('<noscript>tag manager body</noscript>', $options['google-tag-manager-body']['value']);
        $this->assertSame('ca-pub-1234567890123456', $options['google-adsence-client-id']['value']);
    }

    /*
    |--------------------------------------------------------------------------
    | Robots.txt
    |--------------------------------------------------------------------------
    */

    public function test_robots_txt_edit_and_save()
    {
        $this->get(route('back-office.settings.robots-txt.edit'))
            ->assertOk()
            ->assertInertia(fn ($page) =>
                $page->component('back-office/settings/RobotsTxtEdit')
                    ->has('robotsTxt')
            );

        $this->post(
            route('back-office.settings.robots-txt.save'),
            ['robots_txt' => "User-agent: *\nDisallow:"]
        )->assertRedirect(route('back-office.settings.index'));
    }

    /*
    |--------------------------------------------------------------------------
    | Ads.txt
    |--------------------------------------------------------------------------
    */

    public function test_ads_txt_edit_and_save()
    {
        $this->get(route('back-office.settings.ads-txt.edit'))
            ->assertOk()
            ->assertInertia(fn ($page) =>
                $page->component('back-office/settings/AdsTxtEdit')
                    ->has('adsTxt')
            );

        $this->post(
            route('back-office.settings.ads-txt.save'),
            ['ads_txt' => 'google.com, pub-0000000000000000, DIRECT, f08c47fec0942fa0']
        )->assertRedirect(route('back-office.settings.index'));
    }

    /*
    |--------------------------------------------------------------------------
    | Queue Actions
    |--------------------------------------------------------------------------
    */

    public function test_queue_actions()
    {
        $this->get(route('back-office.settings.queue.start'))
            ->assertRedirect(route('back-office.settings.index'));

        $this->get(route('back-office.settings.queue.restart'))
            ->assertRedirect(route('back-office.settings.index'));

        $this->get(route('back-office.settings.queue.clear'))
            ->assertRedirect(route('back-office.settings.index'));

        $this->get(route('back-office.settings.queue.flush'))
            ->assertRedirect(route('back-office.settings.index'));
    }

    /*
    |--------------------------------------------------------------------------
    | Queue Monitor Actions
    |--------------------------------------------------------------------------
    */

    public function test_queue_monitor_actions()
    {
        $this->get(route('back-office.settings.queue.monitor.stale'))
            ->assertRedirect(route('back-office.settings.index'));

        $this->get(route('back-office.settings.queue.monitor.purge'))
            ->assertRedirect(route('back-office.settings.index'));
    }

    /*
    |--------------------------------------------------------------------------
    | Scheduler Actions
    |--------------------------------------------------------------------------
    */

    public function test_scheduler_actions()
    {
        $this->get(route('back-office.settings.schedule.start'))
            ->assertRedirect(route('back-office.settings.index'));

        $this->get(route('back-office.settings.schedule.stop'))
            ->assertRedirect(route('back-office.settings.index'));
    }
}
