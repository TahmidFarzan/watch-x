<?php

namespace Tests\Unit\Jobs;

use App\Jobs\SyncUploadCategorySitemapJob;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SyncUploadCategorySitemapJobTest extends TestCase
{
    use RefreshDatabase;

    public function test_job_runs_successfully()
    {
        $job = new SyncUploadCategorySitemapJob();

        $job->handle();

        $this->assertTrue(true);
    }
}
