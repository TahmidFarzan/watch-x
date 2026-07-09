<?php
namespace App\Services\Cache;

use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use App\Models\Page;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class PageCacheService
{
    private int $cachedTTLOneDay = 86400;

    private int $cachedTTLThreeMin = 300;

    private int $perPage = 5000;

    private string $mainTag   = CacheHelper::TAG_PAGE;
    private string $secondKey = CacheHelper::KEY_PAGE;

    public function isConnected(): bool
    {
        return CacheServerHelper::isConnected();
    }

    public function clearCached(): void
    {
        CacheServerHelper::clearCachedByTag([$this->mainTag, CacheHelper::TAG_PAGE]);
        CacheServerHelper::clearCachedByTag([$this->mainTag, CacheHelper::TAG_SITEMAP]);
        CacheServerHelper::clearCachedByTag([$this->mainTag, CacheHelper::TAG_FEED]);
    }

    private function getPerPage(): int
    {
        return $this->perPage;
    }

    private function getPage(int $page = 1): int
    {
        return $page > 0 ? $page : 1;
    }

    private function queryPages(): Builder
    {
        return Page::query()
            ->with('language')
            ->where('is_published', true)
            ->orderBy('id', 'asc');
    }

    public function dbRecordCount(): int
    {
        return $this->queryPages()->count();
    }

    public function dbLastPageNo(): int
    {
        return (int) ceil($this->dbRecordCount() / $this->getPerPage());
    }

    private function dbRecords(int $page = 1): LengthAwarePaginator
    {
        return $this->queryPages()->paginate(
            $this->getPerPage(),
            ['*'],
            'page',
            $this->getPage($page)
        );
    }

    private function dbRecordByIdOrSlug(string | int $idOrSlug): Page
    {
        return Page::where('id', $idOrSlug)
            ->orWhere('slug', $idOrSlug)
            ->firstOrFail();
    }

    private function dbRecordSlugTree(string $slugTree): Page
    {
        return Page::where('slug_tree', $slugTree)->firstOrFail();
    }

    private function dbRecordUseAs(string $useAs): Page
    {
        return Page::where('default_use_as', $useAs)->firstOrFail();
    }

    public function cachedRecords(string $key, int $page = 1): void
    {
        $cachedKey = $this->cacheKeyGenerate(
            $key,
            true,
            false,
            false,
            $page
        );
        CacheServerHelper::cachedData(
            $cachedKey,
            $this->dbRecords($page),
            $this->cachedTTLOneDay,
            [$this->mainTag, $key]
        );
    }

    public function cachedRecordCount(string $key): void
    {
        $cachedKey = $this->cacheKeyGenerate(
            $key,
            false,
            true,
            false,
            null
        );
        CacheServerHelper::cachedData(
            $cachedKey,
            $this->dbRecordCount(),
            $this->cachedTTLOneDay,
            [$this->mainTag, $key]
        );
    }

    public function cachedLastPageNo(string $key): void
    {
        $cachedKey = $this->cacheKeyGenerate(
            $key,
            false,
            false,
            true,
            null
        );
        CacheServerHelper::cachedData(
            $cachedKey,
            $this->dbLastPageNo(),
            $this->cachedTTLOneDay,
            [$this->mainTag, $key]
        );
    }

    public function recordCount(string $key): int
    {
        $cacheKey = $this->cacheKeyGenerate(
            $key,
            false,
            true,
            false,
            null
        );

        $count = CacheServerHelper::getCachedData(
            $cacheKey,
            [$this->mainTag, $key]
        );

        if ($count === null) {
            $count = $this->dbRecordCount();

            CacheServerHelper::cachedData(
                $cacheKey,
                $count,
                $this->cachedTTLOneDay,
                [$this->mainTag, $key]
            );
        }

        return (int) $count;
    }

    public function lastPageNo(string $key): int
    {
        $cacheKey = $this->cacheKeyGenerate(
            $key,
            false,
            false,
            true,
            null
        );

        $lastPage = CacheServerHelper::getCachedData(
            $cacheKey,
            [$this->mainTag, $key]
        );

        if ($lastPage === null) {
            $lastPage = $this->dbLastPageNo();

            CacheServerHelper::cachedData(
                $cacheKey,
                $lastPage,
                $this->cachedTTLOneDay,
                [$this->mainTag, $key]
            );
        }

        return (int) $lastPage;
    }

    public function records(string $key, int $page = 1): LengthAwarePaginator
    {
        $cacheKey = $this->cacheKeyGenerate(
            $key,
            true,
            false,
            false,
            false,
            false,
            false,
            $page
        );

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            [$this->mainTag, $key]
        );

        if ($records === null) {
            $records = $this->dbRecords($page);

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $this->cachedTTLOneDay,
                [$this->mainTag, $key]
            );
        }

        return $records;
    }

    public function recordBySlugTree(string $key, string $slugTree, int $cachedTT): Page
    {
        $cachedTT = $cachedTT ?? $this->cachedTTLThreeMin;

        $cacheKey = $this->cacheKeyGenerate(
            $key,
            false,
            false,
            false,
            false,
            true,
            false,
            $slugTree
        );

        $record = CacheServerHelper::getCachedData(
            $cacheKey,
            [
                $key,
                $this->mainTag,
            ]
        );

        if (! $record) {
            $record = $this->dbRecordSlugTree($slugTree);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTT,
                [
                    $key,
                    $this->mainTag,
                ]
            );
        }

        return $record;
    }

    public function recordByIdOrSlug(string $key, int | string $idOrSlug, int $cachedTT): Page
    {
        $cachedTT = $cachedTT ?? $this->cachedTTLThreeMin;

        $cacheKey = $this->cacheKeyGenerateSingleRecord($key, $idOrSlug, null, null);

        $record = CacheServerHelper::getCachedData(
            $cacheKey,
            [
                $key,
                $this->mainTag,
            ]
        );

        if (! $record) {
            $record = $this->dbRecordByIdOrSlug($idOrSlug);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTT,
                [
                    $key,
                    $this->mainTag,
                ]
            );
        }

        return $record;
    }

    public function recordByUseAs(string $key, string $useAs, int $cachedTT): Page
    {
        $cachedTT = $cachedTT ?? $this->cachedTTLThreeMin;

        $cacheKey = $this->cacheKeyGenerateSingleRecord($key, null, null, $useAs);

        $record = CacheServerHelper::getCachedData(
            $cacheKey,
            [
                $key,
                $this->mainTag,
            ]
        );

        if (! $record) {
            $record = $this->dbRecordUseAs($useAs);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTT,
                [
                    $key,
                    $this->mainTag,
                ]
            );
        }

        return $record;
    }

    private function cacheKeyGenerate(
        string $key,
        bool $isPaging = false,
        bool $isKeyForCount = false,
        bool $isKeyForLastPageNo = false,
        int | string | null $attachParameter = null
    ): string {
        $cacheKey = "{$key}:{$this->secondKey}";

        if ($isPaging) {
            $cacheKey .= ":" . CacheHelper::PAGE_NO;
        }

        if ($isKeyForCount) {
            $cacheKey .= ":" . CacheHelper::KEY_COUNT;
        }

        if ($isKeyForLastPageNo) {
            $cacheKey .= ":" . CacheHelper::KEY_LAST_PAGE_NO;
        }

        if ($attachParameter) {
            $cacheKey .= ":{$attachParameter}";
        }

        return $cacheKey;
    }

    private function cacheKeyGenerateSingleRecord(string $key, string | int | null $slugOrId, string | null $slugTree, string | null $useAs)
    {
        $cacheKey = "{$key}:{$this->secondKey}:" . CacheHelper::KEY_BY_ID_OR_SLUG . ":{$slugOrId}";

        if ($slugOrId) {
            $cacheKey .= ":" . CacheHelper::KEY_BY_ID_OR_SLUG . ":{$slugOrId}";
        }

        if ($slugTree) {
            $safeSlugTreeForCache  = str_replace('/', '_', trim($slugTree, '/'));
            $cacheKey             .= ":" . CacheHelper::KEY_BY_SLUG_TREE . ":{$safeSlugTreeForCache}";
        }

        if ($useAs) {
            $cacheKey .= ":" . CacheHelper::KEY_BY_USE_AS . ":{$useAs}";
        }

        return $cacheKey;
    }
}
