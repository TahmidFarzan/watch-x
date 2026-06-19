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
            );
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
