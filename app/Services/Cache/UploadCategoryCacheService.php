<?php

namespace App\Services\Cache;

use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use App\Models\UploadCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;

class UploadCategoryCacheService
{
    private int $perPage = 5000;
    private int $cachedTTL = 86400;

    public function isConnected(): bool
    {
        return CacheHelper::canUseTags() && CacheServerHelper::isConnected();
    }

    public function clearCached(): void
    {
        CacheHelper::clearCachedByTag(CacheHelper::MODEL_UPLOAD_CATEGORY);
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
        return (int) ceil($this->generalQueryRecords()->count() / $this->getPerPage($perPage));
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

    private function dbRecordBySlugTree(string $slugTree): UploadCategory
    {
        return UploadCategory::with(['parent', 'bloodline'])
            ->where('is_active', true)
            ->where('slug_tree', $slugTree)
            ->firstOrFail();
    }


    private function dbRecordBySlugOrId(string|int $slugOrId): UploadCategory
    {
        return UploadCategory::with(['parent', 'bloodline'])
            ->where('is_active', true)
            ->where(function ($query) use ($slugOrId) {
                $query->where('slug', $slugOrId)
                    ->orWhere('id', $slugOrId);
            })
            ->firstOrFail();
    }

    public function getLastPageNo(string $key, ?int $cachedTTL = null): int
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_UPLOAD_CATEGORY, 'last-page');
        $cacheTags = CacheHelper::scopeEntityTags($key, CacheHelper::MODEL_UPLOAD_CATEGORY);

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
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_UPLOAD_CATEGORY, 'index', params: [
            'input' => CacheHelper::requestFingerprint($request),
            'path' => Paginator::resolveCurrentPath(),
            'page' => Paginator::resolveCurrentPage(),
        ]);
        $cacheTags = CacheHelper::scopeEntityTags($key, CacheHelper::MODEL_UPLOAD_CATEGORY);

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

    public function getRecordBySlugTree(string $key, string $slugTree, ?int $cachedTTL = null): UploadCategory
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_UPLOAD_CATEGORY, 'by-slug-tree', $slugTree);
        $cacheTags = CacheHelper::scopeEntityTags($key, CacheHelper::MODEL_UPLOAD_CATEGORY);

        $record = CacheHelper::getCachedData(
            $cacheKey,
            $cacheTags
        );

        if (! $record) {
            $record = $this->dbRecordBySlugTree(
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

    public function getRecordBySlug(string $key, string $slug, ?int $cachedTTL = null): UploadCategory
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_UPLOAD_CATEGORY, 'by-slug', $slug);
        $cacheTags = CacheHelper::scopeEntityTags($key, CacheHelper::MODEL_UPLOAD_CATEGORY);

        $record = CacheHelper::getCachedData(
            $cacheKey,
            $cacheTags
        );

        if (! $record) {
            $record = $this->dbRecordBySlugOrId($slug);

            CacheHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? $this->cachedTTL,
                $cacheTags
            );
        }

        return $record;
    }

    public function getRecordById(string $key, string|int $id, ?int $cachedTTL = null): UploadCategory
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_UPLOAD_CATEGORY, 'show', $id);
        $cacheTags = CacheHelper::scopeEntityTags($key, CacheHelper::MODEL_UPLOAD_CATEGORY);

        $record = CacheHelper::getCachedData(
            $cacheKey,
            $cacheTags
        );

        if (! $record) {
            $record = $this->dbRecordBySlugOrId($id);

            CacheHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? $this->cachedTTL,
                $cacheTags
            );
        }

        return $record;
    }

    public function recordDescendantIds(UploadCategory $record): array
    {
        return $record
            ->descendantsAndSelf()
            ->where('is_active', true)
            ->pluck('id')
            ->toArray();
    }
}
