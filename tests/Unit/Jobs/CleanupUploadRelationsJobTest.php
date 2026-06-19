<?php
namespace Tests\Unit\Jobs;

use App\Jobs\CleanupUploadRelationsJob;
use Spatie\Activitylog\Models\Activity;
use App\Models\Upload;
use App\Models\UploadCategory;
use App\Models\UploadDownloadResolution;
use App\Models\UploadTag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CleanupUploadRelationsJobTest extends TestCase
{
    use RefreshDatabase;

    protected User $administrator;
    protected Upload $upload;
    protected UploadCategory $uploadCategory;

    protected function setUp(): void
    {
        parent::setUp();

        $this->administrator = User::factory()->create([
            'is_administrator' => true,
        ]);

        $this->actingAs($this->administrator);

        UploadTag::factory(5)->create();

        $uploadTagIds         = UploadTag::pluck("id");
        $this->uploadCategory = UploadCategory::factory()->create();

        $this->upload = Upload::factory()->create([
            'upload_category_id' => $this->uploadCategory->id,
        ]);
        $this->upload->uploadTags()->sync($uploadTagIds);
    }

    public function test_deletes_upload_activities_and_download_links()
    {
        if (method_exists($this->upload, 'uploadDownloadLinks')) {

            $uploadDownloadResolution = UploadDownloadResolution::factory()->create();
            $this->upload->uploadDownloadLinks()->createMany([
                [
                    "name"                          => "Down load link 1",
                    'url'                           => 'https://example.com/file-1',
                    'upload_download_resolution_id' => $uploadDownloadResolution->id,
                    "created_by_id"                 => $this->administrator->id,
                ],
                [
                    "name"                          => "Down load link 2",
                    'url'                           => 'https://example.com/file-2',
                    'upload_download_resolution_id' => $uploadDownloadResolution->id,
                    "created_by_id"                 => $this->administrator->id,
                ],
            ]);
        }

        $this->assertTrue(
            Activity::where('subject_type', Upload::class)->where('subject_id', $this->upload->id)->exists()
        );

        $this->assertTrue($this->upload->uploadDownloadLinks()->exists());
        $this->assertTrue($this->upload->uploadTags()->exists());

        // Run job
        (new CleanupUploadRelationsJob($this->upload->id))->handle();

        $this->assertFalse(
            Activity::where('subject_type', Upload::class)->where('subject_id', $this->upload->id)->exists()
        );

        $this->assertFalse(
            $this->upload->fresh()->uploadDownloadLinks()->exists()
        );

        $this->assertFalse(
            $this->upload->fresh()->uploadTags()->exists()
        );
    }

    public function test_handles_missing_upload_gracefully()
    {
        (new CleanupUploadRelationsJob(999999))->handle();

        $this->assertTrue(true);
    }
}
