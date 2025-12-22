<?php

namespace Tests\Unit\Jobs;

use App\Jobs\SyncLatestUploadCachedJob;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SyncLatestUploadCachedJobTest extends TestCase
{
    use RefreshDatabase;

    public function test_job_runs_successfully()
    {
        $job = new SyncLatestUploadCachedJob();

        $job->handle();

        $this->assertTrue(true);
    }
}
