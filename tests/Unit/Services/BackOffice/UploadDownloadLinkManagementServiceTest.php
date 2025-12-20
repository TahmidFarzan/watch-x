<?php

namespace Tests\Unit\Services\BackOffice;

use App\Http\Requests\UploadDownloadLinkRequest;
use App\Models\Upload;
use App\Models\UploadCategory;
use App\Models\UploadDownloadLink;
use App\Models\UploadDownloadResolution;
use App\Models\User;
use App\Services\BackOffice\UploadDownloadLinkManagementService;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class UploadDownloadLinkManagementServiceTest extends TestCase
{
    use DatabaseMigrations;

    protected UploadDownloadLinkManagementService $uploadDownloadLinkManagementService;
    protected User $administrator;
    protected Upload $upload;
    protected UploadCategory $uploadCategory;
    protected UploadDownloadResolution $uploadDownloadResolution;

    protected function setUp(): void
    {
        parent::setUp();

        Log::spy();

        $this->uploadDownloadLinkManagementService = app(UploadDownloadLinkManagementService::class);

        $this->administrator = User::factory()->create([
            'name'             => 'Testcase Administrator',
            'email'            => 'menu.admin@test.com',
            'is_administrator' => true,
            'is_default'       => false,
        ]);

        $this->actingAs($this->administrator);

        $this->uploadCategory = $this->createUploadCategory();
        $this->uploadDownloadResolution = $this->createUploadDownloadResolution();
        $this->upload = $this->createUpload();
    }

    /* -------------------------------------------------
    | TESTS
    |-------------------------------------------------*/

    public function test_creates_new_upload_download_link_instance(): void
    {
        $uploadDownloadLink = $this->uploadDownloadLinkManagementService->new();

        $this->assertInstanceOf(UploadDownloadLink::class, $uploadDownloadLink);
    }

    public function test_finds_upload_download_link_by_slug(): void
    {
        $uploadDownloadLink = $this->createUploadDownloadLink();

        $found = $this->uploadDownloadLinkManagementService->findBySlug($this->upload, $uploadDownloadLink->slug);

        $this->assertSame($uploadDownloadLink->id, $found->id);
    }

    public function test_loads_upload_download_link_relations(): void
    {
        $uploadDownloadLink = $this->createUploadDownloadLink();

        $loaded = $this->uploadDownloadLinkManagementService->loadRelations($uploadDownloadLink);

        $this->assertTrue($loaded->relationLoaded('upload'));
        $this->assertTrue($loaded->relationLoaded('createdBy'));
        $this->assertTrue($loaded->relationLoaded('uploadDownloadResolution'));
        $this->assertTrue($loaded->relationLoaded('activities'));
    }

    public function test_search_upload_download_links(): void
    {
        $this->createUploadDownloadLinks(3);

        $request = new Request(['per_page' => 10]);

        $result = $this->uploadDownloadLinkManagementService->search($request, $this->upload);

        $this->assertGreaterThanOrEqual(3, $result->total());
    }

    public function test_creates_upload_download_link_successfully(): void
    {
        $request = UploadDownloadLinkRequest::create('/', 'POST', [
            'name'                          => 'Google Drive',
            'url'                           => 'https://drive.google.com/file',
            'is_direct_url'                 => true,
            'upload_id'                     => $this->upload->id,
            'upload_download_resolution_id' => $this->uploadDownloadResolution->id,
        ]);

        $uploadDownloadLink = new UploadDownloadLink();

        $result = $this->uploadDownloadLinkManagementService->save($request, $this->upload, $uploadDownloadLink);

        $this->assertSame('success', $result['status']);

        $this->assertDatabaseHas($uploadDownloadLink->getTable(), [
            'name'          => 'Google Drive',
            'upload_id'     => $this->upload->id,
            'created_by_id' => $this->administrator->id,
        ]);
    }

    public function test_updates_upload_download_link_successfully(): void
    {
        $uploadDownloadLink = $this->createUploadDownloadLink([
            'name' => 'Old Link',
        ]);

        $request = UploadDownloadLinkRequest::create('/', 'POST', [
            'name'                          => 'New Link',
            'url'                           => 'https://example.com',
            'is_direct_url'                 => false,
            'upload_id'                     => $this->upload->id,
            'upload_download_resolution_id' => $this->uploadDownloadResolution->id,
        ]);

        $result = $this->uploadDownloadLinkManagementService->save($request, $this->upload, $uploadDownloadLink);

        $this->assertSame('success', $result['status']);

        $this->assertDatabaseHas($uploadDownloadLink->getTable(), [
            'id'   => $uploadDownloadLink->id,
            'name' => 'New Link',
        ]);
    }

    public function test_deletes_upload_download_link_successfully(): void
    {
        $uploadDownloadLink = $this->createUploadDownloadLink();

        $result = $this->uploadDownloadLinkManagementService->delete($uploadDownloadLink);

        $this->assertSame('success', $result['status']);

        $this->assertDatabaseMissing($uploadDownloadLink->getTable(), [
            'id' => $uploadDownloadLink->id,
        ]);
    }

    /* -------------------------------------------------
    | HELPERS
    |-------------------------------------------------*/

    private function createUploadCategory(array $attributes = []): UploadCategory
    {
        return UploadCategory::factory()->create(
            array_merge(['is_active' => true], $attributes)
        );
    }

    private function createUploadDownloadResolution(array $attributes = []): UploadDownloadResolution
    {
        return UploadDownloadResolution::factory()->create($attributes);
    }

    private function createUpload(array $attributes = []): Upload
    {
        return Upload::factory()->create(
            array_merge([
                'upload_category_id' => $this->uploadCategory->id,
                'is_active'          => true,
            ], $attributes)
        );
    }

    private function createUploadDownloadLink(array $attributes = []): UploadDownloadLink
    {
        return UploadDownloadLink::factory()->create(
            array_merge([
                'upload_id'                     => $this->upload->id,
                'upload_download_resolution_id' => $this->uploadDownloadResolution->id,
            ], $attributes)
        );
    }

    private function createUploadDownloadLinks(int $count = 3, array $attributes = []): void
    {
        UploadDownloadLink::factory()
            ->count($count)
            ->create(
                array_merge([
                    'upload_id'                     => $this->upload->id,
                    'upload_download_resolution_id' => $this->uploadDownloadResolution->id,
                ], $attributes)
            );
    }
}
