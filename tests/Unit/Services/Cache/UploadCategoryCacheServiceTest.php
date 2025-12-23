<?php

namespace Tests\Unit\Services\Cache;

use App\Models\UploadCategory;
use App\Models\User;
use App\Services\Cache\UploadCategoryCacheService;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;
use Tests\Unit\Concerns\InteractsWithUnitTestCase;

class UploadCategoryCacheServiceTest extends TestCase
{
    use DatabaseMigrations, InteractsWithUnitTestCase;

    protected UploadCategoryCacheService $uploadCategoryCacheService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAsAdmin();

        $this->uploadCategoryCacheService = new UploadCategoryCacheService();
    }

    /* -----------------------------------------
    | TESTS
    |------------------------------------------*/

    public function test_returns_database_records_count(): void
    {
        $this->createActiveCategories(3);

        $this->assertEquals(
            3,
            $this->uploadCategoryCacheService->dbRecordsCount()
        );
    }

    public function test_returns_last_page_number(): void
    {
        $this->createActiveCategories(25);

        $this->assertEquals(
            1,
            $this->uploadCategoryCacheService->dbLastPageNo(25)
        );
    }

    public function test_returns_paginated_database_records(): void
    {
        $this->createActiveCategories(15);

        $records = $this->uploadCategoryCacheService->dbRecords(10, 1);

        $this->assertCount(10, $records);
    }

    /* -----------------------------------------
    | HELPERS
    |------------------------------------------*/

    private function createActiveCategories(int $count): void
    {
        UploadCategory::factory()
            ->count($count)
            ->create([
                'is_active' => true,
            ]);
    }
}
