<?php
namespace Tests\Unit\Services\BackOffice;

use App\Models\ActivityLog;
use App\Models\User;
use App\Services\BackOffice\ActivityLogManagementService;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class ActivityLogManagementServiceTest extends TestCase
{
    use DatabaseMigrations;

    protected ActivityLogManagementService $activityLogManagementService;
    protected User $administrator;

    protected function setUp(): void
    {
        parent::setUp();

        Log::spy();

        $this->activityLogManagementService = app(ActivityLogManagementService::class);

        $this->administrator = User::factory()->create([
            'name'             => 'Testcase Test Administrator',
            'email'            => 'testcase.admin@gmail.com',
            'is_administrator' => true,
            'is_default'       => false,
        ]);

        $this->actingAs($this->administrator);
    }

    /* -------------------------------------------------
    | TESTS
    |-------------------------------------------------*/

    public function test_creates_new_activity_log_instance(): void
    {
        $activityLog = $this->activityLogManagementService->new();

        $this->assertInstanceOf(ActivityLog::class, $activityLog);
    }

    public function test_finds_activity_log_by_slug(): void
    {
        $activityLog = $this->createActivityLog();

        $found = $this->activityLogManagementService->findBySlug($activityLog->slug);

        $this->assertSame($activityLog->id, $found->id);
    }

    public function test_loads_activity_log_relations(): void
    {
        $activityLog = $this->createActivityLog();

        $loaded = $this->activityLogManagementService->loadRelations($activityLog);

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

        $result = $this->activityLogManagementService->search(null, null, $request);

        $this->assertGreaterThanOrEqual(3, $result->total());
    }

    public function test_deletes_activity_log_successfully(): void
    {
        $activityLog = $this->createActivityLog();

        $response = $this->activityLogManagementService->delete($activityLog);

        $this->assertSame('success', $response['status']);

        $this->assertDatabaseMissing($activityLog->getTable(), [
            'id' => $activityLog->id,
        ]);
    }

    /* -------------------------------------------------
    | HELPERS
    |-------------------------------------------------*/

    private function createActivityLog(array $attributes = []): ActivityLog
    {
        return ActivityLog::factory()->create($attributes);
    }

    private function createActivityLogs(int $count = 3, array $attributes = []): void
    {
        ActivityLog::factory()->count($count)->create($attributes);
    }
}
