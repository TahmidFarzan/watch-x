<?php

namespace Tests\Unit\Services\BackOffice;

use App\Http\Requests\UploadCategoryRequest;
use App\Models\UploadCategory;
use App\Models\User;
use App\Services\BackOffice\UploadCategoryManagementService;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class UploadCategoryManagementServiceTest extends TestCase
{
    use DatabaseMigrations;

    protected UploadCategoryManagementService $uploadCategoryManagementService;
    protected User $administrator;

    protected function setUp(): void
    {
        parent::setUp();

        Log::spy();

        $this->uploadCategoryManagementService = app(UploadCategoryManagementService::class);

        $this->administrator = User::factory()->create([
            'name'             => 'Testcase Administrator',
            'email'            => 'menu.admin@test.com',
            'is_administrator' => true,
            'is_default'       => false,
        ]);

        $this->actingAs($this->administrator);
    }

    /* -------------------------------------------------
    | TESTS
    |-------------------------------------------------*/

    public function test_creates_new_upload_category_instance(): void
    {
        $uploadCategory = $this->uploadCategoryManagementService->new();

        $this->assertInstanceOf(UploadCategory::class, $uploadCategory);
    }

    public function test_finds_upload_category_by_slug(): void
    {
        $uploadCategory = $this->createUploadCategory();

        $found = $this->uploadCategoryManagementService
            ->findBySlug($uploadCategory->slug);

        $this->assertSame($uploadCategory->id, $found->id);
    }

    public function test_loads_upload_category_relations(): void
    {
        $uploadCategory = $this->createUploadCategory();

        $loaded = $this->uploadCategoryManagementService
            ->loadRelations($uploadCategory);

        $this->assertTrue($loaded->relationLoaded('parent'));
        $this->assertTrue($loaded->relationLoaded('bloodline'));
        $this->assertTrue($loaded->relationLoaded('createdBy'));
        $this->assertTrue($loaded->relationLoaded('activities'));
    }

    public function test_returns_tree_ids_by_id(): void
    {
        $parent = $this->createUploadCategory();
        $child  = $this->createUploadCategory([
            'parent_id' => $parent->id,
        ]);

        $treeIds = $this->uploadCategoryManagementService->treeById($child->id);

        $this->assertContains($parent->id, $treeIds);
        $this->assertContains($child->id, $treeIds);
    }

    public function test_search_upload_categories(): void
    {
        $this->createUploadCategories(3);

        $request = new Request(['per_page' => 10]);

        $result = $this->uploadCategoryManagementService->search($request);

        $this->assertGreaterThanOrEqual(3, $result->total());
    }

    public function test_creates_upload_category_successfully(): void
    {
        $parent = $this->createParent();
        $request = UploadCategoryRequest::create('/', 'POST', [
            'name'        => 'Movies',
            'is_active'   => true,
            'brief'       => 'Movies brief',
            'description' => 'Movies description',
            'has_parent' => true,
            "parent_id" => $parent?->id
        ]);

        $uploadCategory = new UploadCategory();

        $result = $this->uploadCategoryManagementService->save($request, $uploadCategory);

        $this->assertSame('success', $result['status']);

        $this->assertDatabaseHas($uploadCategory->getTable(), [
            'name'          => 'Movies',
            'created_by_id' => $this->administrator->id,
        ]);
    }

    public function test_updates_upload_category_successfully(): void
    {
        $parent = $this->createParent();
        $uploadCategory = $this->createUploadCategory([
            'name' => 'Old Name',
        ]);

        $request = UploadCategoryRequest::create('/', 'POST', [
            'name'       => 'New Name',
            'is_active'  => false,
            'has_parent' => true,
            "parent_id" => $parent?->id
        ]);

        $result = $this->uploadCategoryManagementService->save($request, $uploadCategory);

        $this->assertSame('success', $result['status']);

        $this->assertDatabaseHas($uploadCategory->getTable(), [
            'id'   => $uploadCategory->id,
            'name' => 'New Name',
        ]);
    }

    public function test_activates_upload_category_successfully(): void
    {
        $uploadCategory = $this->createUploadCategory([
            'is_active' => false,
        ]);

        $result = $this->uploadCategoryManagementService->activate($uploadCategory);

        $this->assertSame('success', $result['status']);

        $this->assertDatabaseHas($uploadCategory->getTable(), [
            'id'        => $uploadCategory->id,
            'is_active' => true,
        ]);
    }

    public function test_deactivates_upload_category_successfully(): void
    {
        $uploadCategory = $this->createUploadCategory([
            'is_active' => true,
        ]);

        $result = $this->uploadCategoryManagementService->deactivate($uploadCategory);

        $this->assertSame('success', $result['status']);

        $this->assertDatabaseHas($uploadCategory->getTable(), [
            'id'        => $uploadCategory->id,
            'is_active' => false,
        ]);
    }

    public function test_deletes_upload_category_successfully(): void
    {
        $uploadCategory = $this->createUploadCategory();

        $result = $this->uploadCategoryManagementService->delete($uploadCategory);

        $this->assertSame('success', $result['status']);


        $this->assertDatabaseMissing($uploadCategory->getTable(), [
            'id' => $uploadCategory->id,
        ]);
    }

    /* -------------------------------------------------
    | HELPERS
    |-------------------------------------------------*/

    private function createUploadCategory(array $attributes = []): UploadCategory
    {
        return UploadCategory::factory()->create($attributes);
    }

    private function createParent(array $attributes = []): UploadCategory
    {
        return $this->createUploadCategory(array_merge($attributes, ['is_active' => true]));
    }

    private function createUploadCategories(int $count = 3, array $attributes = []): void
    {
        UploadCategory::factory()->count($count)->create($attributes);
    }
}
