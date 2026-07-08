<?php
namespace App\Services\Cache;

use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use App\Models\Upload;
use App\Services\Cache\UploadCategoryCacheService;
use App\Services\Cache\UploadTagCacheService;
use Illuminate\Http\Request;

class UploadCacheService
{
    private $cachedTTLOneDayInSecond   = 86400;
    private $cachedTTLThreeMinInSecond = 300;

    private $perPage     = 5000;
    private $recordLimit = 1000;

    protected string $mainTag = CacheHelper::TAG_UPLOAD;

    public UploadCategoryCacheService $uploadCategoryCacheService;
    public UploadTagCacheService $uploadTagCacheService;

    public function __construct(UploadCategoryCacheService $uploadCategoryCacheService, UploadTagCacheService $uploadTagCacheService)
    {
        $this->uploadCategoryCacheService = $uploadCategoryCacheService;
        $this->uploadTagCacheService = $uploadTagCacheService;
    }

    public function isConnected()
    {
        return CacheServerHelper::isConnected();
    }

    public function clearCached()
    {
        CacheServerHelper::clearCachedByTag([CacheHelper::TAG_UPLOAD, $this->mainTag]);
        CacheServerHelper::clearCachedByTag([CacheHelper::TAG_FEED, $this->mainTag]);
        CacheServerHelper::clearCachedByTag([CacheHelper::TAG_PAGE, $this->mainTag]);
        CacheServerHelper::clearCachedByTag([CacheHelper::TAG_SITEMAP, $this->mainTag]);
    }

    public function dbRecordsCount()
    {
        return Upload::where('is_active', true)->count();
    }

    public function dbLastPageNo($perPage = null)
    {
        $perPage = $perPage ?? $this->perPage;
        return (int) ceil($this->dbRecordsCount() / $perPage);
    }

    public function dbRecord(string $slug)
    {
        return Upload::with([
            'uploadCategory',
            'uploadTags',
            "uploadDownloadLinks",
            "uploadDownloadLinks.uploadDownloadResolution",
        ])->where('is_active', true)->where("slug", $slug)->firstOrFail();
    }

    public function dbRecords($perPage = null, $page = 1)
    {
        $perPage = $perPage ?? $this->perPage;

        return Upload::where('is_active', true)
            ->orderBy('id', 'asc')
            ->paginate($perPage, ['*'], 'page', $page);
    }

    public function dbFallbackRecords($poolLimit = 35, $limit = 15)
    {
        $perPage = $perPage ?? $this->perPage;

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

    public function dbFilteredRecords(Request $request, $perPage = null, bool $useCursurPagination = false)
    {
        $perPage = $perPage ?? $this->perPage;

        $query = Upload::with([
            'uploadCategory',
            'uploadTags',
        ]);

        if ($request->filled('upload_category_id')) {
            $uploadCategory = $this->uploadCategoryById($request->input('upload_category_id'));

            if ($uploadCategory) {
                $uploadCategoryIds = $this->uploadCategoryDescendantIds($uploadCategory);
                $query->whereIn('upload_category_id', $uploadCategoryIds);
            }
        }

        if ($request->filled('upload_tag_id')) {
            $uploadTagId = $request->input('upload_tag_id');

            $query->whereHas('uploadTags', function ($q) use ($uploadTagId) {
                $q->where('upload_tag_id', $uploadTagId);
            });
        }

        if ($request->filled('upload_tag_ids')) {
            $uploadTagIds = (array) $request->input('upload_tag_ids');

            $query->whereHas('uploadTags', function ($q) use ($uploadTagIds) {
                $q->whereIn('upload_tag_id', $uploadTagIds);
            });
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

    public function dbFilterRecordsLimit(Request $request, int $limit = 15)
    {
        $query = Upload::with([
            'uploadCategory',
            'uploadTags',
        ]);

        if ($request->filled('upload_category_id')) {
            $uploadCategory = $this->uploadCategoryById($request->input('upload_category_id'));

            if ($uploadCategory) {
                $uploadCategoryIds = $this->uploadCategoryDescendantIds($uploadCategory);
                $query->whereIn('upload_category_id', $uploadCategoryIds);
            }
        }

        if ($request->filled('upload_tag_id')) {
            $uploadTagId = $request->input('upload_tag_id');

            $query->whereHas('uploadTags', function ($q) use ($uploadTagId) {
                $q->where('upload_tag_id', $uploadTagId);
            });
        }

        if ($request->filled('upload_tag_ids')) {
            $uploadTagIds = (array) $request->input('upload_tag_ids');

            $query->whereHas('uploadTags', function ($q) use ($uploadTagIds) {
                $q->whereIn('upload_tag_id', $uploadTagIds);
            });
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

        return $query
            ->orderBy('id', 'desc')
            ->limit($limit)
            ->get();
    }

    public function dbFilteredRecordsForUploadCategory(Request $request, int | string $perPage, int | string $uploadCategoryId, bool $useCursurPagination = false)
    {
        $perPage = $perPage ?? $this->perPage;

        $query = Upload::with([
            'uploadCategory',
            'uploadTags',
        ]);

        if ($uploadCategoryId) {
            $uploadCategory = $this->uploadCategoryById($uploadCategoryId);

            if ($uploadCategory) {
                $uploadCategoryIds = $this->uploadCategoryDescendantIds($uploadCategory);
                $query->whereIn('upload_category_id', $uploadCategoryIds);
            }
        }

        if ($request->filled('upload_tag_id')) {
            $uploadTagId = $request->input('upload_tag_id');

            $query->whereHas('uploadTags', function ($q) use ($uploadTagId) {
                $q->where('upload_tag_id', $uploadTagId);
            });
        }

        if ($request->filled('upload_tag_ids')) {
            $uploadTagIds = (array) $request->input('upload_tag_ids');

            $query->whereHas('uploadTags', function ($q) use ($uploadTagIds) {
                $q->whereIn('upload_tag_id', $uploadTagIds);
            });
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

    public function dbFilteredRecordsForUploadTag(Request $request, int | string $perPage, int | string $uploadTagId, bool $useCursurPagination = false)
    {
        $perPage = $perPage ?? $this->perPage;

        $query = Upload::with([
            'uploadCategory',
            'uploadTags',
        ]);

        if ($request->filled('upload_category_id')) {
            $uploadCategory = $this->uploadCategoryById($request->input('upload_category_id'));

            if ($uploadCategory) {
                $uploadCategoryIds = $this->uploadCategoryDescendantIds($uploadCategory);
                $query->whereIn('upload_category_id', $uploadCategoryIds);
            }
        }

        if ($uploadTagId) {
            $query->whereHas('uploadTags', function ($q) use ($uploadTagId) {
                $q->where('upload_tag_id', $uploadTagId);
            });
        }

        if ($request->filled('upload_tag_ids')) {
            $uploadTagIds = (array) $request->input('upload_tag_ids');

            $query->whereHas('uploadTags', function ($q) use ($uploadTagIds) {
                $q->whereIn('upload_tag_id', $uploadTagIds);
            });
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

    public function dbLatest($recordLimit = null)
    {
        $uploads = Upload::where('is_active', true)
            ->orderBy('id', 'desc');

        if ($recordLimit !== null) {
            $recordLimit = max($recordLimit, $this->recordLimit);
            $uploads->take($recordLimit);
        }

        return $uploads->get();
    }

    public function cachedRecordsCount(string $key)
    {
        CacheServerHelper::cachedData(
            "{$key}:upload:count",
            $this->dbRecordsCount(),
            $this->cachedTTLOneDayInSecond,
            [$this->mainTag, $key]
        );
    }

    public function cachedRecordLastPageNo(string $key)
    {
        CacheServerHelper::cachedData(
            "{$key}:upload:last-page-no",
            $this->dbLastPageNo(),
            $this->cachedTTLOneDayInSecond,
            [$this->mainTag, $key]
        );
    }

    public function cachedRecords(string $key, $perPage = null, $page = 1)
    {
        CacheServerHelper::cachedData(
            "{$key}:upload:page:{$page}",
            $this->dbRecords($perPage, $page),
            $this->cachedTTLOneDayInSecond,
            [$this->mainTag, $key]
        );
    }

    public function cachedLatest(string $key)
    {
        CacheServerHelper::cachedData(
            "{$key}:upload:latest",
            $this->dbLatest(),
            $this->cachedTTLOneDayInSecond,
            [$this->mainTag, 'feed']
        );
    }

    public function recordsCount(string $key)
    {
        $cacheKey = "{$key}:upload:count";

        $count = CacheServerHelper::getCachedData(
            $cacheKey,
            [$this->mainTag, $key]
        );

        if ($count === null) {
            $count = $this->dbRecordsCount();
            CacheServerHelper::cachedData(
                $cacheKey,
                $count,
                $this->cachedTTLOneDayInSecond,
                [$this->mainTag, $key]
            );
        }

        return $count;
    }

    public function lastPageNo(string $key)
    {
        $cacheKey = "{$key}:upload:last-page-no";

        $lastPage = CacheServerHelper::getCachedData(
            $cacheKey,
            [$this->mainTag, $key]
        );

        if ($lastPage === null) {
            $lastPage = $this->dbLastPageNo();
            CacheServerHelper::cachedData(
                $cacheKey,
                $lastPage,
                $this->cachedTTLOneDayInSecond,
                [$this->mainTag, $key]
            );
        }

        return $lastPage;
    }

    public function latest(string $key, $recordLimit = null)
    {
        $cacheKey = "{$key}:upload:latest";

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            [$this->mainTag, 'feed']
        );

        if ($records === null) {
            $records = $this->dbLatest($recordLimit);
            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $this->cachedTTLOneDayInSecond,
                [$this->mainTag, 'feed']
            );
        }

        if ($recordLimit !== null) {
            $recordLimit = max($recordLimit, $this->recordLimit);
            $records     = collect($records)->take($recordLimit);
        }

        return $records;
    }

    public function records(string $key, $perPage = null, $page = 1)
    {
        $cacheKey = "{$key}:uploads:page:{$page}";

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            [$this->mainTag, $key]
        );

        if ($records === null) {
            $records = $this->dbRecords($perPage, $page);
            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $this->cachedTTLOneDayInSecond,
                [$this->mainTag, $key]
            );
        }

        return $records;
    }

    public function filteredRecords(string $key, Request $request, $perPage, int $cachedTTL, bool $useCursurPagination = false)
    {
        $perPage   = $perPage ?? $this->perPage;
        $cachedTTL = $cachedTTL ?? $this->cachedTTLThreeMinInSecond;

        $cacheData = $request->except([
            '_token',
        ]);

        $cacheData['per_page']   = $perPage;
        $cacheData['cursor']     = $request->input('cursor');
        $cacheData['use_cursor'] = $useCursurPagination;

        ksort($cacheData);

        $cacheKey = "{$key}:uploads:filtered:" . md5(json_encode($cacheData));

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            [$this->mainTag, $key]
        );

        if ($records === null) {
            $records = $this->dbFilteredRecords(
                $request,
                $perPage,
                $useCursurPagination
            );

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? $this->cachedTTLOneDayInSecond,
                [$this->mainTag, $key]
            );
        }

        return $records;
    }

    public function filterRecordsLimit(string $key, Request $request, int $limit, int $cachedTTL)
    {
        $limit = $limit ?? 15;

        $cacheKey = "{$key}:upload:filtered:limit:{$limit}";

        $cachedTTL = $cachedTTL ?? $this->cachedTTLThreeMinInSecond;

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            [$this->mainTag, $key]
        );

        if ($records === null) {
            $records = $this->dbFilterRecordsLimit(
                $request,
                $limit,
            );

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? $this->cachedTTLOneDayInSecond,
                [$this->mainTag, $key]
            );
        }

        return $records;
    }

    public function fallbackRecords(string $key, $poolLimit = 35, $limit = 15, int $cachedTTL)
    {
        $cachedTTL = $cachedTTL ?? $this->cachedTTLThreeMinInSecond;

        $cacheKey = "{$key}:uploads:fallback:pool-limit:{$poolLimit}:limit:{$limit}";

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            [$this->mainTag, $key]
        );

        if ($records === null) {
            $records = $this->dbFallbackRecords($poolLimit, $limit);

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? $this->cachedTTLOneDayInSecond,
                [$this->mainTag, $key]
            );
        }

        return $records;
    }

    public function filteredRecordsForUploadCategory(string $key, Request $request, int | string $perPage, int $cachedTTL, int | string $uploadCategoryId, bool $useCursurPagination = false)
    {
        $perPage   = $perPage ?? $this->perPage;
        $cachedTTL = $cachedTTL ?? $this->cachedTTLThreeMinInSecond;

        $cacheData = $request->except([
            '_token',
        ]);

        $cacheData['per_page']   = $perPage;
        $cacheData['cursor']     = $request->input('cursor');
        $cacheData['use_cursor'] = $useCursurPagination;

        ksort($cacheData);

        $uploadCategory =$this->uploadCategoryById($uploadCategoryId);

        $cacheKey = "{$key}:upload-category:{$uploadCategory->slug}:uploads:filtered:" . md5(json_encode($cacheData));

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            [$this->mainTag, $key]
        );

        if ($records === null) {
            $records = $this->dbFilteredRecordsForUploadCategory(
                $request,
                $perPage,
                $uploadCategoryId,
                $useCursurPagination
            );

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? $this->cachedTTLOneDayInSecond,
                [$this->mainTag, $key]
            );
        }

        return $records;
    }

    public function filteredRecordsForUploadTag(string $key, Request $request, int | string $perPage, int $cachedTTL, int | string $uploadTagId, bool $useCursurPagination = false)
    {
        $perPage   = $perPage ?? $this->perPage;
        $cachedTTL = $cachedTTL ?? $this->cachedTTLThreeMinInSecond;

        $cacheData = $request->except([
            '_token',
        ]);

        $cacheData['per_page']   = $perPage;
        $cacheData['cursor']     = $request->input('cursor');
        $cacheData['use_cursor'] = $useCursurPagination;

        ksort($cacheData);

        $uploadTag = $this->uploadTagById($uploadTagId);

        $cacheKey = "{$key}:upload-tag:{$uploadTag->slug}:uploads:filtered:" . md5(json_encode($cacheData));

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            [$this->mainTag, $key]
        );

        if ($records === null) {
            $records = $this->dbFilteredRecordsForUploadTag(
                $request,
                $perPage,
                $uploadTagId,
                $useCursurPagination
            );

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? $this->cachedTTLOneDayInSecond,
                [$this->mainTag, $key]
            );
        }

        return $records;
    }

    public function record(string $key, string $slug, int $cachedTTL): Upload
    {
        $cachedTTL = $cachedTTL ?? $this->cachedTTLThreeMinInSecond;
        $cacheKey  = "{$key}:upload:{$slug}";

        $cacheTags = [
            $this->mainTag,
            $key,
            "{$this->mainTag}:{$slug}",
        ];
        $record = CacheServerHelper::getCachedData($cacheKey, $cacheTags);

        if ($record == null) {
            $record = $this->dbRecord($slug);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? $this->cachedTTLOneDayInSecond,
                $cacheTags
            );
        }

        return $record;
    }

    private function uploadCategoryById(int $id)
    {
        return $this->uploadCategoryCacheService->recordBySlugOrId($this->mainTag, $id, $this->cachedTTLThreeMinInSecond);
    }

    private function uploadCategoryDescendantIds($uploadCategory)
    {
        return $this->uploadCategoryCacheService->recordDescendantIds($uploadCategory);
    }

    private function uploadTagById(int $id)
    {
        return $this->uploadTagCacheService->recordBySlugOrId($this->mainTag, $id, $this->cachedTTLThreeMinInSecond);
    }
}
