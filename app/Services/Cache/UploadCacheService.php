<?php

namespace App\Services\Cache;

use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use App\Models\Upload;
use App\Models\UploadCategory;
use App\Models\UploadTag;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Pagination\CursorPaginator;
use Illuminate\Pagination\LengthAwarePaginator;

class UploadCacheService
{
    private int $cachedTTL = 300;

    private int $perPage     = 5000;
    private int $recordLimit = 1000;

    private string $mainTag   = CacheHelper::TAG_UPLOAD;
    private string $secondKey = CacheHelper::KEY_UPLOAD;

    private UploadCategoryCacheService $uploadCategoryCacheService;
    private UploadTagCacheService $uploadTagCacheService;

    public function __construct(UploadCategoryCacheService $uploadCategoryCacheService, UploadTagCacheService $uploadTagCacheService)
    {
        $this->uploadCategoryCacheService = $uploadCategoryCacheService;
        $this->uploadTagCacheService      = $uploadTagCacheService;
    }

    public function isConnected(): bool
    {
        return CacheServerHelper::isConnected();
    }

    public function clearCached(): void
    {
        CacheServerHelper::clearCachedByTag([CacheHelper::TAG_UPLOAD, $this->mainTag]);
        CacheServerHelper::clearCachedByTag([CacheHelper::TAG_FEED, $this->mainTag]);
        CacheServerHelper::clearCachedByTag([CacheHelper::TAG_PAGE, $this->mainTag]);
        CacheServerHelper::clearCachedByTag([CacheHelper::TAG_SITEMAP, $this->mainTag]);
    }

    private function getPerPage(?int $perPage = null): int
    {
        return $perPage ?? $this->perPage;
    }

    public function dbLastPageNo(?int $perPage = null): int
    {
        $perPage = $perPage ?? $this->getPerPage();
        return (int) ceil(Upload::where('is_active', true)->count() / $perPage);
    }

    public function dbRecord(string $slug): Upload
    {
        return Upload::with([
            'uploadCategory',
            'uploadTags',
            "uploadDownloadLinks",
            "uploadDownloadLinks.uploadDownloadResolution",
        ])->where('is_active', true)->where("slug", $slug)->firstOrFail();
    }

    public function dbFallbackRecords(int $poolLimit = 35, int $limit = 15): Collection
    {
        $latestIds = Upload::query()
            ->where('is_active', true)
            ->orderByDesc('id')
            ->limit($poolLimit)
            ->pluck('id');

        return Upload::with([
            'uploadCategory',
            'uploadTags',
        ])
            ->where("is_active", true)
            ->whereIn('id', $latestIds)
            ->inRandomOrder()
            ->limit($limit)
            ->get();
    }

    public function dbRecords(?Request $request, UploadCategory|UploadTag|null $filterModel = null, ?int $perPage = null, bool $useCursurPagination = false): LengthAwarePaginator|CursorPaginator
    {
        $request ??= new Request();

        $perPage = $this->getPerPage($request->input("per_page", $perPage));

        $query = Upload::with([
            'uploadCategory',
            'uploadTags',
        ]);

        if (
            $request->filled('upload_category_id')
            || $filterModel instanceof UploadCategory
        ) {
            $uploadCategoryId = $request->input(
                'upload_category_id',
                $filterModel instanceof UploadCategory ? $filterModel->id : null
            );

            if ($uploadCategoryId) {
                $uploadCategory = $this->uploadCategoryCacheService->getRecordById(
                    $this->secondKey,
                    $uploadCategoryId,
                    $this->cachedTTL
                );

                if ($uploadCategory) {
                    $query->whereIn(
                        'upload_category_id',
                        $this->uploadCategoryCacheService->recordDescendantIds($uploadCategory)
                    );
                }
            }
        }

        if (
            $request->filled('upload_tag_id')
            || $filterModel instanceof UploadTag
        ) {
            $uploadTagId = $request->input(
                'upload_tag_id',
                $filterModel instanceof UploadTag ? $filterModel->id : null
            );

            if ($uploadTagId) {
                $query->whereHas('uploadTags', function ($q) use ($uploadTagId) {
                    $q->where('upload_tag_id', $uploadTagId);
                });
            }
        }

        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('brief', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('is_trending')) {
            $query->where('is_trending', $request->boolean('is_trending'));
        }

        if ($request->filled('is_populer') && $request->boolean('is_populer')) {
            $query->popular();
        }

        if ($request->filled('is_latest_release') && $request->boolean('is_latest_release')) {
            $query->latestRelease();
        }

        if ($request->filled('is_latest_added') && $request->boolean('is_latest_added')) {
            $query->latestAdded();
        }

        $query->where('is_active', true);

        if ($useCursurPagination) {
            return $query
                ->orderBy('id')
                ->cursorPaginate($perPage)
                ->withQueryString();
        }

        return $query
            ->orderBy('id', 'desc')
            ->paginate($perPage)
            ->appends($request->all());
    }

    public function dbRecordsLimit(?Request $request, UploadCategory|UploadTag|null $filterModel = null, int $limit = 15): Collection
    {
        $request ??= new Request();

        $query = Upload::with([
            'uploadCategory',
            'uploadTags',
        ]);

        if (
            $request->filled('upload_category_id')
            || $filterModel instanceof UploadCategory
        ) {
            $uploadCategoryId = $request->input(
                'upload_category_id',
                $filterModel instanceof UploadCategory ? $filterModel?->id : null
            );

            if ($uploadCategoryId) {
                $uploadCategory = $this->uploadCategoryCacheService->getRecordById(
                    $this->secondKey,
                    $uploadCategoryId,
                    $this->cachedTTL
                );

                if ($uploadCategory) {
                    $query->whereIn(
                        'upload_category_id',
                        $this->uploadCategoryCacheService->recordDescendantIds($uploadCategory)
                    );
                }
            }
        }

        if (
            $request->filled('upload_tag_id')
            || $filterModel instanceof UploadTag
        ) {
            $uploadTagId = $request->input(
                'upload_tag_id',
                $filterModel instanceof UploadTag ? $filterModel?->id : null
            );

            if ($uploadTagId) {
                $query->whereHas('uploadTags', function ($q) use ($uploadTagId) {
                    $q->where('upload_tag_id', $uploadTagId);
                });
            }
        }

        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('brief', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('is_trending')) {
            $query->where('is_trending', $request->boolean('is_trending'));
        }

        if ($request->filled('is_populer') && $request->boolean('is_populer')) {
            $query->popular();
        }

        if ($request->filled('is_latest_release') && $request->boolean('is_latest_release')) {
            $query->latestRelease();
        }

        if ($request->filled('is_latest_added') && $request->boolean('is_latest_added')) {
            $query->latestAdded();
        }

        return $query
            ->where('is_active', true)
            ->orderBy('id', 'desc')
            ->limit($limit)
            ->get();
    }

    public function dbLatest(?int $limit = null): Collection
    {
        $uploads = Upload::where('is_active', true)->orderBy('id', 'desc');

        return $uploads->take($limit ?? $this->recordLimit)->get();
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
                $key,
            ]
        );

        if ($lastPage === null) {

            $lastPage = $this->dbLastPageNo();

            CacheServerHelper::cachedData(
                $cacheKey,
                $lastPage,
                $cachedTTL ?? $this->cachedTTL,
                [
                    $this->mainTag,
                    $key,
                ]
            );
        }

        return (int) $lastPage;
    }

    public function getLatest(string $key, ?int $limit = null): Collection
    {
        $cacheKey = CacheHelper::cacheKeyGenerateLatestUpload(
            $key,
            $this->secondKey,
            $limit
        );

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            [$this->mainTag, $this->mainTag]
        );

        if ($records === null) {
            $records = $this->dbLatest($limit);
            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $this->cachedTTL,
                [$this->mainTag, $this->mainTag]
            );
        }

        return $records;
    }

    public function getRecords(string $key, ?Request $request, UploadCategory|UploadTag|null $filterModel = null, ?int $perPage = null, bool $useCursurPagination = false, ?int $cachedTTL = null): LengthAwarePaginator|CursorPaginator
    {
        $cacheKey = CacheHelper::cacheKeyGenerateUpload(
            $key,
            $this->secondKey,
            $request,
            $filterModel,
            $perPage
        );

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            [$this->mainTag, $key]
        );

        if ($records === null) {
            $records = $this->dbRecords($request, $filterModel, $perPage, $useCursurPagination);
            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? $this->cachedTTL,
                [$this->mainTag, $key]
            );
        }

        return $records;
    }

    public function getRecordsLimit(string $key, ?Request $request, UploadCategory|UploadTag|null $filterModel = null, int $limit = 15, ?int $cachedTTL = null): Collection
    {
        $cacheKey = CacheHelper::cacheKeyGenerateUpload(
            $key,
            $this->secondKey,
            $request,
            $filterModel,
            $limit
        );

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            [$this->mainTag, $key]
        );

        if ($records === null) {
            $records = $this->dbRecordsLimit(
                $request,
                $filterModel,
                $limit,
            );

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? $this->cachedTTL,
                [$this->mainTag, $key]
            );
        }

        return $records;
    }

    public function getFallbackRecords(string $key, int $poolLimit = 35, int $limit = 15, ?int $cachedTTL = null): Collection
    {
        $cachedTTL = $cachedTTL ?? $this->cachedTTL;

        $cacheKey = CacheHelper::cacheKeyGenerateFallbackUpload($key, $this->secondKey);

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            [$this->mainTag, $key]
        );

        if ($records === null) {
            $records = $this->dbFallbackRecords($poolLimit, $limit);

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? $this->cachedTTL,
                [$this->mainTag, $key]
            );
        }

        return $records;
    }

    public function getRecord(string $key, string $slug, ?int $cachedTTL = null): Upload
    {
        $cachedTTL = $cachedTTL ?? $this->cachedTTL;

        $cacheKey = CacheHelper::cacheKeyGenerateSingleRecordBySlug($key, $this->secondKey, $slug);

        $cacheTags = [
            $this->mainTag,
            $key,
        ];

        $record = CacheServerHelper::getCachedData($cacheKey, $cacheTags);

        if ($record == null) {
            $record = $this->dbRecord($slug);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL,
                $cacheTags
            );
        }

        return $record;
    }
}
