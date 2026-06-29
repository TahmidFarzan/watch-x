<?php

namespace Tests\Feature\Controllers;

use App\Models\User;
use App\Models\Upload;
use App\Models\UploadCategory;
use App\Models\UploadDownloadResolution;
use App\Models\UploadTag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Concerns\InteractsWithFeatureTestCase;
use Tests\TestCase;
use Illuminate\Support\Facades\Auth;

class SearchControllerFeatureTest extends TestCase
{
    use RefreshDatabase, InteractsWithFeatureTestCase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAsAdmin();
    }

    /*
    |--------------------------------------------------------------------------
    | System / Static
    |--------------------------------------------------------------------------
    */

    public function test_per_pages()
    {
        $this->getJson(route('search.per-pages'))
            ->assertOk();
    }

    public function test_genders()
    {
        $this->getJson(route('search.genders'))
            ->assertOk();
    }

    public function test_religions()
    {
        $this->getJson(route('search.religions'))
            ->assertOk();
    }

    public function test_marital_statuses()
    {
        $this->getJson(route('search.marital-statuses'))
            ->assertOk();
    }

    public function test_activity_log_events()
    {
        $this->getJson(route('search.activity-log-events'))
            ->assertOk();
    }

    public function test_activity_log_subject_types()
    {
        $this->getJson(route('search.activity-log-subject-types'))
            ->assertOk();
    }

    public function test_menu_models()
    {
        $this->getJson(route('search.menu-item-models'))
            ->assertOk();
    }

    public function test_record_statuses()
    {
        $this->getJson(route('search.record-statuses'))
            ->assertOk();
    }

    /*
    |--------------------------------------------------------------------------
    | Auth guarded
    |--------------------------------------------------------------------------
    */

    public function test_user_requires_auth()
    {
        Auth::logout();

        $this->getJson(route('search.user', 1))
            ->assertUnauthorized();
    }

    public function test_user_authenticated()
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->getJson(route('search.user', $user->id))
            ->assertOk();
    }

    /*
    |--------------------------------------------------------------------------
    | Collection endpoints
    |--------------------------------------------------------------------------
    */

    public function test_users_collection()
    {
        User::factory()->count(3)->create();

        $this->getJson(route('search.users'))
            ->assertOk();
    }

    public function test_upload_categories()
    {
        UploadCategory::factory()->count(5)->create();

        $this->getJson(route('search.upload-categories'))
            ->assertOk();
    }

    public function test_upload_tags()
    {
        UploadTag::factory()->count(5)->create();

        $this->getJson(route('search.upload-tags'))
            ->assertOk();
    }

    public function test_upload_download_resolutions()
    {
        UploadDownloadResolution::factory()->count(5)->create();

        $this->getJson(route('search.upload-download-resolutions'))
            ->assertOk();
    }

    public function test_uploads()
    {
        $this->factoryCreateUploads(5);

        $this->getJson(route('search.uploads'))
            ->assertOk();
    }

    /*
    |--------------------------------------------------------------------------
    | Tree endpoints
    |--------------------------------------------------------------------------
    */

    public function test_upload_category_tree()
    {
        UploadCategory::factory()->count(3)->create();

        $this->getJson(route('search.upload-category-tree'))
            ->assertOk();
    }

    public function test_menu_item_tree()
    {
        $this->getJson(route('search.menu-item-tree'))
            ->assertOk();
    }

    /*
    |--------------------------------------------------------------------------
    | Single record
    |--------------------------------------------------------------------------
    */

    public function test_upload_category_by_slug()
    {
        $category = UploadCategory::factory()->create();

        $this->getJson(route('search.upload-category', $category->slug))
            ->assertOk();
    }

    public function test_upload_download_resolution_by_id()
    {
        $resolution = UploadDownloadResolution::factory()->create();

        $this->getJson(route('search.upload-download-resolution', $resolution->id))
            ->assertOk();
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    private function factoryCreateUploads(int $count = 5)
    {
        if (UploadCategory::count() === 0) {
            UploadCategory::factory()->create();
        }

        if (UploadTag::count() === 0) {
            UploadTag::factory()->count(5)->create();
        }

        if (User::count() === 0) {
            User::factory()->create();
        }

        return Upload::factory()
            ->count($count)
            ->create([
                'upload_category_id' => UploadCategory::first()->id,
                'created_by_id'      => User::first()->id,
                'is_active'          => true,
            ]);
    }
}
