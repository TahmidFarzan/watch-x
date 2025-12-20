<?php

namespace Tests\Unit\Services\Cache;

use App\Models\Upload;
use App\Models\UploadCategory;
use App\Models\User;
use App\Services\Cache\UploadCacheService;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class UploadCacheServiceTest extends TestCase
{
    use DatabaseMigrations;

    protected User $administrator;
    protected UploadCategory $uploadCategory;
    protected UploadCacheService $uploadCacheService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->administrator = User::factory()->create([
            'is_administrator' => true,
        ]);

        $this->actingAs($this->administrator);

        $this->uploadCategory = UploadCategory::factory()->create();

        $this->uploadCacheService = new UploadCacheService();
    }

    /* -----------------------------------------
    | TESTS
    |------------------------------------------*/

    public function test_returns_database_records_count(): void
    {
        $this->createActiveUploads(3);

        $this->assertEquals(
            3,
            $this->uploadCacheService->dbRecordsCount()
        );
    }

    public function test_returns_last_page_number(): void
    {
        $this->createActiveUploads(25);

        $this->assertEquals(
            3,
            $this->uploadCacheService->dbLastPageNo(10)
        );
    }

    public function test_returns_paginated_database_records(): void
    {
        $this->createActiveUploads(15);

        $records = $this->uploadCacheService->dbRecords(10, 1);

        $this->assertCount(10, $records);
    }

    public function test_returns_latest_database_records(): void
    {
        $this->createActiveUploads(5);

        $records = $this->uploadCacheService->dbLatest(3);

        $this->assertCount(5, $records);
    }

    public function test_latest_respects_minimum_record_limit(): void
    {
        $this->createActiveUploads(10);

        $records = $this->uploadCacheService->latest('feed', 3);

        $this->assertGreaterThanOrEqual(
            3,
            $records->count()
        );
    }

    /* -----------------------------------------
    | HELPERS
    |------------------------------------------*/

    private function createActiveUploads(int $count): void
    {
        Upload::factory()
            ->count($count)
            ->create([
                'is_active' => true,
                'upload_category_id' => $this->uploadCategory->id,
            ]);
    }
}
