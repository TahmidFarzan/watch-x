<?php

namespace Tests\Unit\Jobs;

use App\Jobs\CleanupUploadTagRelationsJob;
use Spatie\Activitylog\Models\Activity;
use App\Models\UploadTag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CleanupUploadTagRelationsJobTest extends TestCase
{
    use RefreshDatabase;

    protected User $administrator;
    protected UploadTag $uploadTag;

    protected function setUp(): void
    {
        parent::setUp();

        $this->administrator = User::factory()->create([
            'is_administrator' => true,
        ]);

        $this->actingAs($this->administrator);

        $this->uploadTag = UploadTag::factory()->create();
    }

    public function test_deletes_upload_tag_activities()
    {
        // Sanity check
        $this->assertTrue(
            Activity::where('subject_type', UploadTag::class)->where('subject_id', $this->uploadTag->id)->exists()
        );

        // Run job
        (new CleanupUploadTagRelationsJob($this->uploadTag->id))->handle();

        // Assert activities removed
        $this->assertFalse(
            Activity::where('subject_type', UploadTag::class)->where('subject_id', $this->uploadTag->id)->exists()
        );
    }

    public function test_handles_missing_upload_tag_gracefully()
    {
        (new CleanupUploadTagRelationsJob(999999))->handle();

        $this->assertTrue(true);
    }
}
