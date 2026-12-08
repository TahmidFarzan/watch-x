<?php

namespace App\Services\Cache;

use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use App\Models\UploadTag;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;

class UploadTagCacheService
{
    private int $perPage   = 5000;
    private int $cachedTTL = 86400;

    public function isConnected(): bool
    {
        return CacheHelper::canUseTags() && CacheServerHelper::isConnected();
    }

    public function clearCached(): void
    {
        CacheHelper::clearCachedByTag(CacheHelper::MODEL_UPLOAD_TAG);
    }

    private function getPerPage(?int $perPage = null): int
    {
        return $perPage ?? $this->perPage;
    }

    private function generalQueryRecords(): Builder
    {
        return UploadTag::query()
            ->where('is_active', true);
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

    private function dbRecordBySlugOrId(string|int $slugOrId): UploadTag
    {
        return UploadTag::where('is_active', true)
            ->where(function ($query) use ($slugOrId) {
                $query->where('slug', $slugOrId)
                    ->orWhere('id', $slugOrId);
            })
            ->firstOrFail();
    }

    public function getLastPageNo(string $key, ?int $cachedTTL = null): int
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_UPLOAD_TAG, 'last-page');
        $cacheTags = CacheHelper::scopeEntityTags($key, CacheHelper::MODEL_UPLOAD_TAG);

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
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_UPLOAD_TAG, 'index', params: [
            'input' => CacheHelper::requestFingerprint($request),
            'path' => Paginator::resolveCurrentPath(),
            'page' => Paginator::resolveCurrentPage(),
        ]);
        $cacheTags = CacheHelper::scopeEntityTags($key, CacheHelper::MODEL_UPLOAD_TAG);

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

    public function getRecordBySlug(string $key, string $slug, ?int $cachedTTL = null): UploadTag
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_UPLOAD_TAG, 'by-slug', $slug);
        $cacheTags = CacheHelper::scopeEntityTags($key, CacheHelper::MODEL_UPLOAD_TAG);

        $record = CacheHelper::getCachedData(
            $cacheKey,
            $cacheTags
        );

        if (! $record) {
            $record = $this->dbRecordBySlugOrId(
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

    public function getRecordById(string $key, string|int $id, ?int $cachedTTL = null): UploadTag
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_UPLOAD_TAG, 'show', $id);
        $cacheTags = CacheHelper::scopeEntityTags($key, CacheHelper::MODEL_UPLOAD_TAG);

        $record = CacheHelper::getCachedData(
            $cacheKey,
            $cacheTags
        );

        if (! $record) {
            $record = $this->dbRecordBySlugOrId(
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
}
