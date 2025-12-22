<?php

namespace Tests\Unit\Jobs;

use App\Jobs\SyncUploadTagSitemapJob;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SyncUploadTagSitemapJobTest extends TestCase
{
    use RefreshDatabase;

    public function test_job_runs_successfully()
    {
        $job = new SyncUploadTagSitemapJob();

        $job->handle();

        $this->assertTrue(true);
    }
}
