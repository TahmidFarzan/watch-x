<?php
namespace App\Services;

use App\Helpers\CacheServerHelper;
use App\Helpers\PageHelper;
use App\Models\Page;
use App\Models\Upload;
use App\Models\UploadCategory;
use App\Models\UploadTag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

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

    public function uploads(Request $request, $useCursurPagination = false, $sendJsonResponce = false)
    {
        $cacheKey = "page:uploads:" . hash('sha256', serialize([
            'request'             => $request->all(),
            'useCursurPagination' => $useCursurPagination,
            'sendJsonResponce'    => $sendJsonResponce,
        ]));

        $cacheTags = [
            "page",
            "page:uploads",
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

        if ($request->filled('upload_category_id')) {
            $uploadCategory    = self::uploadCategoryById($request->input('upload_category_id'));
            $uploadCategoryIds = self::uploadCategoryDescendantIds($uploadCategory);

            $query = $query->whereIn('upload_category_id', $uploadCategoryIds);
        }

        if ($request->filled('upload_tag_id')) {
            $uploadTagId = $request->input('upload_tag_id');

            $query = $query->whereHas('uploadTags', function ($query) use ($uploadTagId) {
                $query->where('upload_tag_id', $uploadTagId);
            });
        }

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

        if ($useCursurPagination == true) {
            if ($sendJsonResponce == true) {
                $query = response()->json(
                    $query
                        ->where('is_active', true)
                        ->orderBy('id')
                        ->cursorPaginate($perPage)
                        ->withQueryString()
                );
            } else {
                $query
                    ->where('is_active', true)
                    ->orderBy('id')
                    ->cursorPaginate($perPage)
                    ->withQueryString();
            }

        } else {

            if ($sendJsonResponce == true) {
                return response()->json(
                    $query = $query
                        ->where('is_active', true)
                        ->orderBy('id', 'desc')
                        ->paginate($perPage)
                        ->appends($request->all())
                );
            } else {
                $query = $query
                    ->where('is_active', true)
                    ->orderBy('id', 'desc')
                    ->paginate($perPage)
                    ->appends($request->all());
            }

        }

        CacheServerHelper::cachedData(
            $cacheKey,
            $query,
            CacheServerHelper::threeMinInSecond,
            $cacheTags
        );

        return $query;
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

    public function uploadHitCounterCalculate(Upload $upload): void
    {
        $sessionId = session()->getId();

        $cacheKey = Str::lower(Str::snake(config("app.name"))) . "upload_hit_counter:session:{$sessionId}";

        $data = Cache::get($cacheKey, [
            'upload_ids' => [],
        ]);

        if (! in_array($upload->id, $data['upload_ids'])) {
            $upload->increment('hit_count');
            $data['upload_ids'][] = $upload->id;
            Cache::put($cacheKey, $data, now()->addHours(24));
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
}
