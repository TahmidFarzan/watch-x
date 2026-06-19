<?php

namespace Tests\Unit\Jobs;

use App\Jobs\CleanupThemeRelationsJob;
use Spatie\Activitylog\Models\Activity;
use App\Models\Theme;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CleanupThemeRelationsJobTest extends TestCase
{
    use RefreshDatabase;

    protected Theme $theme;
    protected User $administrator;

    protected function setUp(): void
    {
        parent::setUp();

        $this->administrator = User::factory()->create([
            'is_administrator' => true,
        ]);

        $this->actingAs($this->administrator);

        $this->theme = Theme::factory()->create();
    }

    public function test_deletes_theme_activities()
    {
        // Theme uses LogsActivity → activity auto-created
        $this->assertTrue(
            Activity::where('subject_type', Theme::class)->where('subject_id', $this->theme->id)->exists()
        );

        (new CleanupThemeRelationsJob($this->theme->id))->handle();

        $this->assertFalse(
            Activity::where('subject_type', Theme::class)->where('subject_id', $this->theme->id)->exists()
        );
    }

    public function test_handles_missing_theme_gracefully()
    {
        (new CleanupThemeRelationsJob(999999))->handle();

        $this->assertTrue(true);
    }
}
