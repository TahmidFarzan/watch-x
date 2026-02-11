<?php
namespace Tests\Feature\Controllers;

use App\Models\Upload;
use App\Models\UploadCategory;
use App\Models\UploadTag;
use App\Models\User;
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
            ->assertOk();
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

    /*
    |--------------------------------------------------------------------------
    | Upload Category Uploads
    |--------------------------------------------------------------------------
    */

    public function test_upload_category_uploads_page_loads()
    {
        $category = $this->factoryCreateUploadCategoryWithUploads();

        $this->get(route('upload-category-uploads', [
            'slugTree' => $category->slug,
        ]))
            ->assertOk()
            ->assertInertia(fn($page) =>
                $page
                    ->component('UploadCategoryUploads')
                    ->has('uploadCategory')
                    ->has('uploads')
            );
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
