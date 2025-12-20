<?php

namespace Tests\Unit\Services\BackOffice;

use App\Http\Requests\UploadDownloadResolutionRequest;
use App\Models\UploadDownloadResolution;
use App\Models\User;
use App\Services\BackOffice\UploadDownloadResolutionManagementService;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class UploadDownloadResolutionManagementServiceTest extends TestCase
{
    use DatabaseMigrations;

    protected UploadDownloadResolutionManagementService $uploadDownloadResolutionManagementService;
    protected User $administrator;

    protected function setUp(): void
    {
        parent::setUp();

        Log::spy();

        $this->uploadDownloadResolutionManagementService = app(UploadDownloadResolutionManagementService::class);

        $this->administrator = User::factory()->create([
            'is_administrator' => true,
        ]);

        $this->actingAs($this->administrator);
    }

    /* -------------------------------------------------
    | TESTS
    |-------------------------------------------------*/

    public function test_creates_new_upload_download_resolution_instance(): void
    {
        $uploadDownloadResolution = $this->uploadDownloadResolutionManagementService->new();

        $this->assertInstanceOf(UploadDownloadResolution::class, $uploadDownloadResolution);
    }

    public function test_finds_upload_download_resolution_by_slug(): void
    {
        $uploadDownloadResolution = $this->createUploadDownloadResolution();

        $found = $this->uploadDownloadResolutionManagementService
            ->findBySlug($uploadDownloadResolution->slug);

        $this->assertSame($uploadDownloadResolution->id, $found->id);
    }

    public function test_loads_upload_download_resolution_relations(): void
    {
        $uploadDownloadResolution = $this->createUploadDownloadResolution();

        $loaded = $this->uploadDownloadResolutionManagementService
            ->loadRelations($uploadDownloadResolution);

        $this->assertTrue($loaded->relationLoaded('createdBy'));
        $this->assertTrue($loaded->relationLoaded('activities'));
    }

    public function test_search_upload_download_resolutions(): void
    {
        $this->createUploadDownloadResolutions(3);

        $request = new Request(['per_page' => 10]);

        $result = $this->uploadDownloadResolutionManagementService->search($request);

        $this->assertGreaterThanOrEqual(3, $result->total());
    }

    public function test_creates_upload_download_resolution_successfully(): void
    {
        $request = UploadDownloadResolutionRequest::create('/', 'POST', [
            'name'  => '1080p',
            'brief' => 'Full HD Resolution',
        ]);

        $uploadDownloadResolution = new UploadDownloadResolution();

        $result = $this->uploadDownloadResolutionManagementService->save($request, $uploadDownloadResolution);

        $this->assertSame('success', $result['status']);

        $this->assertDatabaseHas($uploadDownloadResolution->getTable(), [
            'name'          => '1080p',
            'created_by_id' => $this->administrator->id,
        ]);
    }

    public function test_updates_upload_download_resolution_successfully(): void
    {
        $uploadDownloadResolution = $this->createUploadDownloadResolution([
            'name' => '720p',
        ]);

        $request = UploadDownloadResolutionRequest::create('/', 'POST', [
            'name'  => '1440p',
            'brief' => 'QHD Resolution',
        ]);

        $result = $this->uploadDownloadResolutionManagementService->save($request, $uploadDownloadResolution);

        $this->assertSame('success', $result['status']);

        $this->assertDatabaseHas($uploadDownloadResolution->getTable(), [
            'id'   => $uploadDownloadResolution->id,
            'name' => '1440p',
        ]);
    }

    public function test_deletes_upload_download_resolution_successfully(): void
    {
        $uploadDownloadResolution = $this->createUploadDownloadResolution();

        $result = $this->uploadDownloadResolutionManagementService->delete($uploadDownloadResolution);

        $this->assertSame('success', $result['status']);

        $this->assertDatabaseMissing($uploadDownloadResolution->getTable(), [
            'id' => $uploadDownloadResolution->id,
        ]);
    }

    /* -------------------------------------------------
    | HELPERS
    |-------------------------------------------------*/

    private function createUploadDownloadResolution(array $attributes = []): UploadDownloadResolution
    {
        return UploadDownloadResolution::factory()->create($attributes);
    }

    private function createUploadDownloadResolutions(int $count = 3, array $attributes = []): void
    {
        UploadDownloadResolution::factory()
            ->count($count)
            ->create($attributes);
    }
}
