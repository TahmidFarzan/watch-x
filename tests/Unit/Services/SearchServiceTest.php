<?php

namespace Tests\Unit\Services;

use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Upload;
use App\Models\UploadCategory;
use App\Models\UploadDownloadResolution;
use App\Models\UploadTag;
use App\Models\User;
use App\Services\SearchService;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class SearchServiceTest extends TestCase
{
    use DatabaseMigrations;

    protected SearchService $searchService;
    protected User $administrator;

    protected function setUp(): void
    {
        parent::setUp();

        Log::spy();

        $this->searchService = app(SearchService::class);

        $this->administrator = User::factory()->create([
            'is_administrator' => true,
        ]);

        $this->actingAs($this->administrator);
    }

    /* -------------------------------------------------
    | STATIC OPTION SEARCHES
    |-------------------------------------------------*/

    public function test_returns_gender_options(): void
    {
        $result = $this->searchService->genders(new Request());

        $this->assertArrayHasKey('items', $result);
        $this->assertArrayHasKey('total', $result);
    }

    public function test_returns_per_page_options(): void
    {
        $result = $this->searchService->perPages(new Request());

        $this->assertArrayHasKey('items', $result);
    }

    public function test_returns_religion_options(): void
    {
        $result = $this->searchService->religions(new Request());

        $this->assertArrayHasKey('items', $result);
    }

    public function test_returns_marital_status_options(): void
    {
        $result = $this->searchService->maritalStatuses(new Request());

        $this->assertArrayHasKey('items', $result);
    }

    /* -------------------------------------------------
    | USERS
    |-------------------------------------------------*/

    public function test_searches_administrator_users(): void
    {
        User::factory()->count(3)->create([
            'is_administrator' => true,
        ]);

        $request = new Request(['per_page' => 10]);

        $result = $this->searchService->users($request);

        $this->assertGreaterThanOrEqual(3, $result['total']);
        $this->assertArrayHasKey('items', $result);
    }

    public function test_finds_user_by_slug_or_id(): void
    {
        $user = User::factory()->create();

        $found = $this->searchService->user($user->slug);

        $this->assertSame($user->id, $found->id);
    }

    /* -------------------------------------------------
    | UPLOAD CATEGORIES
    |-------------------------------------------------*/

    public function test_searches_upload_categories(): void
    {
        UploadCategory::factory()->count(3)->create([
            'is_active' => true,
        ]);

        $request = new Request(['per_page' => 10]);

        $result = $this->searchService->uploadCategories($request);

        $this->assertGreaterThanOrEqual(3, $result['total']);
    }

    public function test_finds_upload_category_by_slug_or_id(): void
    {
        $category = UploadCategory::factory()->create();

        $found = $this->searchService->uploadCategory($category->slug);

        $this->assertSame($category->id, $found->id);
    }

    public function test_returns_upload_category_tree(): void
    {
        UploadCategory::factory()->create([
            'is_active' => true,
            'parent_id' => null,
        ]);

        $request = new Request(['per_page' => 10]);

        $result = $this->searchService->uploadCategoryTree($request);

        $this->assertArrayHasKey('items', $result);
        $this->assertArrayHasKey('current_page', $result);
    }

    /* -------------------------------------------------
    | UPLOAD TAGS
    |-------------------------------------------------*/

    public function test_searches_upload_tags(): void
    {
        UploadTag::factory()->count(3)->create([
            'is_active' => true,
        ]);

        $request = new Request(['per_page' => 10]);

        $result = $this->searchService->uploadTags($request);

        $this->assertGreaterThanOrEqual(3, $result['total']);
    }

    /* -------------------------------------------------
    | UPLOAD DOWNLOAD RESOLUTIONS
    |-------------------------------------------------*/

    public function test_searches_upload_download_resolutions(): void
    {
        UploadDownloadResolution::factory()->count(3)->create();

        $request = new Request(['per_page' => 10]);

        $result = $this->searchService->uploadDownloadResolutions($request);

        $this->assertGreaterThanOrEqual(3, $result['total']);
    }

    public function test_finds_upload_download_resolution_by_slug_or_id(): void
    {
        $resolution = UploadDownloadResolution::factory()->create();

        $found = $this->searchService->uploadDownloadResolution($resolution->slug);

        $this->assertSame($resolution->id, $found->id);
    }

    /* -------------------------------------------------
    | UPLOADS
    |-------------------------------------------------*/

    public function test_searches_uploads(): void
    {
        $category = UploadCategory::factory()->create([
            'is_active' => true,
        ]);

        Upload::factory()->count(3)->create([
            'upload_category_id' => $category->id,
            'is_active'          => true,
        ]);

        $request = new Request(['per_page' => 10]);

        $result = $this->searchService->uploads($request);

        $this->assertGreaterThanOrEqual(3, $result['total']);
    }

    /* -------------------------------------------------
    | MENU ITEMS
    |-------------------------------------------------*/

    public function test_returns_menu_item_tree(): void
    {
        $menu = Menu::factory()->create([
            'is_active' => true,
        ]);

        MenuItem::factory()->create([
            'menu_id' => $menu?->id,
            'parent_id' => null,
            'is_custom' => true,
        ]);

        $request = new Request(['per_page' => 10]);

        $result = $this->searchService->menuItemTree($request);

        $this->assertArrayHasKey('items', $result);
        $this->assertArrayHasKey('total', $result);
    }
}
