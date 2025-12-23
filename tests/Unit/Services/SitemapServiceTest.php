<?php

namespace Tests\Unit\Services;

use App\Services\SitemapService;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;
use Tests\Unit\Concerns\InteractsWithUnitTestCase;

class SitemapServiceTest extends TestCase
{
    use DatabaseMigrations, InteractsWithUnitTestCase;

    protected SitemapService $sitemapService;

    protected function setUp(): void
    {
        parent::setUp();

        Log::spy();

        $this->actingAsAdmin();

        $this->sitemapService = app(SitemapService::class);
    }

    /* -------------------------------------------------
    | TESTS
    |-------------------------------------------------*/

    public function test_gets_upload_categories(): void
    {
        $request = new Request(['page' => 1]);

        $result = $this->sitemapService->getUploadCategories($request);

        $this->assertNotNull($result);
    }

    public function test_gets_upload_categories_last_page_number(): void
    {
        $result = $this->sitemapService->getUploadCategoriesLastPageNo();

        $this->assertNotNull($result);
    }

    public function test_gets_upload_tags(): void
    {
        $request = new Request(['page' => 1]);

        $result = $this->sitemapService->getUploadTags($request);

        $this->assertNotNull($result);
    }

    public function test_gets_upload_tags_last_page_number(): void
    {
        $result = $this->sitemapService->getUploadTagsLastPageNo();

        $this->assertNotNull($result);
    }

    public function test_gets_uploads(): void
    {
        $request = new Request(['page' => 1]);

        $result = $this->sitemapService->getUploads($request);

        $this->assertNotNull($result);
    }

    public function test_gets_uploads_last_page_number(): void
    {
        $result = $this->sitemapService->getUploadsLastPageNo();

        $this->assertNotNull($result);
    }

    public function test_gets_latest_uploads(): void
    {
        $result = $this->sitemapService->latestUploads();

        $this->assertNotNull($result);
    }
}
