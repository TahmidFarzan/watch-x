<?php

namespace Tests\Unit\Jobs;

use App\Jobs\CleanupUploadDownloadResolutionRelationsJob;
use Spatie\Activitylog\Models\Activity;
use App\Models\UploadDownloadResolution;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CleanupUploadDownloadResolutionRelationsJobTest extends TestCase
{
    use RefreshDatabase;

    protected User $administrator;
    protected UploadDownloadResolution $uploadDownloadResolution;

    protected function setUp(): void
    {
        parent::setUp();

        $this->administrator = User::factory()->create([
            'is_administrator' => true,
        ]);

        $this->actingAs($this->administrator);

        $this->uploadDownloadResolution = UploadDownloadResolution::factory()->create();
    }

    public function test_deletes_upload_download_resolution_activities()
    {
        $this->assertTrue(
            Activity::where('subject_type', UploadDownloadResolution::class)->where('subject_id', $this->uploadDownloadResolution->id)->exists()
        );

        // Run job
        (new CleanupUploadDownloadResolutionRelationsJob($this->uploadDownloadResolution->id))->handle();

        $this->assertFalse(
            Activity::where('subject_type', UploadDownloadResolution::class)->where('subject_id', $this->uploadDownloadResolution->id)->exists()
        );
    }

    public function test_handles_missing_upload_download_resolution_gracefully()
    {
        (new CleanupUploadDownloadResolutionRelationsJob(999999))->handle();

        $this->assertTrue(true);
    }
}
