<?php
namespace App\Services\Cache;

use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use App\Models\Page;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class PageCacheService
{
    private int $perPage = 5000;

    public $cachedTTLOneDayInSecond   = 86400;
    public $cachedTTLThreeMinInSecond = 300;

    protected string $mainTag = CacheHelper::TAG_PAGE;

    public function isConnected(): bool
    {
        return CacheServerHelper::isConnected();
    }

    public function clearCached(): void
    {
        CacheServerHelper::clearCachedByTag([CacheHelper::KEY_FEED, $this->mainTag]);
        CacheServerHelper::clearCachedByTag([CacheHelper::KEY_SITEMAP, $this->mainTag]);
        CacheServerHelper::clearCachedByTag([CacheHelper::TAG_PAGE, $this->mainTag]);
    }

    private function getPerPage(array $filters = []): int
    {
        $perPage = (int) ($filters['per_page'] ?? $filters['perPage'] ?? $this->perPage);

        return $perPage > 0 ? $perPage : $this->perPage;
    }

    private function getPage(array $filters = []): int
    {
        $page = (int) ($filters['page'] ?? 1);

        return $page > 0 ? $page : 1;
    }

    private function normalizeFilters(array $filters = [], array $except = []): array
    {
        foreach ($except as $key) {
            unset($filters[$key]);
        }

        $filters = array_filter($filters, function ($value) {
            return $value !== null && $value !== '';
        });

        ksort($filters);

        return $filters;
    }

    private function filterHash(array $filters = [], array $except = []): string
    {
        $filters = $this->normalizeFilters($filters, $except);

        return md5(json_encode($filters));
    }

    private function queryRecords(array $filters = []): Builder
    {
        return Page::query()
            ->where("is_published", true)->orderBy('id', 'asc');
    }

    public function dbPagesCount(array $filters = []): int
    {
        return $this->queryRecords($filters)->count();
    }

    public function dbLastPageNo(array $filters = []): int
    {
        return (int) ceil($this->dbPagesCount($filters) / $this->getPerPage($filters));
    }

    private function dbPages(array $filters = []): LengthAwarePaginator
    {
        return $this->queryRecords($filters)->paginate(
            $this->getPerPage($filters),
            ['*'],
            'page',
            $this->getPage($filters)
        );
    }

    public function dbRecordBySlugTree(string $slugTree)
    {
        return Page::where('is_published', true)->where("is_default", false)->where("slug_tree", $slugTree)->firstOrFail();
    }

    public function dbRecordBySlug(string $slug)
    {
        return Page::where('is_published', true)->where("is_default", false)->where("slug", $slug)->firstOrFail();
    }

    public function dbRecordByUseAs(string $useAs)
    {
        return Page::where('is_published', true)->where("is_default", true)->where("default_use_as", $useAs)->firstOrFail();
    }

    public function cachedRecords(string $key, array $filters = []): void
    {
        $page = $this->getPage($filters);
        $hash = $this->filterHash($filters, ['page']);

        CacheServerHelper::cachedData(
            "{$key}:page:page-no:{$page}:{$hash}",
            $this->dbPages($filters),
            $this->cachedTTLOneDayInSecond,
            [$key, $this->mainTag]
        );
    }

    public function cachedRecordCount(string $key, array $filters = []): void
    {
        $hash = $this->filterHash($filters, ['page', 'per_page', 'perPage']);
        CacheServerHelper::cachedData(
            "{$key}:page:count:{$hash}",
            $this->dbPagesCount($filters),
            $this->cachedTTLOneDayInSecond,
            [$key, $this->mainTag]
        );
    }

    public function cachedLastPageNo(string $key, array $filters = []): void
    {
        $hash = $this->filterHash($filters, ['page']);

        CacheServerHelper::cachedData(
            "{$key}:page:last:page-no:{$hash}",
            $this->dbLastPageNo($filters),
            $this->cachedTTLOneDayInSecond,
            [$key, $this->mainTag]
        );
    }

    public function pagesCount(string $key, array $filters = []): int
    {
        $hash     = $this->filterHash($filters, ['page', 'per_page', 'perPage']);
        $cacheKey = "{$key}:page:count:{$hash}";

        $count = CacheServerHelper::getCachedData(
            $cacheKey,
            [$key, $this->mainTag]
        );

        if ($count === null) {
            $count = $this->dbPagesCount($filters);

            CacheServerHelper::cachedData(
                $cacheKey,
                $count,
                $this->cachedTTLOneDayInSecond,
                [$key, $this->mainTag]
            );
        }

        return (int) $count;
    }

    public function lastPageNo(string $key, array $filters = []): int
    {
        $hash     = $this->filterHash($filters, ['page']);
        $cacheKey = "{$key}:page:last-page-no:{$hash}";

        $lastPage = CacheServerHelper::getCachedData(
            $cacheKey,
            [$key, $this->mainTag]
        );

        if ($lastPage === null) {
            $lastPage = $this->dbLastPageNo($filters);

            CacheServerHelper::cachedData(
                $cacheKey,
                $lastPage,
                $this->cachedTTLOneDayInSecond,
                [$key, $this->mainTag]
            );
        }

        return (int) $lastPage;
    }

    public function pages(string $key, array $filters = []): LengthAwarePaginator
    {
        $page     = $this->getPage($filters);
        $hash     = $this->filterHash($filters, ['page']);
        $cacheKey = "{$key}:page:page-no:{$page}:{$hash}";

        $pages = CacheServerHelper::getCachedData(
            $cacheKey,
            [$key, $this->mainTag]
        );

        if ($pages === null) {
            $pages = $this->dbPages($filters);

            CacheServerHelper::cachedData(
                $cacheKey,
                $pages,
                $this->cachedTTLOneDayInSecond,
                [$key, $this->mainTag]
            );
        }

        return $pages;
    }

    public function recordBySlugTree(string $key, string $slugTree, int $cachedTTL): Page
    {
        $cachedTTL = $cachedTTL ?? $this->cachedTTLThreeMinInSecond;

        $safeSlugTreeForCache = str_replace('/', '_', trim($slugTree, '/'));

        $cacheKey = "{$key}:page:{$safeSlugTreeForCache}";

        $cacheTags = [
            $this->mainTag,
            $key,
            "{$this->mainTag}:{$safeSlugTreeForCache}",
        ];
        $record = CacheServerHelper::getCachedData($cacheKey, $cacheTags);

        if ($record == null) {
            $record = $this->dbRecordBySlugTree($slugTree);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? $this->cachedTTLOneDayInSecond,
                $cacheTags
            );
        }

        return $record;
    }

    public function recordBySlug(string $key, string $slug, int $cachedTTL): Page
    {
        $cachedTTL = $cachedTTL ?? $this->cachedTTLThreeMinInSecond;

        $cacheKey = "{$key}:page:{$slug}";

        $cacheTags = [
            $this->mainTag,
            $key,
            "{$this->mainTag}:{$slug}",
        ];
        $record = CacheServerHelper::getCachedData($cacheKey, $cacheTags);

        if ($record == null) {
            $record = $this->dbRecordBySlugTree($slug);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? $this->cachedTTLOneDayInSecond,
                $cacheTags
            );
        }

        return $record;
    }

    public function recordByUseAs(string $key, string $useAs, int $cachedTTL): Page
    {
        $cachedTTL = $cachedTTL ?? $this->cachedTTLThreeMinInSecond;

        $cacheKey = "{$key}:page:{$useAs}";

        $cacheTags = [
            $this->mainTag,
            $key,
            "{$this->mainTag}:{$useAs}",
        ];
        $record = CacheServerHelper::getCachedData($cacheKey, $cacheTags);

        if ($record == null) {
            $record = $this->dbRecordByUseAs($useAs);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? $this->cachedTTLOneDayInSecond,
                $cacheTags
            );
        }

        return $record;
    }
}
