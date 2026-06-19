<?php
namespace Tests\Feature\Controllers;

use App\Models\Upload;
use App\Models\UploadCategory;
use App\Models\UploadTag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Concerns\InteractsWithFeatureTestCase;
use Tests\TestCase;

class FeedsControllerFeatureTest extends TestCase
{
    use RefreshDatabase, InteractsWithFeatureTestCase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAsAdmin();
    }

    public function test_upload_category_uploads_feed_rss()
    {
        $category = $this->factoryCreateUploadCategoryWithUploads();

        $response = $this->get(route('feeds.upload-categories.uploads', [
            'feedType' => 'rss',
            'slug'     => $category->slug,
        ]));

        $response->assertOk();

        $this->assertStringContainsString(
            'text/xml',
            $response->headers->get('Content-Type')
        );
    }

    public function test_upload_category_uploads_feed_atom()
    {
        $category = $this->factoryCreateUploadCategoryWithUploads();

        $response = $this->get(route('feeds.upload-categories.uploads', [
            'feedType' => 'atom',
            'slug'     => $category->slug,
        ]));

        $response->assertOk();

        $this->assertStringContainsString(
            'application/atom+xml',
            $response->headers->get('Content-Type')
        );
    }

    public function test_upload_tag_uploads_feed_rss()
    {
        $tag = $this->factoryCreateUploadTagWithUploads();

        $response = $this->get(route('feeds.upload-tags.uploads', [
            'feedType' => 'rss',
            'slug'     => $tag->slug,
        ]));

        $response->assertOk();

        $this->assertStringContainsString(
            'text/xml',
            $response->headers->get('Content-Type')
        );
    }

    public function test_upload_tag_uploads_feed_atom()
    {
        $tag = $this->factoryCreateUploadTagWithUploads();

        $response = $this->get(route('feeds.upload-tags.uploads', [
            'feedType' => 'atom',
            'slug'     => $tag->slug,
        ]));

        $response->assertOk();

        $this->assertStringContainsString(
            'application/atom+xml',
            $response->headers->get('Content-Type')
        );
    }

    public function test_latest_uploads_feed_rss()
    {
        $this->factoryCreateUploads(null, 15);

        $response = $this->get(route('feeds.latest-uploads', [
            'feedType' => 'rss',
        ]));

        $response->assertOk();

        $this->assertStringContainsString(
            'text/xml',
            $response->headers->get('Content-Type')
        );
    }

    public function test_latest_uploads_feed_atom()
    {
        $this->factoryCreateUploads(null, 15);

        $response = $this->get(route('feeds.latest-uploads', [
            'feedType' => 'atom',
        ]));

        $response->assertOk();

        $this->assertStringContainsString(
            'application/atom+xml',
            $response->headers->get('Content-Type')
        );
    }

    public function test_all_uploads_feed_rss()
    {
        $this->factoryCreateUploads(null, 15);

        $response = $this->get(route('feeds.uploads', [
            'feedType' => 'rss',
        ]));

        $response->assertOk();

        $this->assertStringContainsString(
            'text/xml',
            $response->headers->get('Content-Type')
        );
    }

    public function test_all_uploads_feed_atom()
    {
        $this->factoryCreateUploads(null, 15);

        $response = $this->get(route('feeds.uploads', [
            'feedType' => 'atom',
        ]));

        $response->assertOk();

        $this->assertStringContainsString(
            'application/atom+xml',
            $response->headers->get('Content-Type')
        );
    }

    public function test_invalid_feed_type_returns_404()
    {
        $response = $this->get(route('feeds.uploads', [
            'feedType' => 'json',
        ]));

        $response->assertNotFound();
    }

    private function factoryCreateUploadCategoryWithUploads()
    {
        $uploadCategory = UploadCategory::factory()->create(['is_active' => true]);

        $this->factoryCreateUploads($uploadCategory,25);

        return $uploadCategory->fresh('uploads');
    }

    private function factoryCreateUploadTagWithUploads()
    {
        $uploadTag = UploadTag::factory()->create(['is_active' => true]);

        $hasUpload = $this->hasUpload();
        if ($hasUpload == false) {
            $this->factoryCreateUploads(null, 15);
        }

        $uploadIds = Upload::where('is_active', true)->pluck('id');

        $uploadTag->uploads()->sync($uploadIds);

        return $uploadTag->fresh('uploads');
    }

    private function factoryCreateUploads(?UploadCategory $uploadCategory,int $count = 5)
    {
        $hasUpload = $this->hasUpload();

        if ($hasUpload == false) {
            if ( ($uploadCategory == null) || UploadCategory::where('is_active', true)->count() === 0 ) {
                $uploadCategory = UploadCategory::factory(['is_active' => true])->create();
            }
            else{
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
