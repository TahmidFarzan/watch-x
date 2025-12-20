<?php

namespace Tests\Unit\Services;

use App\Services\SitemapService;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class SitemapServiceTest extends TestCase
{
    use DatabaseMigrations;

    protected SitemapService $sitemapService;
    protected User $administrator;

    protected function setUp(): void
    {
        parent::setUp();

        Log::spy();

        $this->sitemapService = app(SitemapService::class);

        $this->administrator = User::factory()->create([
            'name'             => 'Testcase Administrator',
            'email'            => 'sitemap.admin@test.com',
            'is_administrator' => true,
            'is_default'       => false,
        ]);

        $this->actingAs($this->administrator);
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
