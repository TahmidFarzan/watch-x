<?php

namespace Tests\Feature\Controllers\BackOffice;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Spatie\Activitylog\Models\Activity;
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
        $subject = User::factory()->create();
        $activityLog = $this->createActivityLog($subject);

        $this->get(route(
            'back-office.activity-logs.show-all',
            [
                'modelType' => 'user',
                'recordId'  => $subject->id,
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
            ['id' => $activityLog->id]
        ))
            ->assertOk()
            ->assertInertia(fn ($page) =>
                $page->component('back-office/activity-logs/Details')
                    ->where('activityLog.id', $activityLog->id)
            );
    }

    public function test_activity_log_delete_action()
    {
        $activityLog = $this->factoryCreateActivityLogs(1)->first();

        $this->delete(route(
            'back-office.activity-logs.delete',
            ['id' => $activityLog->id]
        ))
            ->assertRedirect(route('back-office.activity-logs.index'));
    }

    /*
    |--------------------------------------------------------------------------
    | Factory Helpers
    |--------------------------------------------------------------------------
    */

    private function factoryCreateActivityLogs(int $count = 5): Collection
    {
        return collect(range(1, $count))->map(fn () => $this->createActivityLog());
    }

    private function createActivityLog(?User $subject = null): Activity
    {
        $logger = activity()
            ->causedBy(auth()->user())
            ->event('created');

        if ($subject !== null) {
            $logger->performedOn($subject);
        }

        return $logger->log('Test activity log');
    }
}
