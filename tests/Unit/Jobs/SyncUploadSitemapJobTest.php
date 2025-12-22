<?php

namespace Tests\Unit\Jobs;

use App\Jobs\SyncUploadSitemapJob;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SyncUploadSitemapJobTest extends TestCase
{
    use RefreshDatabase;

    public function test_job_runs_successfully()
    {
        $job = new SyncUploadSitemapJob();

        $job->handle();

        $this->assertTrue(true);
    }
}
