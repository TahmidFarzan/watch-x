<?php

namespace App\Services;

use App\Models\Upload;
use App\Models\UploadCategory;
use App\Models\UploadTag;
use Illuminate\Http\Request;

class PageService
{
    public function uploadCategory(string $slugTree): UploadCategory
    {
        return UploadCategory::where('slug_tree', $slugTree)
            ->where('is_active', true)
            ->firstOrFail();
    }

    public function uploadCategoryLoadRelations(UploadCategory $uploadCategory): UploadCategory
    {
        $uploadCategory->load([
            'parent',
            'bloodline',
        ]);

        $uploadCategory->nav_breadcrumbs = $uploadCategory->navBreadcrumbs();

        return $uploadCategory;
    }

    public function uploadCategoryUploads(Request $request, UploadCategory $uploadCategory)
    {
        if (!$request->has('upload_category_id')) {
            $request->merge(['upload_category_id' => $uploadCategory->id]);
        }

        return $this->uploads($request);
    }

    public function uploadTag(string $slug): UploadTag
    {
        return UploadTag::where('slug', $slug)->where('is_active', true)->firstOrFail();
    }


    public function uploadTagLoadRelations(UploadTag $uploadTag): UploadTag
    {
        $uploadTag->nav_breadcrumbs = $uploadTag->navBreadcrumbs();
        return $uploadTag;
    }

    public function uploadTagUploads(Request $request, UploadTag $uploadTag)
    {
        if (!$request->has('upload_tag_id')) {
            $request->merge(['upload_tag_id' => $uploadTag->id]);
        }

        return $this->uploads($request);
    }

    public function uploads(Request $request)
    {
        $perPage = $request->input('per_page', 15);

        $query = Upload::with(['uploadCategory', 'uploadTags']);

        if ($request->filled('upload_category_id')) {
            $uploadCategory = self::uploadCategoryById($request->input('upload_category_id'));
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

        $query = $query
            ->where('is_active', true)
            ->orderBy('id', 'desc')
            ->paginate($perPage)
            ->appends($request->all());

        return $query;
    }

    public function upload(string $slug): Upload
    {
        return Upload::where('slug', $slug)->where('is_active', true)->firstOrFail();
    }

    public function uploadLoadRelations(Upload $upload): Upload
    {
        $upload->load([
            'uploadCategory',
            'uploadTags',
            "uploadDownloadLinks",
            "uploadDownloadLinks.uploadDownloadResolution"
        ]);
        $upload->nav_breadcrumbs = $upload->navBreadcrumbs();

        return $upload;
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
