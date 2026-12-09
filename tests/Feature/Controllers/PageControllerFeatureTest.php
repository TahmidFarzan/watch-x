<?php
namespace Tests\Feature\Controllers;

use App\Models\Upload;
use App\Models\UploadCategory;
use App\Models\UploadTag;
use App\Models\User;
use Database\Seeders\PageSeeder;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Concerns\InteractsWithFeatureTestCase;
use Tests\TestCase;

class PageControllerFeatureTest extends TestCase
{

    use RefreshDatabase, InteractsWithFeatureTestCase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAsAdmin();
        $this->seed(PageSeeder::class);
        $this->seed(SettingSeeder::class);

        config([
            'cache.default' => 'array',
            'cache.enable' => true,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Home
    |--------------------------------------------------------------------------
    */

    public function test_home_page_loads_without_query()
    {
        $this->get('/')
            ->assertOk()
            ->assertInertia(fn($page) =>
                $page->component('Home')
            );
    }

    public function test_home_page_with_query_returns_uploads()
    {
        $this->factoryCreateUploads(null, 50);

        $this->get('/?page=1')
            ->assertOk()
            ->assertInertia(fn($page) =>
                $page
                    ->component('Home')
                    ->has('allUploads.data')
                    ->has('allUploads.links')
                    ->where('allUploads.current_page', 1)
            );
    }

    public function test_home_named_route_loads()
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn($page) =>
                $page->component('Home')
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Search
    |--------------------------------------------------------------------------
    */

    public function test_search_page_loads()
    {
        $this->factoryCreateUploads(null, 50);

        $this->get(route('search', ['q' => 'test']))
            ->assertOk()
            ->assertInertia(fn($page) =>
                $page
                    ->component('Search')
                    ->has('uploads')
            );
    }

    public function test_search_uploads_keep_same_length_aware_paginator_shape_on_cache_hit()
    {
        $this->factoryCreateUploads(null, 20);

        $route = route('search', ['search' => 'test', 'page' => 1]);

        $assert = fn($response) => $response
            ->assertOk()
            ->assertInertia(fn($page) =>
                $page
                    ->component('Search')
                    ->has('uploads.data')
                    ->has('uploads.links')
                    ->where('uploads.current_page', 1)
                    ->missing('uploads.next_cursor')
            );

        $assert($this->get($route));
        $assert($this->get($route));
    }

    /*
    |--------------------------------------------------------------------------
    | Upload Category Uploads
    |--------------------------------------------------------------------------
    */

    public function test_upload_category_uploads_page_loads()
    {
        $category = $this->factoryCreateUploadCategoryWithUploads();

        $this->get(route('upload-category-uploads', [
            'slugTree' => $category->slug_tree,
        ]))
            ->assertOk()
            ->assertInertia(fn($page) =>
                $page
                    ->component('UploadCategoryUploads')
                    ->has('uploadCategory')
                    ->has('uploads')
            );
    }

    public function test_upload_category_uploads_keep_same_length_aware_paginator_shape_on_cache_hit()
    {
        $category = $this->factoryCreateUploadCategoryWithUploads();

        $route = route('upload-category-uploads', [
            'slugTree' => $category->slug_tree,
            'page' => 1,
        ]);

        $assert = fn($response) => $response
            ->assertOk()
            ->assertInertia(fn($page) =>
                $page
                    ->component('UploadCategoryUploads')
                    ->has('uploadCategory')
                    ->has('uploads.data')
                    ->has('uploads.links')
                    ->where('uploads.current_page', 1)
                    ->missing('uploads.next_cursor')
            );

        $assert($this->get($route));
        $assert($this->get($route));
    }

    /*
    |--------------------------------------------------------------------------
    | Upload Tag Uploads
    |--------------------------------------------------------------------------
    */

    public function test_upload_tag_uploads_page_loads()
    {
        $tag = $this->factoryCreateUploadTagWithUploads();

        $this->get(route('upload-tag-uploads', [
            'slug' => $tag->slug,
        ]))
            ->assertOk()
            ->assertInertia(fn($page) =>
                $page
                    ->component('UploadTagUploads')
                    ->has('uploadTag')
                    ->has('uploads')
            );
    }

    public function test_upload_tag_uploads_keep_same_length_aware_paginator_shape_on_cache_hit()
    {
        $tag = $this->factoryCreateUploadTagWithUploads();

        $route = route('upload-tag-uploads', [
            'slug' => $tag->slug,
            'page' => 1,
        ]);

        $assert = fn($response) => $response
            ->assertOk()
            ->assertInertia(fn($page) =>
                $page
                    ->component('UploadTagUploads')
                    ->has('uploadTag')
                    ->has('uploads.data')
                    ->has('uploads.links')
                    ->where('uploads.current_page', 1)
                    ->missing('uploads.next_cursor')
            );

        $assert($this->get($route));
        $assert($this->get($route));
    }

    /*
    |--------------------------------------------------------------------------
    | Single Upload Page
    |--------------------------------------------------------------------------
    */

    public function test_single_upload_page_loads()
    {
        $this->factoryCreateUploads(null, 50);
        $upload = Upload::orderBy("id","desc")->where("is_active",true)->first();

        $this->get(route('upload', [
            'uploadCategorySlugTree' => $upload->uploadCategory->slug_tree,
            'slug' => $upload->slug,
        ]))
            ->assertOk()
            ->assertInertia(fn($page) =>
                $page
                    ->component('Upload')
                    ->has('upload')
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Factory Helpers
    |--------------------------------------------------------------------------
    */

    private function factoryCreateUploadCategoryWithUploads()
    {
        $uploadCategory = UploadCategory::factory([
            'is_active' => true,
        ])->create();

        $this->factoryCreateUploads($uploadCategory, 25);

        return $uploadCategory->fresh();
    }

    private function factoryCreateUploadTagWithUploads()
    {
        $uploadTag = UploadTag::factory([
            'is_active' => true,
        ])->create();

        $hasUpload = $this->hasUpload();
        if ($hasUpload == false) {
            $this->factoryCreateUploads(null, 15);
        }

        $uploadIds = Upload::where('is_active', true)->pluck('id');

        $uploadTag->uploads()->sync($uploadIds);

        return $uploadTag->fresh();
    }

    private function factoryCreateUploads(?UploadCategory $uploadCategory, int $count = 5)
    {
        $hasUpload = $this->hasUpload();

        if ($hasUpload == false) {
            if (($uploadCategory == null) || UploadCategory::where('is_active', true)->count() === 0) {
                $uploadCategory = UploadCategory::factory(['is_active' => true])->create();
            } else {
                $uploadCategory = UploadCategory::orderBy("id", "asc")->first();
            }

            Upload::factory()
                ->count($count)
                ->create([
                    'upload_category_id' => $uploadCategory?->id,
                    'created_by_id'      => User::orderBy("id", "asc")->first()?->id,
                    'is_active'          => true,
                ]);
        }
    }

    private function hasUpload(): bool
    {
        $hasUpload = false;

        $uploadCount = Upload::where('is_active', true)->count();
        if ($uploadCount > 0) {
            $hasUpload = true;
        }

        return $hasUpload;

    }
}
