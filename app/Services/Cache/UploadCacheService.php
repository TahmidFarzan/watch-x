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
use Illuminate\Pagination\Paginator;

class UploadCacheService
{
    private int $cachedTTL = 300;

    private int $perPage     = 5000;
    private int $recordLimit = 1000;

    private UploadCategoryCacheService $uploadCategoryCacheService;
    private UploadTagCacheService $uploadTagCacheService;

    public function __construct(UploadCategoryCacheService $uploadCategoryCacheService, UploadTagCacheService $uploadTagCacheService)
    {
        $this->uploadCategoryCacheService = $uploadCategoryCacheService;
        $this->uploadTagCacheService      = $uploadTagCacheService;
    }

    public function isConnected(): bool
    {
        return CacheHelper::canUseTags() && CacheServerHelper::isConnected();
    }

    public function clearCached(): void
    {
        CacheHelper::clearCachedByTag(CacheHelper::MODEL_UPLOAD);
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
                    CacheHelper::SCOPE_UPLOAD_FILTER,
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
                ->appends(array_diff_key(request()->query(), ['_token' => true]));
        }

        return $query
            ->orderBy('id', 'desc')
            ->paginate($perPage)
            ->appends($request->except('_token'));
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
                    CacheHelper::SCOPE_UPLOAD_FILTER,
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
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_UPLOAD, 'last-page');
        $cacheTags = CacheHelper::scopeEntityTags($key, CacheHelper::MODEL_UPLOAD);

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

    public function getLatest(string $key, ?int $limit = null): Collection
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_UPLOAD, 'latest', params: $limit === null ? [] : ['limit' => $limit]);
        $cacheTags = CacheHelper::scopeEntityTags($key, CacheHelper::MODEL_UPLOAD);

        $records = CacheHelper::getCachedData(
            $cacheKey,
            $cacheTags
        );

        if ($records === null) {
            $records = $this->dbLatest($limit);
            CacheHelper::cachedData(
                $cacheKey,
                $records,
                $this->cachedTTL,
                $cacheTags
            );
        }

        return $records;
    }

    public function getRecords(string $key, ?Request $request, UploadCategory|UploadTag|null $filterModel = null, ?int $perPage = null, bool $useCursurPagination = false, ?int $cachedTTL = null): LengthAwarePaginator|CursorPaginator
    {
        $filters = [
            'input' => CacheHelper::requestFingerprint($request),
            'filter-model' => match (true) {
                $filterModel instanceof UploadCategory => CacheHelper::MODEL_UPLOAD_CATEGORY,
                $filterModel instanceof UploadTag => CacheHelper::MODEL_UPLOAD_TAG,
                default => null,
            },
            'filter-id' => $filterModel?->getKey(),
        ];
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_UPLOAD, 'index', params: $filters + [
            'per-page' => $perPage,
            'pagination' => $useCursurPagination ? 'cursor' : 'offset',
            'path' => Paginator::resolveCurrentPath(),
            'position' => $useCursurPagination
                ? CursorPaginator::resolveCurrentCursor()?->encode()
                : Paginator::resolveCurrentPage(),
        ]);
        $cacheTags = CacheHelper::scopeEntityTags($key, CacheHelper::MODEL_UPLOAD, CacheHelper::MODEL_UPLOAD_CATEGORY, CacheHelper::MODEL_UPLOAD_TAG);

        $records = CacheHelper::getCachedData(
            $cacheKey,
            $cacheTags
        );

        if ($records === null) {
            $records = $this->dbRecords($request, $filterModel, $perPage, $useCursurPagination);
            CacheHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? $this->cachedTTL,
                $cacheTags
            );
        }

        return $records;
    }

    public function getRecordsLimit(string $key, ?Request $request, UploadCategory|UploadTag|null $filterModel = null, int $limit = 15, ?int $cachedTTL = null): Collection
    {
        $filters = [
            'input' => CacheHelper::requestFingerprint($request),
            'filter-model' => match (true) {
                $filterModel instanceof UploadCategory => CacheHelper::MODEL_UPLOAD_CATEGORY,
                $filterModel instanceof UploadTag => CacheHelper::MODEL_UPLOAD_TAG,
                default => null,
            },
            'filter-id' => $filterModel?->getKey(),
        ];
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_UPLOAD, 'limited', params: $filters + ['limit' => $limit]);
        $cacheTags = CacheHelper::scopeEntityTags($key, CacheHelper::MODEL_UPLOAD, CacheHelper::MODEL_UPLOAD_CATEGORY, CacheHelper::MODEL_UPLOAD_TAG);

        $records = CacheHelper::getCachedData(
            $cacheKey,
            $cacheTags
        );

        if ($records === null) {
            $records = $this->dbRecordsLimit(
                $request,
                $filterModel,
                $limit,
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

    public function getFallbackRecords(string $key, int $poolLimit = 35, int $limit = 15, ?int $cachedTTL = null): Collection
    {
        $cachedTTL = $cachedTTL ?? $this->cachedTTL;

        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_UPLOAD, 'fallback', params: ['pool-limit' => $poolLimit, 'limit' => $limit]);
        $cacheTags = CacheHelper::scopeEntityTags($key, CacheHelper::MODEL_UPLOAD, CacheHelper::MODEL_UPLOAD_CATEGORY, CacheHelper::MODEL_UPLOAD_TAG);

        $records = CacheHelper::getCachedData(
            $cacheKey,
            $cacheTags
        );

        if ($records === null) {
            $records = $this->dbFallbackRecords($poolLimit, $limit);

            CacheHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? $this->cachedTTL,
                $cacheTags
            );
        }

        return $records;
    }

    public function getRecord(string $key, string $slug, ?int $cachedTTL = null): Upload
    {
        $cachedTTL = $cachedTTL ?? $this->cachedTTL;

        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_UPLOAD, 'by-slug', $slug);
        $cacheTags = CacheHelper::scopeEntityTags($key, CacheHelper::MODEL_UPLOAD, CacheHelper::MODEL_UPLOAD_CATEGORY, CacheHelper::MODEL_UPLOAD_TAG, CacheHelper::MODEL_UPLOAD_DOWNLOAD_LINK, CacheHelper::MODEL_UPLOAD_DOWNLOAD_RESOLUTION);

        $record = CacheHelper::getCachedData($cacheKey, $cacheTags);

        if ($record == null) {
            $record = $this->dbRecord($slug);

            CacheHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL,
                $cacheTags
            );
        }

        return $record;
    }
}
