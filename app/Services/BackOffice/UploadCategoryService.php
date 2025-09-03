<?php

namespace App\Services\BackOffice;

use App\Contracts\Service\BackOffice\UploadCategoryServiceContract;
use App\Helpers\MediaHelper;
use App\Helpers\TagifyHelper;
use App\Http\Requests\UploadCategoryRequest;
use App\Models\UploadCategory;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Spatie\Activitylog\Facades\LogBatch;

class UploadCategoryService implements UploadCategoryServiceContract
{
    public function treeById($id): array
    {
        $uploadCategory = UploadCategory::where('id', $id)->firstOrFail();
        return $uploadCategory->bloodline()->pluck('id')->toArray();
    }

    public function new(): UploadCategory
    {
        return new UploadCategory();
    }

    public function record($slug): UploadCategory
    {
        return UploadCategory::where("slug", $slug)->firstOrFail();
    }

    public function lazyLoad(Request $request, UploadCategory $uploadCategory): UploadCategory
    {
        $uploadCategory->load([
            'bloodline',
            'createdBy',
            'activities' => fn($query) => $query->latest()->take(5),
            'activities.causer',
        ]);
        $uploadCategory->updatedBy      = $uploadCategory->updatedBy() ?? null;
        $uploadCategory->thumbnailImage = $uploadCategory->thumbnailImage() ?? null;
        return $uploadCategory;
    }

    public function search(Request $request)
    {
        $perPage = 10;

        $uploadCategories = UploadCategory::query();
        if ($request->filled("per_page")) {
            $perPage = $request->input('per_page', $perPage);
        }

        if ($request->filled("is_active")) {
            $uploadCategories = $uploadCategories->where("is_active", $request->input('is_active') ? true : false);
        }

        if ($request->filled("is_inactive")) {
            $uploadCategories = $uploadCategories->where("is_active", $request->input('is_inactive') ? false : true);
        }

        if ($request->filled("parent_id")) {
            $uploadCategories = $uploadCategories->whereIn('id', self::treeById($request->input('parent_id')));
        }

        if ($request->filled('include_product_coupon_id')) {
            $uploadCategories = $uploadCategories->whereHas('includeProductCoupons', function ($q) use ($request) {
                $q->where('product_coupons.id', $request->input('include_product_coupon_id'));
            });
        }

        if ($request->filled('include_product_coupon_id')) {
            $uploadCategories = $uploadCategories->whereHas('excludeProductCoupons', function ($q) use ($request) {
                $q->where('product_coupons.id', $request->input('exclude_product_coupon_id'));
            });
        }

        if ($request->filled("created_by_id")) {
            $uploadCategories = $uploadCategories->where("created_by_id", $request->input('created_by_id'));
        }

        if ($request->filled("date")) {
            $date    = $request->input('date');
            $date    = is_string($date) ? new \DateTime($date) : $date;
            $uploadCategories = $uploadCategories->whereDate("created_at", '<=', $date);
        }

        if ($request->filled("search")) {
            $uploadCategories = $uploadCategories->where('name', 'like', '%' . $request->input('search') . '%')
                ->orWhere('brief', 'like', '%' . $request->input('search') . '%')
                ->orWhere('description', 'like', '%' . $request->input('search') . '%')
                ->orWhere('seo_brief', 'like', '%' . $request->input('search') . '%')
                ->orWhere('seo_description', 'like', '%' . $request->input('search') . '%')
                ->orWhere('seo_title', 'like', '%' . $request->input('search') . '%');
        }
        $uploadCategories = $uploadCategories->orderBy("id", "desc")->paginate($perPage)->appends($request->all());

        return $uploadCategories;
    }

    public function save(UploadCategoryRequest $request, UploadCategory $uploadCategory): array
    {
        DB::beginTransaction();
        try {
            $isCreate = isset($uploadCategory->id) ? false : true;

            LogBatch::startBatch();

            $uploadCategory->name         = $request->input('name');
            $uploadCategory->is_active    = $request->input("is_active") ? true : false;
            $uploadCategory->description  = $request->input('description');
            $uploadCategory->brief        = $request->input('brief');
            $uploadCategory->parent_id    = ($request->input('has_parent')) ? $request->input('parent_id') : null;
            $uploadCategory->seo_title    = $request->input('seo_title') ?? $request->input('name');
            $uploadCategory->seo_brief    = $request->input('seo_brief') ?? $request->input('brief');
            $uploadCategory->seo_keywords = $request->input('seo_keywords') ? TagifyHelper::dataStringFormatFull($request->input('seo_keywords')) : null;
            if ($isCreate) {
                $uploadCategory->created_by_id = $uploadCategory->created_by_id ?? Auth::id();
            }
            $uploadCategory->save();

            self::saveImage($request, $uploadCategory);

            LogBatch::endBatch();
            DB::commit();

            return [
                "status"  => "success",
                "message" => __("status-messages.upload_category.save.success"),
            ];
        } catch (Exception $ex) {
            DB::rollback();

            Log::error("Upload Category save failed.", [
                'exception'    => $ex,
                'request_data' => $request->input(),
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.upload_category.save.failed"),
            ];
        }
    }

    public function active(UploadCategory $uploadCategory): array
    {
        DB::beginTransaction();
        try {
            LogBatch::startBatch();

            $uploadCategory->is_active = true;
            $uploadCategory->save();

            LogBatch::endBatch();
            DB::commit();

            return [
                "status"  => "success",
                "message" => __("status-messages.upload_category.active.success"),
            ];
        } catch (Exception $ex) {
            DB::rollback();

            Log::error("Upload Category active failed.", [
                'exception'    => $ex,
                'request_data' => $uploadCategory,
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.upload_category.active.failed"),
            ];
        }
    }

    public function inactive(UploadCategory $uploadCategory): array
    {
        DB::beginTransaction();
        try {
            LogBatch::startBatch();

            $uploadCategory->is_active = false;
            $uploadCategory->save();

            LogBatch::endBatch();
            DB::commit();

            return [
                "status"  => "success",
                "message" => __("status-messages.upload_category.inactive.success"),
            ];
        } catch (Exception $ex) {
            DB::rollback();

            Log::error("Upload Category inactive failed.", [
                'exception'    => $ex,
                'request_data' => $uploadCategory,
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.upload_category.inactive.failed"),
            ];
        }
    }

    public function delete(UploadCategory $uploadCategory): array
    {
        DB::beginTransaction();
        try {
            LogBatch::startBatch();

            $uploadCategory->delete();

            LogBatch::endBatch();
            DB::commit();

            return [
                "status"  => "success",
                "message" => __("status-messages.upload_category.delete.success"),
            ];
        } catch (Exception $ex) {
            DB::rollback();

            Log::error("Upload Category delete failed.", [
                'exception'    => $ex,
                'request_data' => $uploadCategory,
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.upload_category.delete.failed"),
            ];
        }
    }

    private static function saveImage(UploadCategoryRequest $request, UploadCategory $uploadCategory)
    {
        if ($request->hasFile('upload_thumbnail_image')) {
            self::deleteExtingThumbnailImage($uploadCategory);

            $thumbnailImage = $request->file('upload_thumbnail_image');

            if ($thumbnailImage) {
                $extension = $thumbnailImage->getClientOriginalExtension();
                $fileName  = MediaHelper::generateMediaName($uploadCategory->name, $extension, 200);

                $uploadCategory->addMedia($thumbnailImage)
                    ->usingFileName($fileName)
                    ->usingName($uploadCategory->name)
                    ->withCustomProperties(
                        [
                            "alt"     => $uploadCategory->name,
                            "caption" => $uploadCategory->name,
                            "role"    => MediaHelper::MEDIA_ROLE_THUMBNAIL_IMAGE,
                        ]
                    )
                    ->toMediaCollection($uploadCategory->media_collection_name);
            }
        }

        if ($request->input('media_selected_thumbnail_image_url')) {
            self::deleteExtingThumbnailImage($uploadCategory);
            $mediaThumbnailImageUrl       = $request->input('media_selected_thumbnail_image_url');
            $mediaThumbnailImageExtension = pathinfo($mediaThumbnailImageUrl, PATHINFO_EXTENSION);
            $mediaThumbnailImageFileName  = MediaHelper::generateMediaName($uploadCategory->name, $mediaThumbnailImageExtension, 200);

            $uploadCategory->addMediaFromUrl($mediaThumbnailImageUrl)
                ->usingName($uploadCategory->name)
                ->usingFileName($mediaThumbnailImageFileName)
                ->withCustomProperties(
                    [
                        "caption" => $uploadCategory->name,
                        "alt"     => $uploadCategory->name,
                        "role"    => MediaHelper::MEDIA_ROLE_THUMBNAIL_IMAGE,
                    ]
                )
                ->toMediaCollection($uploadCategory->media_collection_name);
        }
    }

    private static function deleteExtingThumbnailImage(UploadCategory $uploadCategory)
    {
        $extingThumbnailImage = $uploadCategory->thumbnailImage();
        if ($extingThumbnailImage) {
            $extingThumbnailImage->delete();
        }
    }
}
