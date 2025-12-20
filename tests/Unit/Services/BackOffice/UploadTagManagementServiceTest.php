<?php

namespace Tests\Unit\Services\BackOffice;

use App\Http\Requests\UploadTagRequest;
use App\Models\UploadTag;
use App\Models\User;
use App\Services\BackOffice\UploadTagManagementService;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class UploadTagManagementServiceTest extends TestCase
{
    use DatabaseMigrations;

    protected UploadTagManagementService $uploadTagManagementService;
    protected User $administrator;

    protected function setUp(): void
    {
        parent::setUp();

        Log::spy();

        $this->uploadTagManagementService = app(UploadTagManagementService::class);

        $this->administrator = User::factory()->create([
            'is_administrator' => true,
        ]);

        $this->actingAs($this->administrator);
    }

    /* -------------------------------------------------
    | TESTS
    |-------------------------------------------------*/

    public function test_creates_new_upload_tag_instance(): void
    {
        $uploadTag = $this->uploadTagManagementService->new();

        $this->assertInstanceOf(UploadTag::class, $uploadTag);
    }

    public function test_finds_upload_tag_by_slug(): void
    {
        $uploadTag = $this->createUploadTag();

        $found = $this->uploadTagManagementService
            ->findBySlug($uploadTag->slug);

        $this->assertSame($uploadTag->id, $found->id);
    }

    public function test_loads_upload_tag_relations(): void
    {
        $uploadTag = $this->createUploadTag();

        $loaded = $this->uploadTagManagementService
            ->loadRelations($uploadTag);

        $this->assertTrue($loaded->relationLoaded('createdBy'));
        $this->assertTrue($loaded->relationLoaded('activities'));
    }

    public function test_search_upload_tags(): void
    {
        $this->createUploadTags(3);

        $request = new Request(['per_page' => 10]);

        $result = $this->uploadTagManagementService->search($request);

        $this->assertGreaterThanOrEqual(3, $result->total());
    }

    public function test_creates_upload_tag_successfully(): void
    {
        $request = UploadTagRequest::create('/', 'POST', [
            'name'        => 'Action',
            'is_active'   => true,
            'brief'       => 'Action brief',
            'description' => 'Action description',
        ]);

        $uploadTag = new UploadTag();

        $result = $this->uploadTagManagementService->save($request, $uploadTag);

        $this->assertSame('success', $result['status']);

        $this->assertDatabaseHas($uploadTag->getTable(), [
            'name'          => 'Action',
            'created_by_id' => $this->administrator->id,
        ]);
    }

    public function test_updates_upload_tag_successfully(): void
    {
        $uploadTag = $this->createUploadTag([
            'name' => 'Old Tag',
        ]);

        $request = UploadTagRequest::create('/', 'POST', [
            'name'      => 'New Tag',
            'is_active' => false,
        ]);

        $result = $this->uploadTagManagementService->save($request, $uploadTag);

        $this->assertSame('success', $result['status']);

        $this->assertDatabaseHas($uploadTag->getTable(), [
            'id'   => $uploadTag->id,
            'name' => 'New Tag',
        ]);
    }

    public function test_activates_upload_tag_successfully(): void
    {
        $uploadTag = $this->createUploadTag([
            'is_active' => false,
        ]);

        $result = $this->uploadTagManagementService->active($uploadTag);

        $this->assertSame('success', $result['status']);

        $this->assertDatabaseHas($uploadTag->getTable(), [
            'id'        => $uploadTag->id,
            'is_active' => true,
        ]);
    }

    public function test_inactivates_upload_tag_successfully(): void
    {
        $uploadTag = $this->createUploadTag([
            'is_active' => true,
        ]);

        $result = $this->uploadTagManagementService->inactive($uploadTag);

        $this->assertSame('success', $result['status']);

        $this->assertDatabaseHas($uploadTag->getTable(), [
            'id'        => $uploadTag->id,
            'is_active' => false,
        ]);
    }

    public function test_deletes_upload_tag_successfully(): void
    {
        $uploadTag = $this->createUploadTag();

        $result = $this->uploadTagManagementService->delete($uploadTag);

        $this->assertSame('success', $result['status']);

        $this->assertDatabaseMissing($uploadTag->getTable(), [
            'id' => $uploadTag->id,
        ]);
    }

    /* -------------------------------------------------
    | HELPERS
    |-------------------------------------------------*/

    private function createUploadTag(array $attributes = []): UploadTag
    {
        return UploadTag::factory()->create($attributes);
    }

    private function createUploadTags(int $count = 3, array $attributes = []): void
    {
        UploadTag::factory()
            ->count($count)
            ->create($attributes);
    }
}
