<?php
namespace Tests\Unit\Services;

use App\Models\Upload;
use App\Models\UploadCategory;
use App\Models\UploadTag;
use App\Models\User;
use App\Services\PageService;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class PageServiceTest extends TestCase
{
    use DatabaseMigrations;

    protected PageService $pageService;
    protected User $administrator;

    protected function setUp(): void
    {
        parent::setUp();

        Log::spy();

        $this->pageService = app(PageService::class);

        $this->administrator = User::factory()->create([
            'name'             => 'Testcase Test Administrator',
            'email'            => 'testcase.admin@gmail.com',
            'is_administrator' => true,
            'is_default'       => false,
        ]);

        $this->actingAs($this->administrator);
    }

    /* -------------------------------------------------
    | UPLOAD CATEGORY
    |-------------------------------------------------*/

    public function test_finds_active_upload_category_by_slug_tree(): void
    {
        $category = $this->createUploadCategory();

        $found = $this->pageService->uploadCategory($category->slug_tree);

        $this->assertSame($category->id, $found->id);
    }

    public function test_loads_upload_category_relations(): void
    {
        $category = $this->createUploadCategory();

        $loaded = $this->pageService->uploadCategoryLoadRelations($category);

        $this->assertTrue($loaded->relationLoaded('parent'));
        $this->assertTrue($loaded->relationLoaded('bloodline'));
        $this->assertNotNull($loaded->nav_breadcrumbs);
    }

    public function test_returns_uploads_for_category(): void
    {
        $category = $this->createUploadCategory();
        $this->createUploads(3, $category);

        $request = new Request(['per_page' => 10]);

        $result = $this->pageService->uploadCategoryUploads($request, $category);

        $this->assertGreaterThanOrEqual(3, $result->total());
    }

    /* -------------------------------------------------
    | UPLOAD TAG
    |-------------------------------------------------*/

    public function test_finds_active_upload_tag_by_slug(): void
    {
        $tag = $this->createUploadTag();

        $found = $this->pageService->uploadTag($tag->slug);

        $this->assertSame($tag->id, $found->id);
    }

    public function test_loads_upload_tag_relations(): void
    {
        $tag = $this->createUploadTag();

        $loaded = $this->pageService->uploadTagLoadRelations($tag);

        $this->assertNotNull($loaded->nav_breadcrumbs);
    }

    public function test_returns_uploads_for_tag(): void
    {
        $tag      = $this->createUploadTag();
        $category = $this->createUploadCategory();
        $this->createUploadsWithTag(3, $category, $tag);

        $request = new Request(['per_page' => 10]);

        $result = $this->pageService->uploadTagUploads($request, $tag);

        $this->assertGreaterThanOrEqual(3, $result->total());
    }

    /* -------------------------------------------------
    | UPLOADS
    |-------------------------------------------------*/

    public function test_returns_uploads_list(): void
    {
        $category = $this->createUploadCategory();
        $this->createUploads(3, $category);

        $request = new Request(['per_page' => 10]);

        $result = $this->pageService->uploads($request);

        $this->assertGreaterThanOrEqual(3, $result->total());
    }

    public function test_finds_active_upload_by_slug(): void
    {
        $upload = $this->createUpload();

        $found = $this->pageService->upload($upload->slug);

        $this->assertSame($upload->id, $found->id);
    }

    public function test_loads_upload_relations(): void
    {
        $upload = $this->createUpload();

        $loaded = $this->pageService->uploadLoadRelations($upload);

        $this->assertTrue($loaded->relationLoaded('uploadCategory'));
        $this->assertTrue($loaded->relationLoaded('uploadTags'));
        $this->assertTrue($loaded->relationLoaded('uploadDownloadLinks'));
        $this->assertNotNull($loaded->nav_breadcrumbs);
    }

    public function test_upload_hit_counter_is_incremented_once_per_session(): void
    {
        Cache::flush();

        $upload      = $this->createUpload();
        $initialHits = $upload->hit_count;

        $this->pageService->uploadHitCounterCalculate($upload);
        $this->pageService->uploadHitCounterCalculate($upload);

        $upload->refresh();

        $this->assertSame($initialHits + 1, $upload->hit_count);
    }

    /* -------------------------------------------------
    | HELPERS
    |-------------------------------------------------*/

    private function createUploadCategory(array $attributes = []): UploadCategory
    {
        return UploadCategory::factory()->create(
            array_merge([
                'is_active' => true,
            ], $attributes)
        );
    }

    private function createUploadTag(array $attributes = []): UploadTag
    {
        return UploadTag::factory()->create(
            array_merge([
                'is_active' => true,
            ], $attributes)
        );
    }

    private function createUpload(array $attributes = []): Upload
    {
        $category = $this->createUploadCategory();

        return Upload::factory()->create(
            array_merge([
                'upload_category_id' => $category->id,
                'is_active'          => true,
            ], $attributes)
        );
    }

    private function createUploads(int $count, UploadCategory $category): void
    {
        Upload::factory()
            ->count($count)
            ->create([
                'upload_category_id' => $category->id,
                'is_active'          => true,
            ]);
    }

    private function createUploadsWithTag(
        int $count,
        UploadCategory $category,
        UploadTag $tag
    ): void {
        Upload::factory()
            ->count($count)
            ->create([
                'upload_category_id' => $category->id,
                'is_active'          => true,
            ])
            ->each(fn($upload) => $upload->uploadTags()->attach($tag->id));
    }
}
