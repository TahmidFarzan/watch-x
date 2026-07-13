<?php

namespace App\Services\Cache;

use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use App\Models\UploadCategory;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class UploadCategoryCacheService
{
    private int $cachedTTLOneDay = 86400;

    private int $cachedTTLThreeMin = 300;

    private string $mainTag = CacheHelper::TAG_UPLOAD_CATEGOERY;

    private string $secondKey = CacheHelper::KEY_UPLOAD_CATEGOERY;

    private int $perPage = 5000;

    public function isConnected(): bool
    {
        return CacheServerHelper::isConnected();
    }

    public function clearCached(): void
    {
        CacheServerHelper::clearCachedByTag([
            $this->mainTag,
            CacheHelper::TAG_PAGE
        ]);

        CacheServerHelper::clearCachedByTag([
            $this->mainTag,
            CacheHelper::TAG_SITEMAP
        ]);

        CacheServerHelper::clearCachedByTag([
            $this->mainTag,
            CacheHelper::TAG_FEED
        ]);
    }

    private function getPerPage(?int $perPage = null): int
    {
        return $perPage ?? $this->perPage;
    }

    private function generalQueryRecords(): Builder
    {
        return UploadCategory::query()
            ->where('is_active', true);
    }

    public function dbLastPageNo(?int $perPage = null): int
    {
        return (int) ceil($this->generalQueryRecords()->count()/$this->getPerPage($perPage));
    }

    private function dbRecords(Request $request,?int $perPage = null): LengthAwarePaginator
    {
        return $this->generalQueryRecords()
            ->orderBy('id', 'asc')
            ->paginate(
                $this->getPerPage(
                    $request->input('per_page', $perPage)
                )
            );
    }

    private function dbRecordBySlugTree(string $slugTree): UploadCategory
    {
        return UploadCategory::with(['parent', 'bloodline'])
            ->where('is_active', true)
            ->where('slug_tree', $slugTree)
            ->firstOrFail();
    }


    private function dbRecordBySlugOrId(string|int $slugOrId): UploadCategory
    {
        return UploadCategory::with([ 'parent', 'bloodline'])
            ->where('is_active', true)
            ->where(function ($query) use ($slugOrId) {
                $query->where('slug', $slugOrId)
                    ->orWhere('id', $slugOrId);
            })
            ->firstOrFail();
    }

    public function getLastPageNo(string $key, ?int $cachedTTL = null): int
    {
        $cacheKey = CacheHelper::cacheKeyGenerateForLastPageNo($key,$this->secondKey);

        $lastPage = CacheServerHelper::getCachedData(
            $cacheKey,
            [
                $this->mainTag,
                $key
            ]
        );

        if ($lastPage === null) {

            $lastPage = $this->dbLastPageNo();

            CacheServerHelper::cachedData(
                $cacheKey,
                $lastPage,
                $cachedTTL ?? $this->cachedTTLOneDay,
                [
                    $this->mainTag,
                    $key
                ]
            );
        }


        return (int) $lastPage;
    }

    public function getRecords( string $key, Request $request, ?int $cachedTTL = null): LengthAwarePaginator {

        $cacheKey = CacheHelper::cacheKeyGenerateForRecordsFilter($key,$this->secondKey,$request);

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            [
                $this->mainTag,
                $key
            ]
        );

        if ($records === null) {

            $records = $this->dbRecords(
                $request
            );

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? $this->cachedTTLOneDay,
                [
                    $this->mainTag,
                    $key
                ]
            );
        }

        return $records;
    }

    public function getRecordBySlugTree( string $key, string $slugTree,  ?int $cachedTTL = null): UploadCategory {

        $cacheKey = CacheHelper::cacheKeyGenerateSingleRecordBySlugTree($key, $this->secondKey, $slugTree);

        $record = CacheServerHelper::getCachedData(
            $cacheKey,
            [
                $this->mainTag,
                $key
            ]
        );


        if (!$record) {

            $record = $this->dbRecordBySlugTree(
                $slugTree
            );


            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? $this->cachedTTLThreeMin,
                [
                    $this->mainTag,
                    $key
                ]
            );
        }


        return $record;
    }

    public function getRecordBySlug( string $key,  string $slug, ?int $cachedTTL = null): UploadCategory {
        $cacheKey = CacheHelper::cacheKeyGenerateSingleRecordBySlug($key, $this->secondKey, $slug);

        $record = CacheServerHelper::getCachedData(
            $cacheKey,
            [
                $this->mainTag,
                $key
            ]
        );

        if (!$record) {

            $record = $this->dbRecordBySlugOrId( $slug);


            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? $this->cachedTTLOneDay,
                [
                    $this->mainTag,
                    $key
                ]
            );
        }


        return $record;
    }

    public function getRecordById( string $key,  string|int $id, ?int $cachedTTL = null): UploadCategory {


        $cacheKey = CacheHelper::cacheKeyGenerateSingleRecordById($key, $this->secondKey, $id);


        $record = CacheServerHelper::getCachedData(
            $cacheKey,
            [
                $this->mainTag,
                $key
            ]
        );


        if (!$record) {

            $record = $this->dbRecordBySlugOrId( $id );


            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? $this->cachedTTLThreeMin,
                [
                    $this->mainTag,
                    $key
                ]
            );
        }


        return $record;
    }

    public function recordDescendantIds(UploadCategory $record): array {

        return $record
            ->descendantsAndSelf()
            ->where('is_active', true)
            ->pluck('id')
            ->toArray();
    }
}
