<?php

namespace Tests\Unit\Jobs;

use App\Jobs\CleanupUploadCategoryRelationsJob;
use Spatie\Activitylog\Models\Activity;
use App\Models\UploadCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CleanupUploadCategoryRelationsJobTest extends TestCase
{
    use RefreshDatabase;

    protected User $administrator;
    protected UploadCategory $parentCategory;

    protected function setUp(): void
    {
        parent::setUp();

        $this->administrator = User::factory()->create([
            'is_administrator' => true,
        ]);

        $this->actingAs($this->administrator);

        $this->parentCategory = UploadCategory::factory()->create();
    }

    public function test_deletes_upload_category_activities_and_descendants()
    {
        $children = UploadCategory::factory(2)->create([
            'parent_id' => $this->parentCategory->id,
        ]);

        $this->assertTrue(
            Activity::where('subject_type', UploadCategory::class)->where('subject_id', $this->parentCategory->id)->exists()
        );

        $this->assertTrue($this->parentCategory->descendants()->exists());

        // Run job
        (new CleanupUploadCategoryRelationsJob($this->parentCategory->id))->handle();

        // Assert activities removed for parent
        $this->assertFalse(
            Activity::where('subject_type', UploadCategory::class)->where('subject_id', $this->parentCategory->id)->exists()
        );

        // Assert descendants removed
        foreach ($children as $child) {
            $this->assertFalse(
                UploadCategory::where('id', $child->id)->exists()
            );
        }
    }

    public function test_handles_missing_upload_category_gracefully()
    {
        (new CleanupUploadCategoryRelationsJob(999999))->handle();

        $this->assertTrue(true);
    }
}
