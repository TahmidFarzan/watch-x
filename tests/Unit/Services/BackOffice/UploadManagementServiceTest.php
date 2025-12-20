<?php
namespace Tests\Unit\Services\BackOffice;

use App\Http\Requests\UploadRequest;
use App\Models\Upload;
use App\Models\UploadCategory;
use App\Models\UploadTag;
use App\Models\User;
use App\Services\BackOffice\UploadManagementService;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class UploadManagementServiceTest extends TestCase
{
    use DatabaseMigrations;

    protected UploadManagementService $uploadManagementService;
    protected User $administrator;
    protected UploadCategory $uploadCategory;
    protected $uploadTags;

    protected function setUp(): void
    {
        parent::setUp();

        Log::spy();

        $this->uploadManagementService = app(UploadManagementService::class);

        $this->administrator = User::factory()->create([
            'is_administrator' => true,
        ]);

        $this->actingAs($this->administrator);

        $this->uploadCategory = UploadCategory::factory()->create();
        UploadTag::factory(5)->create(['is_active' => true]);
        $this->uploadTags = UploadTag::get();
    }

    public function test_creates_new_upload_instance(): void
    {
        $upload = $this->uploadManagementService->new();

        $this->assertInstanceOf(Upload::class, $upload);
    }

    public function test_finds_upload_by_slug(): void
    {
        $upload = Upload::factory()->create();

        $found = $this->uploadManagementService
            ->findBySlug($upload->slug);

        $this->assertEquals($upload->id, $found->id);
    }

    public function test_loads_upload_relations(): void
    {
        $upload = Upload::factory()->create([
            'upload_category_id' => $this->uploadCategory->id,
        ]);

        $loaded = $this->uploadManagementService->loadRelations($upload);

        $this->assertTrue($loaded->relationLoaded('uploadTags'));
        $this->assertTrue($loaded->relationLoaded('uploadCategory'));
        $this->assertTrue($loaded->relationLoaded('createdBy'));
        $this->assertTrue($loaded->relationLoaded('activities'));
        $this->assertTrue($loaded->relationLoaded('uploadDownloadLinks'));
    }

    public function test_search_uploads(): void
    {
        Upload::factory()->count(3)->create([
            'upload_category_id' => $this->uploadCategory->id,
        ]);

        $request = new Request(['per_page' => 10]);

        $result = $this->uploadManagementService
            ->search($request);

        $this->assertGreaterThanOrEqual(3, $result->total());
    }

    public function test_creates_upload_successfully(): void
    {
        $uploadTagIds= [];
        foreach($this->uploadTags as $uploadTag){
            $uploadTagIds[] = $uploadTag->id;
        }
        $request = UploadRequest::create('/', 'POST', [
            'name'               => 'Test Upload',
            'is_active'          => true,
            'is_trending'        => false,
            'brief'              => 'Brief',
            'description'        => 'Description',
            'upload_category_id' => $this->uploadCategory->id,
            'upload_tag_ids'     => $uploadTagIds,
        ]);

        $upload = new Upload();

        $result = $this->uploadManagementService->save($request, $upload);

        $this->assertEquals('success', $result['status']);

        $this->assertDatabaseHas('uploads', [
            'name'               => 'Test Upload',
            'upload_category_id' => $this->uploadCategory->id,
            'created_by_id'      => $this->administrator->id,
        ]);
    }

    public function test_updates_upload_successfully(): void
    {
        $upload = Upload::factory()->create([
            'name'               => 'Old Upload',
            'upload_category_id' => $this->uploadCategory->id,
        ]);

        $uploadTagIds= [];
        foreach($this->uploadTags as $uploadTag){
            $uploadTagIds[] = $uploadTag->id;
        }

        $request = UploadRequest::create('/', 'POST', [
            'name'               => 'Updated Upload',
            'is_active'          => false,
            'upload_category_id' => $this->uploadCategory->id,
            'upload_tag_ids'     => $uploadTagIds,
        ]);

        $result = $this->uploadManagementService->save($request, $upload);

        $this->assertEquals('success', $result['status']);

        $this->assertDatabaseHas('uploads', [
            'id'   => $upload->id,
            'name' => 'Updated Upload',
        ]);
    }

    public function test_activates_upload_successfully(): void
    {
        $upload = Upload::factory()->create([
            'is_active' => false,
        ]);

        $result = $this->uploadManagementService->activate($upload);

        $this->assertEquals('success', $result['status']);

        $this->assertDatabaseHas('uploads', [
            'id'        => $upload->id,
            'is_active' => true,
        ]);
    }

    public function test_deactivates_upload_successfully(): void
    {
        $upload = Upload::factory()->create([
            'is_active' => true,
        ]);

        $result = $this->uploadManagementService->deactivate($upload);

        $this->assertEquals('success', $result['status']);

        $this->assertDatabaseHas('uploads', [
            'id'        => $upload->id,
            'is_active' => false,
        ]);
    }

    public function test_deletes_upload_successfully(): void
    {
        $upload = Upload::factory()->create();

        $result = $this->uploadManagementService->delete($upload);

        $this->assertEquals('success', $result['status']);

        $this->assertDatabaseMissing('uploads', [
            'id' => $upload->id,
        ]);
    }
}
