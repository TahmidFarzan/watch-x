<?php

namespace Tests\Feature\Controllers\BackOffice;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Concerns\InteractsWithFeatureTestCase;
use Tests\TestCase;

class ActivityLogManagementControllerFeatureTest extends TestCase
{
    use RefreshDatabase, InteractsWithFeatureTestCase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAsAdmin();
    }

    /*
    |--------------------------------------------------------------------------
    | Activity Logs
    |--------------------------------------------------------------------------
    */

    public function test_activity_log_index_loads()
    {
        $this->factoryCreateActivityLogs(5);

        $this->get(route('back-office.activity-logs.index'))
            ->assertOk()
            ->assertInertia(fn ($page) =>
                $page->component('back-office/activity-logs/Index')
                    ->has('activityLogs')
                    ->where('showSubjectType', true)
            );
    }

    public function test_activity_log_index_for_model_loads()
    {
        $newUser = new User();

        $activityLog = ActivityLog::where("subject_type", $newUser->getMorphClass())->whereNotNull('subject_id')->first();

        $this->get(route(
            'back-office.activity-logs.show-all',
            [
                'modelSlug'  => $activityLog->subject_type,
                'recordSlug' => $activityLog?->subject?->slug,
            ]
        ))
            ->assertOk()
            ->assertInertia(fn ($page) =>
                $page->component('back-office/activity-logs/Index')
                    ->has('activityLogs')
                    ->where('showSubjectType', false)
            );
    }

    public function test_activity_log_details_page_loads()
    {
        $activityLog = $this->factoryCreateActivityLogs(1)->first();

        $this->get(route(
            'back-office.activity-logs.details',
            ['slug' => $activityLog->slug]
        ))
            ->assertOk()
            ->assertInertia(fn ($page) =>
                $page->component('back-office/activity-logs/Details')
                    ->where('activityLog.slug', $activityLog->slug)
            );
    }

    public function test_activity_log_delete_action()
    {
        $activityLog = $this->factoryCreateActivityLogs(1)->first();

        $this->delete(route(
            'back-office.activity-logs.delete',
            ['slug' => $activityLog->slug]
        ))
            ->assertRedirect(route('back-office.activity-logs.index'));
    }

    /*
    |--------------------------------------------------------------------------
    | Factory Helpers
    |--------------------------------------------------------------------------
    */

    private function factoryCreateActivityLogs(int $count = 5)
    {
        return ActivityLog::factory()->count($count)->create();
    }
}
