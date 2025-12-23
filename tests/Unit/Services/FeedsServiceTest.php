<?php

namespace Tests\Unit\Services;

use App\Models\UploadCategory;
use App\Models\UploadTag;
use App\Services\FeedsService;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;
use Tests\Unit\Concerns\InteractsWithUnitTestCase;

class FeedsServiceTest extends TestCase
{
    use DatabaseMigrations, InteractsWithUnitTestCase;

    protected FeedsService $feedsService;

    protected function setUp(): void
    {
        parent::setUp();

        Log::spy();

        $this->actingAsAdmin();

        $this->feedsService = app(FeedsService::class);
    }

    /* -------------------------------------------------
    | TESTS
    |-------------------------------------------------*/

    public function test_returns_rss_content_type_by_default(): void
    {
        $this->assertSame('text/xml', $this->feedsService->viewContentType());
    }

    public function test_returns_atom_content_type(): void
    {
        $this->assertSame(
            'application/atom+xml',
            $this->feedsService->viewContentType('atom')
        );
    }

    public function test_finds_active_category_by_slug(): void
    {
        $category = $this->createUploadCategory();

        $found = $this->feedsService->category($category->slug);

        $this->assertSame($category->id, $found->id);
    }

    public function test_finds_active_upload_tag_by_slug(): void
    {
        $tag = $this->createUploadTag();

        $found = $this->feedsService->uploadTag($tag->slug);

        $this->assertSame($tag->id, $found->id);
    }

    public function test_latest_returns_data(): void
    {
        $result = $this->feedsService->latest();

        $this->assertNotNull($result);
    }

    public function test_uploads_is_alias_of_latest(): void
    {
        $this->assertEquals(
            $this->feedsService->latest(),
            $this->feedsService->uploads()
        );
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

    private function createUploadTag(array $attributes = []): UploadTag
    {
        return UploadTag::factory()->create(
            array_merge(['is_active' => true], $attributes)
        );
    }
}
