<?php

namespace App\Services\Cache;

use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use App\Models\Page;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class PageCacheService
{
    private int $cachedTTLOneDay = 86400;

    private int $cachedTTLThreeMin = 300;

    private int $perPage = 5000;

    private string $mainTag = CacheHelper::TAG_PAGE;

    private string $secondKey = CacheHelper::KEY_PAGE;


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
        return Page::query()
            ->where('is_published', true);
    }


    public function dbLastPageNo(?int $perPage = null): int
    {
        return (int) ceil(
            $this->generalQueryRecords()->count()
            /
            $this->getPerPage($perPage)
        );
    }


    private function dbRecords(Request $request, ?int $perPage = null): LengthAwarePaginator
    {
        return $this->generalQueryRecords()
            ->orderBy('id', 'asc')
            ->paginate(
                $this->getPerPage(
                    $request->input('per_page', $perPage)
                )
            );
    }


    private function dbRecordByIdOrSlug(string|int $idOrSlug): Page
    {
        return Page::query()
            ->where(function ($query) use ($idOrSlug) {
                $query->where('id', $idOrSlug)
                    ->orWhere('slug', $idOrSlug);
            })
            ->firstOrFail();
    }


    private function dbRecordSlugTree(string $slugTree): Page
    {
        return Page::query()
            ->where('slug_tree', $slugTree)
            ->firstOrFail();
    }


    private function dbRecordUseAs(string $useAs): Page
    {
        return Page::query()
            ->where('default_use_as', $useAs)
            ->firstOrFail();
    }


    public function getLastPageNo(string $key, ?int $cachedTTL = null): int
    {
        $cacheKey = CacheHelper::cacheKeyGenerateForLastPageNo(
            $key,
            $this->secondKey
        );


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


    public function getRecords( string $key, Request $request, ?int $cachedTTL = null ): LengthAwarePaginator {

        $cacheKey = CacheHelper::cacheKeyGenerateForRecordsFilter(
            $key,
            $this->secondKey,
            $request
        );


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


    public function getRecordBySlugTree(string $key, string $slugTree, ?int $cachedTTL = null ): Page {

        $cacheKey = CacheHelper::cacheKeyGenerateSingleRecordBySlugTree(
            $key,
            $this->secondKey,
            $slugTree
        );


        $record = CacheServerHelper::getCachedData(
            $cacheKey,
            [
                $this->mainTag,
                $key
            ]
        );


        if (!$record) {

            $record = $this->dbRecordSlugTree(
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


    public function getRecordBySlug( string $key, string $slug, ?int $cachedTTL = null ): Page {

        $cacheKey = CacheHelper::cacheKeyGenerateSingleRecordBySlug(
            $key,
            $this->secondKey,
            $slug
        );


        $record = CacheServerHelper::getCachedData(
            $cacheKey,
            [
                $this->mainTag,
                $key
            ]
        );


        if (!$record) {

            $record = $this->dbRecordByIdOrSlug(
                $slug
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


    public function getRecordById( string $key, string|int $id, ?int $cachedTTL = null): Page {


        $cacheKey = CacheHelper::cacheKeyGenerateSingleRecordById(
            $key,
            $this->secondKey,
            $id
        );


        $record = CacheServerHelper::getCachedData(
            $cacheKey,
            [
                $this->mainTag,
                $key
            ]
        );


        if (!$record) {

            $record = $this->dbRecordByIdOrSlug(
                $id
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


    public function getRecordByUseAs(string $key, string $useAs, ?int $cachedTTL = null): Page {


        $cacheKey = CacheHelper::cacheKeyGenerateSingleRecordByUseAs(
            $key,
            $this->secondKey,
            $useAs
        );


        $record = CacheServerHelper::getCachedData(
            $cacheKey,
            [
                $this->mainTag,
                $key
            ]
        );


        if (!$record) {

            $record = $this->dbRecordUseAs(
                $useAs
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
}
