<?php

namespace Tests\Unit\Services\BackOffice;

use App\Services\BackOffice\SettingManagementService;
use App\Helpers\ArtisanCommandHelper;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Mockery;
use Tests\TestCase;

class SettingManagementServiceTest extends TestCase
{
    use DatabaseMigrations;

    protected SettingManagementService $settingManagementService;

    protected function setUp(): void
    {
        parent::setUp();

        Log::spy();
        Storage::fake();

        $this->settingManagementService = app(SettingManagementService::class);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_queue_start_success(): void
    {
        Mockery::mock('alias:' . ArtisanCommandHelper::class)
            ->shouldReceive('queueWorkStartCMD')
            ->once();

        $result = $this->settingManagementService->queueStart();

        $this->assertEquals('success', $result['status']);
    }

    public function test_queue_restart_success(): void
    {
        Mockery::mock('alias:' . ArtisanCommandHelper::class)
            ->shouldReceive('queueWorkReStartCMD')
            ->once();

        $result = $this->settingManagementService->queueRestart();

        $this->assertEquals('success', $result['status']);
    }

    public function test_queue_clear_success(): void
    {
        Mockery::mock('alias:' . ArtisanCommandHelper::class)
            ->shouldReceive('queueClearCMD')
            ->once();

        $result = $this->settingManagementService->queueClear();

        $this->assertEquals('success', $result['status']);
    }

    public function test_queue_flush_success(): void
    {
        Mockery::mock('alias:' . ArtisanCommandHelper::class)
            ->shouldReceive('queueFlushCMD')
            ->once();

        $result = $this->settingManagementService->queueFlush();

        $this->assertEquals('success', $result['status']);
    }

    public function test_queue_monitor_purge_success(): void
    {
        Mockery::mock('alias:' . ArtisanCommandHelper::class)
            ->shouldReceive('queueMonitorPurgeCMD')
            ->once();

        $result = $this->settingManagementService->queueMonitorPurge();

        $this->assertEquals('success', $result['status']);
    }

    public function test_queue_monitor_stale_success(): void
    {
        Mockery::mock('alias:' . ArtisanCommandHelper::class)
            ->shouldReceive('queueMonitorStaleCMD')
            ->once();

        $result = $this->settingManagementService->queueMonitorStale();

        $this->assertEquals('success', $result['status']);
    }


    public function test_schedule_start_success(): void
    {
        Mockery::mock('alias:' . ArtisanCommandHelper::class)
            ->shouldReceive('scheduleWorkCMD')
            ->once();

        $result = $this->settingManagementService->scheduleStart();

        $this->assertEquals('success', $result['status']);
    }

    public function test_schedule_stop_success(): void
    {
        Mockery::mock('alias:' . ArtisanCommandHelper::class)
            ->shouldReceive('scheduleInterruptCMD')
            ->once();

        $result = $this->settingManagementService->scheduleStop();

        $this->assertEquals('success', $result['status']);
    }

    public function test_save_ads_txt_success(): void
    {
        $request = new Request([
            'ads_txt' => 'google.com, pub-0000000000000000, DIRECT'
        ]);

        $result = $this->settingManagementService->saveAdsTxt($request);

        $this->assertEquals('success', $result['status']);

        Storage::assertExists('public/ads.txt');
        $this->assertEquals(
            'google.com, pub-0000000000000000, DIRECT',
            Storage::get('public/ads.txt')
        );
    }

    public function test_get_ads_txt_returns_empty_string_when_missing(): void
    {
        $content = $this->settingManagementService->getAdsTxt();

        $this->assertEquals('', $content);
    }

    public function test_save_robots_txt_success(): void
    {
        $request = new Request([
            'robots_txt' => "User-agent: *\nDisallow:"
        ]);

        $result = $this->settingManagementService->saveRobotsTxt($request);

        $this->assertEquals('success', $result['status']);

        Storage::assertExists('public/robots.txt');
        $this->assertEquals(
            "User-agent: *\nDisallow:",
            Storage::get('public/robots.txt')
        );
    }

    public function test_get_robots_txt_returns_empty_string_when_missing(): void
    {
        $content = $this->settingManagementService->getRobotsTxt();

        $this->assertEquals('', $content);
    }
}
