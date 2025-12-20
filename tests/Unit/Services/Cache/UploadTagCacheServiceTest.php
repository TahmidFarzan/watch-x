<?php

namespace Tests\Unit\Services\Cache;

use App\Models\UploadTag;
use App\Models\User;
use App\Services\Cache\UploadTagCacheService;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class UploadTagCacheServiceTest extends TestCase
{
    use DatabaseMigrations;

    protected User $administrator;
    protected UploadTagCacheService $uploadTagCacheService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->administrator = User::factory()->create([
            'is_administrator' => true,
        ]);

        $this->actingAs($this->administrator);

        $this->uploadTagCacheService = new UploadTagCacheService();
    }

    /* -----------------------------------------
    | TESTS
    |------------------------------------------*/

    public function test_returns_database_records_count(): void
    {
        $this->createActiveTags(3);

        $this->assertEquals(
            3,
            $this->uploadTagCacheService->dbRecordsCount()
        );
    }

    public function test_returns_last_page_number(): void
    {
        $this->createActiveTags(25);

        $this->assertEquals(
            1,
            $this->uploadTagCacheService->dbLastPageNo(25)
        );
    }

    public function test_returns_paginated_database_records(): void
    {
        $this->createActiveTags(15);

        $records = $this->uploadTagCacheService->dbRecords(10, 1);

        $this->assertCount(10, $records);
    }

    /* -----------------------------------------
    | HELPERS
    |------------------------------------------*/

    private function createActiveTags(int $count): void
    {
        UploadTag::factory()
            ->count($count)
            ->create([
                'is_active' => true,
            ]);
    }
}
