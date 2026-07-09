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
    private int $cachedTTLOneDay   = 86400;
    private int $cachedTTLThreeMin = 300;

    private int $perPage     = 5000;
    private int $recordLimit = 1000;

    private string $mainTag   = CacheHelper::TAG_UPLOAD;
    private string $secondKey = CacheHelper::KEY_UPLOAD;

    public UploadCategoryCacheService $uploadCategoryCacheService;
    public UploadTagCacheService $uploadTagCacheService;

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
        return Upload::where('is_active', true)->count();
    }

    public function dbLastPageNo(int $perPage = null): int
    {
        $perPage = $perPage ?? $this->getPerPage();
        return (int) ceil($this->dbRecordsCount() / $perPage);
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

    public function dbRecords(int $perPage = null, int $page = 1): \Illuminate\Pagination\LengthAwarePaginator
    {
        $perPage = $perPage ?? $this->getPerPage();

        return Upload::where('is_active', true)
            ->orderBy('id', 'asc')
            ->paginate($perPage, ['*'], 'page', $this->getPage($page));
    }

    public function dbFallbackRecords(int $poolLimit = 35, int $limit = 15): \Illuminate\Database\Eloquent\Collection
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

    public function dbFilteredRecords(Request $request, int $perPage = null, bool $useCursurPagination = false)
    {
        $perPage = $perPage ?? $this->getPerPage();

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

    public function dbFilterRecordsLimit(Request $request, int $limit = 15): \Illuminate\Database\Eloquent\Collection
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

    public function dbFilteredRecordsForUploadCategory(Request $request, int $perPage, int $uploadCategoryId, bool $useCursurPagination = false)
    {
        $perPage = $perPage ?? $this->getPerPage();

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

    public function dbFilteredRecordsForUploadTag(Request $request, int $perPage, int $uploadTagId, bool $useCursurPagination = false)
    {
        $perPage = $perPage ?? $this->getPerPage();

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

    public function dbLatest(int $recordLimit = null)
    {
        $uploads = Upload::where('is_active', true)
            ->orderBy('id', 'desc');

        if ($recordLimit !== null) {
            $recordLimit = max($recordLimit, $this->recordLimit);
            $uploads->take($recordLimit);
        }

        return $uploads->get();
    }

    public function cachedRecordsCount(string $key): void
    {
        $request  = new Request();
        $cacheKey = $this->cacheKeyGenerate(
            $key,
            $request,
            false,
            true,
            false,
            false,
            false,
            null
        );
        CacheServerHelper::cachedData(
            $cacheKey,
            $this->dbRecordsCount(),
            $this->cachedTTLOneDay,
            [$this->mainTag, $key]
        );
    }

    public function cachedRecordLastPageNo(string $key): void
    {
        $request  = new Request();
        $cacheKey = $this->cacheKeyGenerate(
            $key,
            $request,
            false,
            false,
            true,
            false,
            false,
            null
        );
        CacheServerHelper::cachedData(
            $cacheKey,
            $this->dbLastPageNo(),
            $this->cachedTTLOneDay,
            [$this->mainTag, $key]
        );
    }

    public function cachedRecords(string $key, int $perPage = null, int $page = 1): void
    {
        $request  = new Request();
        $cacheKey = $this->cacheKeyGenerate(
            $key,
            $request,
            true,
            false,
            false,
            false,
            false,
            $page
        );
        CacheServerHelper::cachedData(
            $cacheKey,
            $this->dbRecords($perPage, $page),
            $this->cachedTTLOneDay,
            [$this->mainTag, $key]
        );
    }

    public function cachedLatest(string $key): void
    {
        $request  = new Request();
        $cacheKey = $this->cacheKeyGenerate(
            $key,
            $request,
            false,
            false,
            false,
            false,
            false,
            'latest'
        );
        CacheServerHelper::cachedData(
            $cacheKey,
            $this->dbLatest(),
            $this->cachedTTLOneDay,
            [$this->mainTag, 'feed']
        );
    }

    public function recordsCount(string $key): int
    {
        $request  = new Request();
        $cacheKey = $this->cacheKeyGenerate(
            $key,
            $request,
            false,
            true,
            false,
            false,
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
        $request  = new Request();
        $cacheKey = $this->cacheKeyGenerate(
            $key,
            $request,
            false,
            false,
            true,
            false,
            false,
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

    public function latest(string $key, int $recordLimit = null)
    {
        $request  = new Request();
        $cacheKey = $this->cacheKeyGenerate(
            $key,
            $request,
            false,
            false,
            false,
            false,
            false,
            'latest'
        );

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            [$this->mainTag, 'feed']
        );

        if ($records === null) {
            $records = $this->dbLatest($recordLimit);
            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $this->cachedTTLOneDay,
                [$this->mainTag, 'feed']
            );
        }

        if ($recordLimit !== null) {
            $recordLimit = max($recordLimit, $this->recordLimit);
            $records     = collect($records)->take($recordLimit);
        }

        return $records;
    }

    public function records(string $key, int $perPage = null, int $page = 1)
    {
        $request  = new Request();
        $cacheKey = $this->cacheKeyGenerate(
            $key,
            $request,
            true,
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

    public function filteredRecords(string $key, Request $request, int $perPage, int $cachedTTL, bool $useCursurPagination = false)
    {
        $perPage   = $perPage ?? $this->getPerPage();
        $cachedTTL = $cachedTTL ?? $this->cachedTTLThreeMin;

        $cacheKey = $this->cacheKeyGenerate(
            $key,
            $request,
            false,
            false,
            false,
            false,
            false,
            CacheHelper::KEY_FILTERED
        );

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
                $cachedTTL,
                [$this->mainTag, $key]
            );
        }

        return $records;
    }

    public function filterRecordsLimit(string $key, Request $request, int $limit, int $cachedTTL)
    {
        $limit     = $limit ?? 15;
        $cachedTTL = $cachedTTL ?? $this->cachedTTLThreeMin;

        $cacheKey = $this->cacheKeyGenerate(
            $key,
            $request,
            false,
            false,
            false,
            false,
            false,
            CacheHelper::KEY_FILTERED . ":" . CacheHelper::KEY_LIMIT . ":{$limit}"
        );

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
                $cachedTTL,
                [$this->mainTag, $key]
            );
        }

        return $records;
    }

    public function fallbackRecords(string $key, int $poolLimit = 35, int $limit = 15, int $cachedTTL)
    {
        $request   = new Request();
        $cachedTTL = $cachedTTL ?? $this->cachedTTLThreeMin;

        $cacheKey = $this->cacheKeyGenerate(
            $key,
            $request,
            false,
            false,
            false,
            false,
            false,
            CacheHelper::KEY_FALLBACK . ":" . CacheHelper::KEY_POOL_LIMIT . ":{$poolLimit}:" . CacheHelper::KEY_LIMIT . ":{$limit}"
        );

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            [$this->mainTag, $key]
        );

        if ($records === null) {
            $records = $this->dbFallbackRecords($poolLimit, $limit);

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL,
                [$this->mainTag, $key]
            );
        }

        return $records;
    }

    public function filteredRecordsForUploadCategory(string $key, Request $request, int $perPage, int $cachedTTL, int $uploadCategoryId, bool $useCursurPagination = false)
    {
        $perPage   = $perPage ?? $this->getPerPage();
        $cachedTTL = $cachedTTL ?? $this->cachedTTLThreeMin;

        $uploadCategory = $this->uploadCategoryById($uploadCategoryId);

        $cacheKey = $this->cacheKeyGenerate(
            $key,
            $request,
            false,
            false,
            false,
            true,
            false,
            $uploadCategory->slug
        );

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
                $cachedTTL,
                [$this->mainTag, $key]
            );
        }

        return $records;
    }

    public function filteredRecordsForUploadTag(string $key, Request $request, int $perPage, int $cachedTTL, int $uploadTagId, bool $useCursurPagination = false)
    {
        $perPage   = $perPage ?? $this->getPerPage();
        $cachedTTL = $cachedTTL ?? $this->cachedTTLThreeMin;

        $uploadTag = $this->uploadTagById($uploadTagId);

        $cacheKey = $this->cacheKeyGenerate(
            $key,
            $request,
            false,
            false,
            false,
            false,
            true,
            $uploadTag->slug
        );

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
                $cachedTTL,
                [$this->mainTag, $key]
            );
        }

        return $records;
    }

    public function record(string $key, string $slug, int $cachedTTL): Upload
    {
        $cachedTTL = $cachedTTL ?? $this->cachedTTLThreeMin;

        $cacheKey = $this->cacheKeyGenerateSingleRecord($key, $slug);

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
                $cachedTTL,
                $cacheTags
            );
        }

        return $record;
    }

    private function uploadCategoryById(int $id)
    {
        return $this->uploadCategoryCacheService->recordBySlugOrId($this->mainTag, $id, $this->cachedTTLThreeMin);
    }

    private function uploadCategoryDescendantIds($uploadCategory): array
    {
        return $this->uploadCategoryCacheService->recordDescendantIds($uploadCategory);
    }

    private function uploadTagById(int $id)
    {
        return $this->uploadTagCacheService->recordBySlugOrId($this->mainTag, $id, $this->cachedTTLThreeMin);
    }

    private function cacheKeyGenerate(
        string $key,
        Request $request,
        bool $isPaging = false,
        bool $isKeyForCount = false,
        bool $isKeyForLastPageNo = false,
        bool $isKeyForUploadCategoryUpload = false,
        bool $isKeyForUploadTagUpload = false,
        int | string | null $attachParameter = null
    ): string {
        $cacheKey = "{$key}:{$this->secondKey}";

        if ($isPaging) {
            $cacheKey .= ":" . CacheHelper::PAGE_NO . ":{$attachParameter}";
        }

        if ($isKeyForCount) {
            $cacheKey .= ":" . CacheHelper::KEY_COUNT;
        }

        if ($isKeyForLastPageNo) {
            $cacheKey .= ":" . CacheHelper::KEY_LAST_PAGE_NO;
        }

        if ($isKeyForUploadCategoryUpload) {
            $cacheKey .= ":" . CacheHelper::KEY_UPLOAD_CATEGOERY . ":{$attachParameter}:" . CacheHelper::KEY_UPLOADS;
        }

        if ($isKeyForUploadTagUpload) {
            $cacheKey .= ":" . CacheHelper::KEY_UPLOAD_TAG . ":{$attachParameter}:" . CacheHelper::KEY_UPLOADS;
        }

        if ($attachParameter && ! $isPaging && ! $isKeyForUploadCategoryUpload && ! $isKeyForUploadTagUpload) {
            $cacheKey .= ":{$attachParameter}";
        }

        if ($request->input()) {
            $cacheData = $request->except([
                '_token',
            ]);

            ksort($cacheData);

            $cacheKey .= ":" . md5(json_encode($cacheData));
        }

        return $cacheKey;
    }

    private function cacheKeyGenerateSingleRecord(string $key, string | int $slugOrId): string
    {
        return "{$key}:{$this->secondKey}:" . CacheHelper::KEY_BY_ID_OR_SLUG . ":{$slugOrId}";
    }
}
