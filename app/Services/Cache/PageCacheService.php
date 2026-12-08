<?php

namespace App\Services\Cache;

use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use App\Models\Page;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;

class PageCacheService
{
    private int $cachedTTL = 86400;

    private int $perPage = 5000;

    public function isConnected(): bool
    {
        return CacheHelper::canUseTags() && CacheServerHelper::isConnected();
    }

    public function clearCached(): void
    {
        CacheHelper::clearCachedByTag(CacheHelper::MODEL_PAGE);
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
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_PAGE, 'last-page');
        $cacheTags = CacheHelper::scopeEntityTags($key, CacheHelper::MODEL_PAGE);

        $lastPage = CacheHelper::getCachedData(
            $cacheKey,
            $cacheTags
        );

        if ($lastPage === null) {
            $lastPage = $this->dbLastPageNo();

            CacheHelper::cachedData(
                $cacheKey,
                $lastPage,
                $cachedTTL ?? $this->cachedTTL,
                $cacheTags
            );
        }

        return (int) $lastPage;
    }

    public function getRecords(string $key, Request $request, ?int $cachedTTL = null): LengthAwarePaginator
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_PAGE, 'index', params: [
            'input' => CacheHelper::requestFingerprint($request),
            'path' => Paginator::resolveCurrentPath(),
            'page' => Paginator::resolveCurrentPage(),
        ]);
        $cacheTags = CacheHelper::scopeEntityTags($key, CacheHelper::MODEL_PAGE);

        $records = CacheHelper::getCachedData(
            $cacheKey,
            $cacheTags
        );

        if ($records === null) {
            $records = $this->dbRecords(
                $request
            );

            CacheHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? $this->cachedTTL,
                $cacheTags
            );
        }

        return $records;
    }

    public function getRecordBySlugTree(string $key, string $slugTree, ?int $cachedTTL = null): Page
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_PAGE, 'by-slug-tree', $slugTree);
        $cacheTags = CacheHelper::scopeEntityTags($key, CacheHelper::MODEL_PAGE);

        $record = CacheHelper::getCachedData(
            $cacheKey,
            $cacheTags
        );

        if (! $record) {
            $record = $this->dbRecordSlugTree(
                $slugTree
            );

            CacheHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? $this->cachedTTL,
                $cacheTags
            );
        }

        return $record;
    }

    public function getRecordBySlug(string $key, string $slug, ?int $cachedTTL = null): Page
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_PAGE, 'by-slug', $slug);
        $cacheTags = CacheHelper::scopeEntityTags($key, CacheHelper::MODEL_PAGE);

        $record = CacheHelper::getCachedData(
            $cacheKey,
            $cacheTags
        );

        if (! $record) {
            $record = $this->dbRecordByIdOrSlug(
                $slug
            );

            CacheHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? $this->cachedTTL,
                $cacheTags
            );
        }

        return $record;
    }

    public function getRecordById(string $key, string|int $id, ?int $cachedTTL = null): Page
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_PAGE, 'show', $id);
        $cacheTags = CacheHelper::scopeEntityTags($key, CacheHelper::MODEL_PAGE);

        $record = CacheHelper::getCachedData(
            $cacheKey,
            $cacheTags
        );

        if (! $record) {
            $record = $this->dbRecordByIdOrSlug(
                $id
            );

            CacheHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? $this->cachedTTL,
                $cacheTags
            );
        }

        return $record;
    }

    public function getRecordByUseAs(string $key, string $useAs, ?int $cachedTTL = null): Page
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_PAGE, 'by-use-as', $useAs);
        $cacheTags = CacheHelper::scopeEntityTags($key, CacheHelper::MODEL_PAGE);

        $record = CacheHelper::getCachedData(
            $cacheKey,
            $cacheTags
        );

        if (! $record) {
            $record = $this->dbRecordUseAs(
                $useAs
            );

            CacheHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? $this->cachedTTL,
                $cacheTags
            );
        }

        return $record;
    }
}
