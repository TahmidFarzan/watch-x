<?php
namespace App\Services;

use App\Helpers\CacheServerHelper;
use App\Helpers\PageHelper;
use App\Models\Page;
use App\Models\Upload;
use App\Models\UploadCategory;
use App\Models\UploadTag;
use Illuminate\Http\Request;

class PageService
{
    public function page(string $slugTree): Page
    {
        $safeSlugTreeForCache = str_replace('/', '_', trim($slugTree, '/'));

        $pageCacheKey = "page:page:{$safeSlugTreeForCache}";

        $pageCacheTags = [
            'page',
            "page:page",
            "page:page:{$safeSlugTreeForCache}",
        ];

        $pageCachedData = CacheServerHelper::getCachedData($pageCacheKey, $pageCacheTags);

        if (($pageCachedData !== null) && ($pageCachedData instanceof Page)) {
            return $pageCachedData;
        }

        $page = Page::query()
            ->where("slug_tree", $slugTree)
            ->where("is_default", false)
            ->where("is_published", true)
            ->firstOrFail();

        CacheServerHelper::cachedData(
            $pageCacheKey,
            $page,
            CacheServerHelper::threeMinInSecond,
            $pageCacheTags
        );

        return $page;
    }

    public function homePage(): Page
    {
        $pageCacheKey = "page:page:home";

        $pageCacheTags = [
            'page',
            "page:page",
            "page:page:home",
        ];

        $pageCachedData = CacheServerHelper::getCachedData($pageCacheKey, $pageCacheTags);

        if (($pageCachedData !== null) && ($pageCachedData instanceof Page)) {
            return $pageCachedData;
        }

        $page = Page::query()
            ->where("default_use_as", PageHelper::DAFAULT_USE_AS_HOME)
            ->where("is_default", true)
            ->where("is_published", true)
            ->firstOrFail();

        CacheServerHelper::cachedData(
            $pageCacheKey,
            $page,
            CacheServerHelper::threeMinInSecond,
            $pageCacheTags
        );

        return $page;
    }

    public function latestPage(): Page
    {
        $pageCacheKey = "page:page:latest";

        $pageCacheTags = [
            'page',
            "page:page",
            "page:page:latest",
        ];

        $pageCachedData = CacheServerHelper::getCachedData($pageCacheKey, $pageCacheTags);

        if (($pageCachedData !== null) && ($pageCachedData instanceof Page)) {
            return $pageCachedData;
        }

        $page = Page::query()
            ->where("default_use_as", PageHelper::DAFAULT_USE_AS_LATEST)
            ->where("is_default", true)
            ->where("is_published", true)
            ->firstOrFail();

        CacheServerHelper::cachedData(
            $pageCacheKey,
            $page,
            CacheServerHelper::threeMinInSecond,
            $pageCacheTags
        );

        return $page;
    }

    public function searchPage(): Page
    {
        $pageCacheKey = "page:page:search";

        $pageCacheTags = [
            'page',
            "page:page",
            "page:page:search",
        ];

        $pageCachedData = CacheServerHelper::getCachedData($pageCacheKey, $pageCacheTags);

        if (($pageCachedData !== null) && ($pageCachedData instanceof Page)) {
            return $pageCachedData;
        }

        $page = Page::query()
            ->where("default_use_as", PageHelper::DAFAULT_USE_AS_SEARCH)
            ->where("is_default", true)
            ->where("is_published", true)
            ->firstOrFail();

        CacheServerHelper::cachedData(
            $pageCacheKey,
            $page,
            CacheServerHelper::threeMinInSecond,
            $pageCacheTags
        );

        return $page;
    }

    public function uploadCategory(string $slugTree): UploadCategory
    {
        $safeSlugTreeForCache = str_replace('/', '_', trim($slugTree, '/'));

        $cacheKey  = "page:upload-category:{$safeSlugTreeForCache}";
        $cacheTags = [
            "page",
            "page:upload-category:{$safeSlugTreeForCache}",
        ];
        $cacheData = CacheServerHelper::getCachedData($cacheKey, $cacheTags);

        if ($cacheData !== null) {
            return $cacheData;
        }

        $uploadCategory = UploadCategory::select(["id", "slug", 'name', "brief", "description", "seo_title", "seo_keywords", "seo_brief", "thumbnail_url"])
            ->with(['parent:id,name,slug', 'bloodline:id,parent_id,name,slug,depth,path,level'])
            ->where('slug_tree', $slugTree)
            ->where('is_active', true)
            ->firstOrFail();

        CacheServerHelper::cachedData(
            $cacheKey,
            $uploadCategory,
            CacheServerHelper::threeMinInSecond,
            $cacheTags
        );

        return $uploadCategory;
    }

    public function uploadTag(string $slug): UploadTag
    {
        $cacheKey  = "page:upload-tag:{$slug}";
        $cacheTags = [
            "page",
            "page:upload-tag:{$slug}",
        ];
        $cacheData = CacheServerHelper::getCachedData($cacheKey, $cacheTags);

        if ($cacheData !== null) {
            return $cacheData;
        }

        $uploadTag = UploadTag::select(["id", "slug", 'name', "brief", "description", "seo_title", "seo_brief", "seo_keywords"])
            ->where('slug', $slug)->where('is_active', true)->firstOrFail();

        CacheServerHelper::cachedData(
            $cacheKey,
            $uploadTag,
            CacheServerHelper::threeMinInSecond,
            $cacheTags
        );

        return $uploadTag;
    }

    public function upload(string $slug): Upload
    {
        $cacheKey = "page:upload:{$slug}";

        $cacheTags = [
            "page",
            "page:upload:{$slug}",
        ];
        $cacheData = CacheServerHelper::getCachedData($cacheKey);

        if ($cacheData !== null) {
            return $cacheData;
        }

        $upload = Upload::with([
            'uploadCategory:id,name,slug,slug_tree,name_tree',
            'uploadTags:id,name,slug',
            "uploadDownloadLinks:id,name,url,slug,is_direct_url,upload_id,upload_download_resolution_id",
            "uploadDownloadLinks.uploadDownloadResolution:id,name,brief,slug",
        ])
            ->select([
                'id',
                'name',
                'slug',
                'hit_count',
                'released_date',
                'is_trending',
                'upload_category_id',
                'brief',
                'description',
                'seo_title',
                'seo_brief',
                'seo_keywords',
                'feature_image_url',
                'social_thumbnail_url',
            ])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        CacheServerHelper::cachedData(
            $cacheKey,
            $upload,
            CacheServerHelper::threeMinInSecond,
            $cacheTags
        );

        return $upload;
    }

    public function uploads(Request $request, $useCursurPagination = false)
    {
        $requestData = $request->all();

        $sortRecursive = function (&$array) use (&$sortRecursive) {
            if (! is_array($array)) {
                return;
            }

            ksort($array);
            foreach ($array as &$value) {
                if (is_array($value)) {
                    $sortRecursive($value);
                }
            }
        };

        $sortRecursive($requestData);

        $cacheKey = "page:uploads:" . hash('sha256', serialize([
            'request'             => $requestData,
            'useCursurPagination' => (bool) $useCursurPagination,
        ]));

        $cacheTags = ["page", "page:uploads"];

        $cacheData = CacheServerHelper::getCachedData($cacheKey, $cacheTags);

        if ($cacheData !== null) {
            return $cacheData;
        }

        $perPage = (int) $request->input('per_page', 15);

        $query = Upload::select([
            'id',
            'upload_category_id',
            'name',
            'slug',
            'is_trending',
            'feature_image_url',
            'social_thumbnail_url',
            'created_at',
            'released_date',
            'seo_title',
            'seo_brief',
            'seo_keywords',
        ])->with([
            'uploadCategory:id,name,name_tree,slug,slug_tree',
            'uploadTags:id,name,slug',
        ]);

        if ($request->filled('upload_category_id')) {
            $uploadCategory = self::uploadCategoryById($request->input('upload_category_id'));
            if ($uploadCategory) {
                $uploadCategoryIds = self::uploadCategoryDescendantIds($uploadCategory);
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
            $result = $query->orderBy('id')->cursorPaginate($perPage)->withQueryString();
        } else {
            $result = $query->orderBy('id', 'desc')->paginate($perPage)->appends($request->all());
        }

        CacheServerHelper::cachedData(
            $cacheKey,
            $result,
            CacheServerHelper::threeMinInSecond,
            $cacheTags
        );

        return $result;
    }

    public function uploadCategoryUploads(Request $request, UploadCategory $uploadCategory)
    {
        $safeSlugTreeForCache = str_replace('/', '_', trim($uploadCategory->slug_tree, '/'));

        $cacheKey  = "page:upload-category:{$safeSlugTreeForCache}:uploads:" . hash('sha256', serialize($request->all()));
        $cacheTags = [
            "page",
            "page:upload-category:{$safeSlugTreeForCache}",
            "page:upload-category:{$safeSlugTreeForCache}:uploads",
        ];

        $cacheData = CacheServerHelper::getCachedData($cacheKey, $cacheTags);

        if ($cacheData !== null) {
            return $cacheData;
        }

        $perPage           = $request->input('per_page', 15);
        $uploadCategoryIds = self::uploadCategoryDescendantIds($uploadCategory);

        $query = Upload::select([
            'id',
            'upload_category_id',
            'name',
            'slug',
            'is_trending',
            'feature_image_url',
            'social_thumbnail_url',
            'created_at',
            'released_date',
            "seo_title",
            "seo_brief",
            "seo_keywords",
        ])->with([
            'uploadCategory:id,name,name_tree,slug,slug_tree',
            'uploadTags:id,name,slug',
        ]);

        $query = $query->whereIn('upload_category_id', $uploadCategoryIds);

        if ($request->filled('upload_tag_ids')) {
            $uploadTagIds = (array) $request->input('upload_tag_ids');

            $query = $query->whereHas('uploadTags', function ($query) use ($uploadTagIds) {
                $query->whereIn('upload_tag_id', $uploadTagIds);
            });
        }

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($query) use ($search) {
                $query->where('name', 'like', "%$search%")
                    ->orWhere('brief', 'like', "%$search%")
                    ->orWhere('description', 'like', "%$search%");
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

        $query = $query
            ->where('is_active', true)
            ->orderBy('id', 'desc')
            ->paginate($perPage)
            ->appends($request->all());

        CacheServerHelper::cachedData(
            $cacheKey,
            $query,
            CacheServerHelper::threeMinInSecond,
            $cacheTags
        );

        return $query;
    }

    public function uploadTagUploads(Request $request, UploadTag $uploadTag)
    {
        $cacheKey  = "page:upload-tag:{$uploadTag->slug}:uploads:" . hash('sha256', serialize($request->all()));
        $cacheTags = [
            "page",
            "page:upload-tag:{$uploadTag->slug}",
            "page:upload-tag:{$uploadTag->slug}:uploads",
        ];

        $cacheData = CacheServerHelper::getCachedData($cacheKey, $cacheTags);

        if ($cacheData !== null) {
            return $cacheData;
        }

        $perPage = $request->input('per_page', 15);

        $query = Upload::select([
            'id',
            'upload_category_id',
            'name',
            'slug',
            'is_trending',
            'feature_image_url',
            'social_thumbnail_url',
            'created_at',
            'released_date',
            "seo_title",
            "seo_brief",
            "seo_keywords",
        ])->with([
            'uploadCategory:id,name,name_tree,slug,slug_tree',
            'uploadTags:id,name,slug',
        ]);

        $query = $query->whereHas('uploadTags', function ($query) use ($uploadTag) {
            $query->where('upload_tag_id', $uploadTag->id);
        });

        if ($request->filled('upload_category_id')) {
            $uploadCategory    = self::uploadCategoryById($request->input('upload_category_id'));
            $uploadCategoryIds = self::uploadCategoryDescendantIds($uploadCategory);

            $query = $query->whereIn('upload_category_id', $uploadCategoryIds);
        }

        if ($request->filled('upload_tag_ids')) {
            $uploadTagIds = (array) $request->input('upload_tag_ids');

            $query = $query->whereHas('uploadTags', function ($query) use ($uploadTagIds) {
                $query->whereIn('upload_tag_id', $uploadTagIds);
            });
        }

        if ($request->filled('is_trending')) {
            $query->where('is_trending', $request->boolean('is_trending'));
        }

        if ($request->filled('is_populer') && $request->boolean('is_populer')) {
            $query->popular();
        }

        if ($request->filled('is_latest_release') && $request->boolean('is_latest_release')) {
            $query->newReleased();
        }

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($query) use ($search) {
                $query->where('name', 'like', "%$search%")
                    ->orWhere('brief', 'like', "%$search%")
                    ->orWhere('description', 'like', "%$search%");
            });
        }

        $query = $query
            ->where('is_active', true)
            ->orderBy('id', 'desc')
            ->paginate($perPage)
            ->appends($request->all());

        CacheServerHelper::cachedData(
            $cacheKey,
            $query,
            CacheServerHelper::threeMinInSecond,
            $cacheTags
        );

        return $query;
    }

    public function homePopularUploads()
    {
        $perPage   = 15;
        $cacheKey  = "page:home:popular";
        $cacheTags = ["page", "page:home", "page:home:popular"];

        $cached = CacheServerHelper::getCachedData($cacheKey, $cacheTags);

        if ($cached !== null) {
            return $cached;
        }

        $result = Upload::select([
            'id',
            'upload_category_id',
            'name',
            'slug',
            'is_trending',
            'feature_image_url',
            'social_thumbnail_url',
            'created_at',
            'released_date',
            'seo_title',
            'seo_brief',
            'seo_keywords',
        ])->with([
            'uploadCategory:id,name,name_tree,slug,slug_tree',
            'uploadTags:id,name,slug',
        ])->where('is_active', true)
            ->popular()
            ->orderBy('id', 'desc')
            ->limit($perPage)
            ->get();

        if ($result->isEmpty()) {
            $result = $this->homeFallbackUploads($perPage);
        }

        CacheServerHelper::cachedData(
            $cacheKey,
            $result,
            CacheServerHelper::threeMinInSecond,
            $cacheTags
        );

        return $result;
    }

    public function homeLatestAddedUploads()
    {
        $perPage   = 14;
        $cacheKey  = "page:home:latest-added";
        $cacheTags = ["page", "page:home", "page:home:latest-added"];

        $cached = CacheServerHelper::getCachedData($cacheKey, $cacheTags);

        if ($cached !== null) {
            return $cached;
        }

        $result = Upload::select([
            'id',
            'upload_category_id',
            'name',
            'slug',
            'is_trending',
            'feature_image_url',
            'social_thumbnail_url',
            'created_at',
            'released_date',
            'seo_title',
            'seo_brief',
            'seo_keywords',
        ])->with([
            'uploadCategory:id,name,name_tree,slug,slug_tree',
            'uploadTags:id,name,slug',
        ])->where('is_active', true)
            ->latestAdded()
            ->orderBy('id', 'desc')
            ->limit($perPage)
            ->get();

        if ($result->isEmpty()) {
            if ($result->isEmpty()) {
                $result = $this->homeFallbackUploads($perPage);
            }
        }

        CacheServerHelper::cachedData(
            $cacheKey,
            $result,
            CacheServerHelper::threeMinInSecond,
            $cacheTags
        );

        return $result;
    }

    public function homeTrendingUploads()
    {
        $perPage   = 16;
        $cacheKey  = "page:home:trending";
        $cacheTags = ["page", "page:home", "page:home:trending"];

        $cached = CacheServerHelper::getCachedData($cacheKey, $cacheTags);

        if ($cached !== null) {
            return $cached;
        }

        $result = Upload::select([
            'id',
            'upload_category_id',
            'name',
            'slug',
            'is_trending',
            'feature_image_url',
            'social_thumbnail_url',
            'created_at',
            'released_date',
            'seo_title',
            'seo_brief',
            'seo_keywords',
        ])->with([
            'uploadCategory:id,name,name_tree,slug,slug_tree',
            'uploadTags:id,name,slug',
        ])->where('is_active', true)
            ->where('is_trending', true)
            ->orderBy('id', 'desc')
            ->limit($perPage)
            ->get();

        if ($result->isEmpty()) {
            $result = $this->homeFallbackUploads($perPage);
        }

        CacheServerHelper::cachedData(
            $cacheKey,
            $result,
            CacheServerHelper::threeMinInSecond,
            $cacheTags
        );

        return $result;
    }

    public function homeLatestReleaseUploads()
    {
        $perPage   = 16;
        $cacheKey  = "page:home:latest-release";
        $cacheTags = ["page", "page:home", "page:home:latest-release"];

        $cached = CacheServerHelper::getCachedData($cacheKey, $cacheTags);

        if ($cached !== null) {
            return $cached;
        }

        $result = Upload::select([
            'id',
            'upload_category_id',
            'name',
            'slug',
            'is_trending',
            'feature_image_url',
            'social_thumbnail_url',
            'created_at',
            'released_date',
            'seo_title',
            'seo_brief',
            'seo_keywords',
        ])->with([
            'uploadCategory:id,name,name_tree,slug,slug_tree',
            'uploadTags:id,name,slug',
        ])->where('is_active', true)
            ->latestRelease()
            ->orderBy('id', 'desc')
            ->limit($perPage)
            ->get();

        if ($result->isEmpty()) {
            $result = $this->homeFallbackUploads($perPage);
        }

        CacheServerHelper::cachedData(
            $cacheKey,
            $result,
            CacheServerHelper::threeMinInSecond,
            $cacheTags
        );

        return $result;
    }

    public function homeAllUploads(Request $request)
    {
        $requestData = $request->only(['page', 'per_page', 'cursor', 'cursor_pagination']);
        ksort($requestData);

        $useCursurPagination = $request->boolean('cursor_pagination') || $request->filled('cursor');

        $cacheKey = "page:home:all:" . hash('sha256', serialize([
            'request' => $requestData,
            'cursor'  => $useCursurPagination,
        ]));

        $cacheTags = ["page", "page:home", "page:home:all"];

        $cached = CacheServerHelper::getCachedData($cacheKey, $cacheTags);

        if ($cached !== null) {
            return $cached;
        }

        $perPage = (int) $request->input('per_page', 16);

        $query = Upload::select([
            'id',
            'upload_category_id',
            'name',
            'slug',
            'is_trending',
            'feature_image_url',
            'social_thumbnail_url',
            'created_at',
            'released_date',
            'seo_title',
            'seo_brief',
            'seo_keywords',
        ])->with([
            'uploadCategory:id,name,name_tree,slug,slug_tree',
            'uploadTags:id,name,slug',
        ])->where('is_active', true);

        $result = $useCursurPagination
            ? $query->orderBy('id')->cursorPaginate($perPage)->withQueryString()
            : $query->orderBy('id', 'desc')->paginate($perPage)->appends($request->all());

        CacheServerHelper::cachedData(
            $cacheKey,
            $result,
            CacheServerHelper::threeMinInSecond,
            $cacheTags
        );

        return $result;
    }

    public function uploadHitCounterCalculate(Upload $upload): void
    {
        $sessionId = session()->getId();

        $cacheKey = "page:upload:{$upload->id}:session:{$sessionId}";

        $cacheTags = [
            'page',
            'page:upload',
            "page:upload:{$upload->id}",
            "page:upload:{$upload->id}:upload-hit-counter",
        ];

        if (! CacheServerHelper::getCachedData($cacheKey, $cacheTags)) {
            $lifetime = CacheServerHelper::oneDayInSecond;

            CacheServerHelper::cachedData(
                $cacheKey,
                true,
                $lifetime,
                $cacheTags
            );

            $upload->increment('hit_count');
        }
    }
    private static function uploadCategoryById(int $id): UploadCategory
    {
        return UploadCategory::where('id', $id)->where('is_active', true)->firstOrFail();
    }

    private static function uploadCategoryDescendantIds(UploadCategory $uploadCategory): array
    {
        return $uploadCategory->descendantsAndSelf()->where('is_active', true)->pluck('id')->toArray();
    }

    private function homeFallbackUploads($limit = 15, $poolLimit = 35)
    {
        $cacheKey = "page:home:fallback:uploads:limit:{$limit}:pool-limit:{$poolLimit}";

        $cacheTags = ["page", "page:home", "page:home:fallback"];

        $cached = CacheServerHelper::getCachedData($cacheKey, $cacheTags);

        if ($cached !== null) {
            return $cached;
        }

        $latestIds = Upload::query()
            ->where('is_active', true)
            ->orderByDesc('id')
            ->limit($poolLimit)
            ->pluck('id');

        $result = Upload::query()
            ->select([
                'id',
                'upload_category_id',
                'name',
                'slug',
                'is_trending',
                'feature_image_url',
                'social_thumbnail_url',
                'created_at',
                'released_date',
                'seo_title',
                'seo_brief',
                'seo_keywords',
            ])
            ->with([
                'uploadCategory:id,name,name_tree,slug,slug_tree',
                'uploadTags:id,name,slug',
            ])
            ->where("is_active", true)
            ->whereIn('id', $latestIds)
            ->inRandomOrder()
            ->limit($limit)
            ->get();

        CacheServerHelper::cachedData(
            $cacheKey,
            $result,
            CacheServerHelper::threeMinInSecond,
            $cacheTags
        );

        return $result;
    }
}
