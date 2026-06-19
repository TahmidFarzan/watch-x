<?php
namespace Tests\Unit\Services\BackOffice;

use App\Services\BackOffice\ActivityLogService;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Spatie\Activitylog\Models\Activity;
use Tests\Unit\Concerns\InteractsWithUnitTestCase;
use Tests\TestCase;

class ActivityLogServiceTest extends TestCase
{
    use DatabaseMigrations, InteractsWithUnitTestCase;

    protected ActivityLogService $activityLogService;

    protected function setUp(): void
    {
        parent::setUp();

        Log::spy();

        $this->actingAsAdmin();

        $this->activityLogService = app(ActivityLogService::class);
    }

    /* -------------------------------------------------
    | TESTS
    |-------------------------------------------------*/

    public function test_finds_activity_log_by_id(): void
    {
        $activityLog = $this->createActivityLog();

        $found = $this->activityLogService->findById($activityLog->id);

        $this->assertSame($activityLog->id, $found->id);
    }

    public function test_loads_activity_log_relations(): void
    {
        $activityLog = $this->createActivityLog();

        $loaded = $this->activityLogService->loadRelations($activityLog);

        $this->assertTrue($loaded->relationLoaded('causer'));
        $this->assertTrue($loaded->relationLoaded('subject'));
    }

    public function test_searches_activity_logs_with_filters(): void
    {
        $this->createActivityLogs(3, [
            'event' => 'created',
        ]);

        $request = new Request([
            'event'    => 'created',
            'per_page' => 10,
        ]);

        $result = $this->activityLogService->search(null, null, $request);

        $this->assertGreaterThanOrEqual(3, $result->total());
    }

    public function test_deletes_activity_log_successfully(): void
    {
        $activityLog = $this->createActivityLog();

        $response = $this->activityLogService->delete($activityLog);

        $this->assertSame('success', $response['status']);

        $this->assertDatabaseMissing($activityLog->getTable(), [
            'id' => $activityLog->id,
        ]);
    }

    /* -------------------------------------------------
    | HELPERS
    |-------------------------------------------------*/

    private function createActivityLog(array $attributes = []): Activity
    {
        return Activity::query()->create(array_merge([
            'log_name'    => 'default',
            'description' => 'Test activity log',
            'event'       => 'created',
        ], $attributes));
    }

    private function createActivityLogs(int $count = 3, array $attributes = []): void
    {
        foreach (range(1, $count) as $index) {
            $this->createActivityLog($attributes);
        }
    }
}
