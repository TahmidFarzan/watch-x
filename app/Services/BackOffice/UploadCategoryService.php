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
        $record = UploadCategory::where('id', $id)->firstOrFail();
        return $record->bloodline()->pluck('id')->toArray();
    }

    public function new(): UploadCategory
    {
        return new UploadCategory();
    }

    public function record($slug): UploadCategory
    {
        return UploadCategory::where("slug", $slug)->firstOrFail();
    }

    public function lazyLoad(Request $request, UploadCategory $record): UploadCategory
    {
        $record->load([
            'parent',
            'bloodline',
            'createdBy',
            'activities' => fn($query) => $query->latest()->take(5),
            'activities.causer',
        ]);
        $record->updated_by      = $record->updatedBy() ?? null;
        $record->thumbnailImage = $record->thumbnailImage() ?? null;
        return $record;
    }

    public function search(Request $request)
    {
        $perPage = 10;

        $records = UploadCategory::query()->with("parent");
        if ($request->filled("per_page")) {
            $perPage = $request->input('per_page', $perPage);
        }

        if ($request->filled("is_active")) {
            $records = $records->where("is_active", $request->input('is_active') ? true : false);
        }

        if ($request->filled("is_inactive")) {
            $records = $records->where("is_active", $request->input('is_inactive') ? false : true);
        }

        if ($request->filled("parent_id")) {
            $records = $records->whereIn('id', self::treeById($request->input('parent_id')));
        }

        if ($request->filled("created_by_id")) {
            $records = $records->where("created_by_id", $request->input('created_by_id'));
        }

        if ($request->filled("date")) {
            $date    = $request->input('date');
            $date    = is_string($date) ? new \DateTime($date) : $date;
            $records = $records->whereDate("created_at", '<=', $date);
        }

        if ($request->filled("search")) {
            $records = $records->where('name', 'like', '%' . $request->input('search') . '%')
                ->orWhere('brief', 'like', '%' . $request->input('search') . '%')
                ->orWhere('description', 'like', '%' . $request->input('search') . '%')
                ->orWhere('seo_brief', 'like', '%' . $request->input('search') . '%')
                ->orWhere('seo_description', 'like', '%' . $request->input('search') . '%')
                ->orWhere('seo_title', 'like', '%' . $request->input('search') . '%');
        }
        $records = $records->orderBy("id", "desc")->paginate($perPage)->appends($request->all());

        return $records;
    }

    public function save(UploadCategoryRequest $request, UploadCategory $record): array
    {
        DB::beginTransaction();
        try {
            $isCreate = isset($record->id) ? false : true;

            LogBatch::startBatch();

            $record->name         = $request->input('name');
            $record->is_active    = $request->input("is_active") ? true : false;
            $record->description  = $request->input('description');
            $record->brief        = $request->input('brief');
            $record->parent_id    = ($request->input('has_parent')) ? $request->input('parent_id') : null;
            $record->seo_title    = $request->input('seo_title') ?? $request->input('name');
            $record->seo_brief    = $request->input('seo_brief') ?? $request->input('brief');
            $record->seo_keywords = $request->input('seo_keywords') ? TagifyHelper::dataStringFormatFull($request->input('seo_keywords')) : null;
            if ($isCreate) {
                $record->created_by_id = $record->created_by_id ?? Auth::id();
            }
            $record->save();

            self::saveImage($request, $record);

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

    public function active(UploadCategory $record): array
    {
        DB::beginTransaction();
        try {
            LogBatch::startBatch();

            $record->is_active = true;
            $record->save();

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
                'request_data' => $record,
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.upload_category.active.failed"),
            ];
        }
    }

    public function inactive(UploadCategory $record): array
    {
        DB::beginTransaction();
        try {
            LogBatch::startBatch();

            $record->is_active = false;
            $record->save();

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
                'request_data' => $record,
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.upload_category.inactive.failed"),
            ];
        }
    }

    public function delete(UploadCategory $record): array
    {
        DB::beginTransaction();
        try {
            LogBatch::startBatch();

            $record->delete();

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
                'request_data' => $record,
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.upload_category.delete.failed"),
            ];
        }
    }

    private static function saveImage(UploadCategoryRequest $request, UploadCategory $record)
    {
        if ($request->hasFile('upload_thumbnail_image')) {
            self::deleteExtingThumbnailImage($record);

            $thumbnailImage = $request->file('upload_thumbnail_image');

            if ($thumbnailImage) {
                $extension = $thumbnailImage->getClientOriginalExtension();
                $fileName  = MediaHelper::generateMediaName($record->name, $extension, 200);

                $record->addMedia($thumbnailImage)
                    ->usingFileName($fileName)
                    ->usingName($record->name)
                    ->withCustomProperties(
                        [
                            "alt"     => $record->name,
                            "caption" => $record->name,
                            "role"    => MediaHelper::MEDIA_ROLE_THUMBNAIL_IMAGE,
                        ]
                    )
                    ->toMediaCollection($record->media_collection_name);
            }
        }

        if ($request->input('media_selected_thumbnail_image_url')) {
            self::deleteExtingThumbnailImage($record);
            $mediaThumbnailImageUrl       = $request->input('media_selected_thumbnail_image_url');
            $mediaThumbnailImageExtension = pathinfo($mediaThumbnailImageUrl, PATHINFO_EXTENSION);
            $mediaThumbnailImageFileName  = MediaHelper::generateMediaName($record->name, $mediaThumbnailImageExtension, 200);

            $record->addMediaFromUrl($mediaThumbnailImageUrl)
                ->usingName($record->name)
                ->usingFileName($mediaThumbnailImageFileName)
                ->withCustomProperties(
                    [
                        "caption" => $record->name,
                        "alt"     => $record->name,
                        "role"    => MediaHelper::MEDIA_ROLE_THUMBNAIL_IMAGE,
                    ]
                )
                ->toMediaCollection($record->media_collection_name);
        }
    }

    private static function deleteExtingThumbnailImage(UploadCategory $record)
    {
        $extingThumbnailImage = $record->thumbnailImage();
        if ($extingThumbnailImage) {
            $extingThumbnailImage->delete();
        }
    }
}
