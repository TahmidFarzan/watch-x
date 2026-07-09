<?php
namespace App\Services\Cache;

use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use App\Models\UploadCategory;
use Illuminate\Pagination\LengthAwarePaginator;

class UploadCategoryCacheService
{
    private int $perPage = 5000;

    private int $cachedTTLOneDay   = 86400;
    private int $cachedTTLThreeMin = 300;

    private string $mainTag   = CacheHelper::TAG_UPLOAD_CATEGOERY;
    private string $secondKey = CacheHelper::KEY_UPLOAD_CATEGOERY;

    public function isConnected(): bool
    {
        return CacheServerHelper::isConnected();
    }

    public function clearCached(): void
    {
        CacheServerHelper::clearCachedByTag([$this->mainTag, CacheHelper::KEY_SITEMAP]);
        CacheServerHelper::clearCachedByTag([$this->mainTag, CacheHelper::TAG_FEED]);
        CacheServerHelper::clearCachedByTag([$this->mainTag, CacheHelper::TAG_PAGE]);
    }

    private function getPerPage(): int
    {
        return $this->perPage;
    }

    private function getPage(int $page = 1): int
    {
        return $page > 0 ? $page : 1;
    }

    public function dbRecordsCount(): int
    {
        return UploadCategory::where('is_active', true)->count();
    }

    public function dbLastPageNo(?int $perPage = null): int
    {
        $perPage = $perPage ?? $this->getPerPage();
        return (int) ceil($this->dbRecordsCount() / $perPage);
    }

    public function dbRecords(?int $perPage = null, int $page = 1): LengthAwarePaginator
    {
        $perPage = $perPage ?? $this->getPerPage();

        return UploadCategory::where('is_active', true)
            ->orderBy('id', 'asc')
            ->paginate($perPage, ['*'], 'page', $this->getPage($page));
    }

    public function dbRecordBySlugTree(string $slugTree): UploadCategory
    {
        return UploadCategory::with([
            'parent',
            'bloodline',
        ])->where('is_active', true)->where("slug_tree", $slugTree)->firstOrFail();
    }

    public function dbRecordBySlugOrId(string $slugOrId): UploadCategory
    {
        return UploadCategory::with([
            'parent',
            'bloodline',
        ])->where('is_active', true)->where("slug", $slugOrId)->orWhere("id", $slugOrId)->firstOrFail();
    }

    public function cachedRecords(string $key, ?int $perPage = null, int $page = 1): void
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
            $this->dbRecords($perPage, $page),
            $this->cachedTTLOneDay,
            [$this->mainTag, $key]
        );
    }

    public function cachedRecordsCount(string $key): void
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
            $this->dbRecordsCount(),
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

    public function recordsCount(string $key): int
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
            $count = $this->dbRecordsCount();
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

    public function records(string $key, ?int $perPage = null, int $page = 1): LengthAwarePaginator
    {
        $cacheKey = $this->cacheKeyGenerate(
            $key,
            true,
            false,
            false,
            $page
        );

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            [$this->mainTag, $key]
        );

        if ($records === null) {
            $records = $this->dbRecords($perPage, $page);
            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $this->cachedTTLOneDay,
                [$this->mainTag, $key]
            );
        }

        return $records;
    }

    public function recordBySlugTree(string $key, string $slugTree, int $cachedTTL = 300): UploadCategory
    {
        $cachedTTL = $cachedTTL ?? $this->cachedTTLThreeMin;

        $cacheKey = $this->cacheKeyGenerateSingleRecord($key, null, $slugTree);

        $cacheTags = [
            $this->mainTag,
            $key,
            "{$this->mainTag}",
        ];

        $record = CacheServerHelper::getCachedData($cacheKey, $cacheTags);

        if ($record == null) {
            $record = $this->dbRecordBySlugTree($slugTree);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL,
                $cacheTags
            );
        }

        return $record;
    }

    public function recordBySlugOrId(string $key, string $slugOrId, int $cachedTTL = 300): UploadCategory
    {
        $cachedTTL = $cachedTTL ?? $this->cachedTTLThreeMin;

        $cacheKey = $this->cacheKeyGenerateSingleRecord($key, $slugOrId, null);

        $cacheTags = [
            $this->mainTag,
            $key,
            "{$this->mainTag}:{$slugOrId}",
        ];

        $record = CacheServerHelper::getCachedData($cacheKey, $cacheTags);

        if ($record == null) {
            $record = $this->dbRecordBySlugOrId($slugOrId);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL,
                $cacheTags
            );
        }

        return $record;
    }

    public function recordDescendantIds(UploadCategory $record): array
    {
        return $record->descendantsAndSelf()->where('is_active', true)->pluck('id')->toArray();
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

    private function cacheKeyGenerateSingleRecord(string $key, string | int | null $slugOrId, string | null $slugTree)
    {
        $cacheKey = "{$key}:{$this->secondKey}:" . CacheHelper::KEY_BY_ID_OR_SLUG . ":{$slugOrId}";

        if ($slugOrId) {
            $cacheKey .= ":" . CacheHelper::KEY_BY_ID_OR_SLUG . ":{$slugOrId}";
        }

        if ($slugTree) {
            $safeSlugTreeForCache  = str_replace('/', '_', trim($slugTree, '/'));
            $cacheKey             .= ":" . CacheHelper::KEY_BY_SLUG_TREE . ":{$safeSlugTreeForCache}";
        }

        return $cacheKey;
    }
}
