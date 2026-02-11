<?php
namespace Tests\Feature\Controllers\BackOffice;

use App\Models\Upload;
use App\Models\UploadCategory;
use App\Models\UploadDownloadLink;
use App\Models\UploadDownloadResolution;
use App\Models\UploadTag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Concerns\InteractsWithFeatureTestCase;
use Tests\TestCase;

class UploadManagerControllerFeatureTest extends TestCase
{
    use RefreshDatabase, InteractsWithFeatureTestCase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAsAdmin();
    }

    public function test_upload_manager_dashboard_loads()
    {
        $this->get(route('back-office.upload-manager.index'))
            ->assertOk()
            ->assertInertia(fn($page) =>
                $page->component('back-office/upload-manager/Index')
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Upload Categories
    |--------------------------------------------------------------------------
    */

    public function test_upload_manager_upload_category_actions()
    {
        $category = $this->factoryCreateUploadCategories(15)->first();

        $this->get(route('back-office.upload-manager.categories.index'))->assertOk();
        $this->get(route('back-office.upload-manager.categories.create'))->assertOk();
        $this->get(route('back-office.upload-manager.categories.details', ["slug" => $category->slug]))->assertOk();
        $this->get(route('back-office.upload-manager.categories.edit', ["slug" => $category->slug]))->assertOk();

        $this->post(
            route('back-office.upload-manager.categories.save'),
            $this->uploadCategoryPayload()
        )->assertRedirect(route('back-office.upload-manager.categories.index'));

        $category = UploadCategory::where('name', 'Feature Category')->first();

        $this->patch(
            route('back-office.upload-manager.categories.update', ["slug" => $category->slug]),
            $this->uploadCategoryPayload(['name' => 'Updated Category'])
        )->assertRedirect(route('back-office.upload-manager.categories.index'));

        $this->patch(route('back-office.upload-manager.categories.active', ["slug" => $category->slug]))
            ->assertRedirect(route('back-office.upload-manager.categories.index'));

        $this->patch(route('back-office.upload-manager.categories.inactive', ["slug" => $category->slug]))
            ->assertRedirect(route('back-office.upload-manager.categories.index'));

        $this->delete(route('back-office.upload-manager.categories.delete', ["slug" => $category->slug]))
            ->assertRedirect(route('back-office.upload-manager.categories.index'));
    }

    /*
    |--------------------------------------------------------------------------
    | Upload Tags
    |--------------------------------------------------------------------------
    */

    public function test_upload_manager_upload_tag_actions()
    {
        $uploadTag = $this->factoryCreateUploadTags(1)->first();

        $this->get(route('back-office.upload-manager.tags.index'))->assertOk();
        $this->get(route('back-office.upload-manager.tags.create'))->assertOk();
        $this->get(route('back-office.upload-manager.tags.details', ["slug" => $uploadTag->slug]))->assertOk();
        $this->get(route('back-office.upload-manager.tags.edit', ["slug" => $uploadTag->slug]))->assertOk();

        $this->post(
            route('back-office.upload-manager.tags.save'),
            $this->uploadTagPayload()
        )->assertRedirect(route('back-office.upload-manager.tags.index'));

        $this->patch(
            route('back-office.upload-manager.tags.update', ["slug" => $uploadTag->slug]),
            $this->uploadTagPayload(['name' => 'Updated Tag'])
        )->assertRedirect(route('back-office.upload-manager.tags.index'));

        $this->patch(route('back-office.upload-manager.tags.active', ["slug" => $uploadTag->slug]))
            ->assertRedirect(route('back-office.upload-manager.tags.index'));

        $this->patch(route('back-office.upload-manager.tags.inactive', ["slug" => $uploadTag->slug]))
            ->assertRedirect(route('back-office.upload-manager.tags.index'));

        $this->delete(route('back-office.upload-manager.tags.delete', ["slug" => $uploadTag->slug]))
            ->assertRedirect(route('back-office.upload-manager.tags.index'));
    }

    /*
    |--------------------------------------------------------------------------
    | Upload Download Resolutions
    |--------------------------------------------------------------------------
    */

    public function test_upload_manager_upload_download_resolution_actions()
    {
        $uploadDownloadResolution = $this->factoryCreateUploadDownloadResolutions(1)->first();

        $this->get(route('back-office.upload-manager.download-resolutions.index'))->assertOk();
        $this->get(route('back-office.upload-manager.download-resolutions.create'))->assertOk();
        $this->get(route('back-office.upload-manager.download-resolutions.details', ["slug" => $uploadDownloadResolution->slug]))->assertOk();
        $this->get(route('back-office.upload-manager.download-resolutions.edit', ["slug" => $uploadDownloadResolution->slug]))->assertOk();

        $this->post(
            route('back-office.upload-manager.download-resolutions.save'),
            $this->uploadDownloadResolutionPayload()
        )->assertRedirect(route('back-office.upload-manager.download-resolutions.index'));

        $this->patch(
            route('back-office.upload-manager.download-resolutions.update', ["slug" => $uploadDownloadResolution->slug]),
            $this->uploadDownloadResolutionPayload(['name' => 'Updated 4K'])
        )->assertRedirect(route('back-office.upload-manager.download-resolutions.index'));

        $this->delete(route('back-office.upload-manager.download-resolutions.delete', ["slug" => $uploadDownloadResolution->slug]))
            ->assertRedirect(route('back-office.upload-manager.download-resolutions.index'));
    }

    /*
    |--------------------------------------------------------------------------
    | Uploads
    |--------------------------------------------------------------------------
    */

    public function test_upload_manager_upload_actions()
    {
        $upload = $this->factoryCreateUploads(1)->first();

        $this->get(route('back-office.upload-manager.uploads.index'))->assertOk();
        $this->get(route('back-office.upload-manager.uploads.create'))->assertOk();
        $this->get(route('back-office.upload-manager.uploads.details', ['slug' => $upload->slug]))->assertOk();
        $this->get(route('back-office.upload-manager.uploads.edit', ['slug' => $upload->slug]))->assertOk();

        $this->post(
            route('back-office.upload-manager.uploads.save'),
            $this->uploadPayload(['name' => 'Upload Created'])
        )->assertRedirect(route('back-office.upload-manager.uploads.index'));

        $this->patch(
            route('back-office.upload-manager.uploads.update', ['slug' => $upload->slug]),
            $this->uploadPayload(['name' => 'Upload Updated '])
        )->assertRedirect(route('back-office.upload-manager.uploads.index'));

        $this->patch(route('back-office.upload-manager.uploads.active', ['slug' => $upload->slug]))
            ->assertRedirect(route('back-office.upload-manager.uploads.index'));

        $this->patch(route('back-office.upload-manager.uploads.inactive', ['slug' => $upload->slug]))
            ->assertRedirect(route('back-office.upload-manager.uploads.index'));

        $this->delete(route('back-office.upload-manager.uploads.delete', ['slug' => $upload->slug]))
            ->assertRedirect(route('back-office.upload-manager.uploads.index'));
    }

    /*
    |--------------------------------------------------------------------------
    | Upload Download Links
    |--------------------------------------------------------------------------
    */

    public function test_upload_manager_upload_download_link_actions()
    {
        $uploadDownloadLink = $this->factoryCreateUploadDownloadLinks(5)->first();

        $this->get(route(
            'back-office.upload-manager.uploads.download-links.index',
            ['uploadSlug' => $uploadDownloadLink->upload->slug]
        ))->assertOk();

        $this->get(route(
            'back-office.upload-manager.uploads.download-links.create',
            ['uploadSlug' => $uploadDownloadLink->upload->slug]
        ))->assertOk();

        $this->get(route(
            'back-office.upload-manager.uploads.download-links.details',
            ['uploadSlug' => $uploadDownloadLink->upload->slug, "slug" => $uploadDownloadLink->slug]
        ))->assertOk();

        $this->get(route(
            'back-office.upload-manager.uploads.download-links.edit',
            ['uploadSlug' => $uploadDownloadLink->upload->slug, "slug" => $uploadDownloadLink->slug]
        ))->assertOk();

        $this->post(
            route('back-office.upload-manager.uploads.download-links.save',  ['uploadSlug' => $uploadDownloadLink->upload->slug]),
            $this->uploadDownloadLinkPayload(['name' => 'Upload Download Like Created'])
        )->assertRedirect(route('back-office.upload-manager.uploads.download-links.index', ['uploadSlug' => $uploadDownloadLink->upload->slug]));

        $this->patch(
            route('back-office.upload-manager.uploads.download-links.update', ['uploadSlug' => $uploadDownloadLink->upload->slug, "slug" => $uploadDownloadLink->slug]),
            $this->uploadDownloadLinkPayload(['name' => 'Upload Download Like Updated'])
        )->assertRedirect(route('back-office.upload-manager.uploads.download-links.index', ['uploadSlug' => $uploadDownloadLink->upload->slug]));

        $this->delete(route('back-office.upload-manager.uploads.download-links.delete', ['uploadSlug' => $uploadDownloadLink->upload->slug, "slug" => $uploadDownloadLink->slug]))
            ->assertRedirect(route('back-office.upload-manager.uploads.download-links.index', ['uploadSlug' => $uploadDownloadLink->upload->slug]));
    }

    /*
    |--------------------------------------------------------------------------
    | Dependency-Safe Factory Helpers
    |--------------------------------------------------------------------------
    */

    private function factoryCreateUploadCategories(int $count = 5)
    {
        return UploadCategory::factory(['is_active' => true])->count($count)->create();
    }

    private function factoryCreateUploadTags(int $count = 5)
    {
        return UploadTag::factory(['is_active' => true])->count($count)->create();
    }

    private function factoryCreateUploadDownloadResolutions(int $count = 5)
    {
        return UploadDownloadResolution::factory()->count($count)->create();
    }

    private function factoryCreateUploads(int $count = 5)
    {
        if (UploadCategory::where('is_active', true)->count() === 0) {
            $this->factoryCreateUploadCategories();
        }

        if (UploadTag::where('is_active', true)->count() === 0) {
            $this->factoryCreateUploadTags();
        }

        return Upload::factory()->count($count)->create();
    }

    private function factoryCreateUploadDownloadLinks(int $count = 5)
    {
        if (Upload::where('is_active', true)->count() === 0) {
            $this->factoryCreateUploads();
        }

        if (UploadDownloadResolution::count() === 0) {
            $this->factoryCreateUploadDownloadResolutions();
        }

        return UploadDownloadLink::factory()->count($count)->create();
    }

    private function uploadCategoryPayload(array $override = []): array
    {
        $parent = $this->factoryCreateUploadCategories(3)->first();
        return array_merge([
            'name'          => 'Feature Category',
            'brief'         => 'Short brief',
            'description'   => 'Long description',
            'has_parent'    => $parent?->id ? true : false,
            'parent_id'     => $parent?->id ?? null,
            'thumbnail_url' => null,
            'seo_title'     => null,
            'seo_brief'     => null,
            'seo_keywords'  => null,
        ], $override);
    }

    private function uploadTagPayload(array $override = []): array
    {
        return array_merge([
            'name'        => 'Feature Tag',
            'brief'       => 'Short brief',
            'description' => 'Description',
        ], $override);
    }

    private function uploadDownloadResolutionPayload(array $override = []): array
    {
        return array_merge([
            'name'  => '4K',
            'brief' => 'Ultra HD',
        ], $override);
    }

    private function uploadPayload(array $override = []): array
    {
        if (UploadCategory::where('is_active', true)->count() === 0) {
            $this->factoryCreateUploadCategories(15);
        }

        if (UploadTag::where('is_active', true)->count() === 0) {
            $this->factoryCreateUploadTags(15);
        }

        $uploadCategory = UploadCategory::where('is_active', true)->first();
        $uuploadTagIds  = UploadTag::where('is_active', true)->pluck("id");

        return array_merge([
            'name'                 => 'Feature Upload',
            'brief'                => 'Short brief',
            'description'          => 'Upload description',
            'released_date'        => now()->toDateString(),
            'upload_category_id'   => $uploadCategory?->id,
            'upload_tag_ids'       => $uuploadTagIds,
            'feature_image_url'    => null,
            'social_thumbnail_url' => null,
            'seo_title'            => null,
            'seo_brief'            => null,
            'seo_keywords'         => null,
        ], $override);
    }

    private function uploadDownloadLinkPayload(array $override = []): array
    {
        if (Upload::where('is_active', true)->count() === 0) {
            $this->factoryCreateUploads();
        }

        if (UploadDownloadResolution::count() === 0) {
            $this->factoryCreateUploadDownloadResolutions();
        }

        $upload                   = UploadCategory::where('is_active', true)->first();
        $uploadDownloadResolution = UploadDownloadResolution::first();

        return array_merge([
            'name'                          => 'Upload Download Link',
            'is_direct_url'                 => false,
            'upload_id'                     => $upload?->id,
            'upload_download_resolution_id' => $uploadDownloadResolution?->id,
            'url'                           => "https://www.google.com/",
        ], $override);
    }
}
