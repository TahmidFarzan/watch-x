<?php
namespace App\Services\BackOffice;

use App\Contracts\Service\BackOffice\UploadServiceContract;
use App\Helpers\MediaHelper;
use App\Helpers\TagifyHelper;
use App\Http\Requests\UploadRequest;
use App\Models\Upload;
use App\Models\UploadCategory;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Spatie\Activitylog\Facades\LogBatch;

class UploadService implements UploadServiceContract
{

    public function new (): Upload
    {
        return new Upload();
    }

    public function record($slug): Upload
    {
        return Upload::where("slug", $slug)->firstOrFail();
    }

    public function lazyLoad(Request $request, Upload $record): Upload
    {
        $record->load([
            'uploadCategory',
            'createdBy',
            'activities' => fn($query) => $query->latest()->take(5),
            'activities.causer',
            'uploadCategory.bloodline',
        ]);
        $record->updated_by                  = $record->updatedBy() ?? null;
        $record->feature_image               = $record->featureImage() ?? null;
        $record->feature_video               = $record->featureVideo() ?? null;
        $record->main_media                  = $record->mainMedia() ?? null;
        $record->extra_medias                = $record->extraMedias() ?? null;
        $record->social_share_thumbnail_url = $record->socialShareThumbnailUrl() ?? null;
        return $record;
    }

    public function search(Request $request)
    {
        $perPage = 10;

        $records = Upload::query()->with("uploadCategory");
        if ($request->filled("per_page")) {
            $perPage = $request->input('per_page', $perPage);
        }

        if ($request->filled("is_active")) {
            $records = $records->where("is_active", $request->input('is_active') ? true : false);
        }

        if ($request->filled("is_inactive")) {
            $records = $records->where("is_active", $request->input('is_inactive') ? false : true);
        }

        if ($request->filled("upload_category_id")) {
            $records = $records->whereIn('upload_category_id', self::uploadCategoryTreeByUploadCategoryId($request->input('upload_category_id')));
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

    public function save(UploadRequest $request, Upload $record): array
    {
        DB::beginTransaction();
        try {
            $isCreate = isset($record->id) ? false : true;

            LogBatch::startBatch();

            $record->name               = $request->input('name');
            $record->is_active          = $request->input("is_active") ? true : false;
            $record->description        = $request->input('description');
            $record->brief              = $request->input('brief');
            $record->upload_category_id = $request->input('upload_category_id');
            $record->upload_type        = $request->input('upload_type');
            $record->seo_title          = $request->input('seo_title') ?? $request->input('name');
            $record->seo_brief          = $request->input('seo_brief') ?? $request->input('brief');
            $record->seo_keywords       = $request->input('seo_keywords') ? TagifyHelper::dataStringFormatFull($request->input('seo_keywords')) : null;
            if ($isCreate) {
                $record->created_by_id = $record->created_by_id ?? Auth::id();
            }
            $record->save();

            self::saveFeatureImage($request, $record);
            self::saveFeatureVideo($request, $record);
            self::saveMainMedia($request, $record);

            LogBatch::endBatch();
            DB::commit();

            return [
                "status"  => "success",
                "message" => __("status-messages.upload.save.success"),
            ];
        } catch (Exception $ex) {
            DB::rollback();

            Log::error("Upload Category save failed.", [
                'exception'    => $ex,
                'request_data' => $request->input(),
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.upload.save.failed"),
            ];
        }
    }

    public function active(Upload $record): array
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
                "message" => __("status-messages.upload.active.success"),
            ];
        } catch (Exception $ex) {
            DB::rollback();

            Log::error("Upload Category active failed.", [
                'exception'    => $ex,
                'request_data' => $record,
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.upload.active.failed"),
            ];
        }
    }

    public function inactive(Upload $record): array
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
                "message" => __("status-messages.upload.inactive.success"),
            ];
        } catch (Exception $ex) {
            DB::rollback();

            Log::error("Upload Category inactive failed.", [
                'exception'    => $ex,
                'request_data' => $record,
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.upload.inactive.failed"),
            ];
        }
    }

    public function delete(Upload $record): array
    {
        DB::beginTransaction();
        try {
            LogBatch::startBatch();

            $record->delete();

            LogBatch::endBatch();
            DB::commit();

            return [
                "status"  => "success",
                "message" => __("status-messages.upload.delete.success"),
            ];
        } catch (Exception $ex) {
            DB::rollback();

            Log::error("Upload Category delete failed.", [
                'exception'    => $ex,
                'request_data' => $record,
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.upload.delete.failed"),
            ];
        }
    }

    private static function saveFeatureImage(UploadRequest $request, Upload $record)
    {
        if ($request->hasFile('upload_feature_image')) {
            self::deleteExtingFeatureImage($record);

            $featureImage = $request->file('upload_feature_image');

            if ($featureImage) {
                $extension = $featureImage->getClientOriginalExtension();
                $fileName  = MediaHelper::generateMediaName($record->name, $extension, 200);

                $record->addMedia($featureImage)
                    ->usingFileName($fileName)
                    ->usingName($record->name)
                    ->withCustomProperties(
                        [
                            "alt"     => $record->name,
                            "caption" => $record->name,
                            "role"    => MediaHelper::MEDIA_ROLE_UPLOAD_FEATURE_IMAGE,
                        ]
                    )
                    ->toMediaCollection($record->media_collection_name);
            }
        }

        if ($request->input('media_selected_feature_image_url')) {
            self::deleteExtingFeatureImage($record);
            $mediaFeatureImageUrl       = $request->input('media_selected_feature_image_url');
            $mediaFeatureImageExtension = pathinfo($mediaFeatureImageUrl, PATHINFO_EXTENSION);
            $mediaFeatureImageFileName  = MediaHelper::generateMediaName($record->name, $mediaFeatureImageExtension, 200);

            $record->addMediaFromUrl($mediaFeatureImageUrl)
                ->usingName($record->name)
                ->usingFileName($mediaFeatureImageFileName)
                ->withCustomProperties(
                    [
                        "caption" => $record->name,
                        "alt"     => $record->name,
                        "role"    => MediaHelper::MEDIA_ROLE_UPLOAD_FEATURE_IMAGE,
                    ]
                )
                ->toMediaCollection($record->media_collection_name);
        }
    }

    private static function saveFeatureVideo(UploadRequest $request, Upload $record)
    {
        if ($request->hasFile('upload_feature_video')) {
            self::deleteExtingFeatureVideo($record);

            $featureVideo = $request->file('upload_feature_video');

            if ($featureVideo) {
                $extension = $featureVideo->getClientOriginalExtension();
                $fileName  = MediaHelper::generateMediaName($record->name, $extension, 200);

                $record->addMedia($featureVideo)
                    ->usingFileName($fileName)
                    ->usingName($record->name)
                    ->withCustomProperties(
                        [
                            "alt"     => $record->name,
                            "caption" => $record->name,
                            "role"    => MediaHelper::MEDIA_ROLE_UPLOAD_FEATURE_VIDEO,
                        ]
                    )
                    ->toMediaCollection($record->media_collection_name);
            }
        }

        if ($request->input('media_selected_feature_video_url')) {
            self::deleteExtingFeatureVideo($record);
            $mediaFeatureVideoUrl       = $request->input('media_selected_feature_video_url');
            $mediaFeatureVideoExtension = pathinfo($mediaFeatureVideoUrl, PATHINFO_EXTENSION);
            $mediaFeatureVideoFileName  = MediaHelper::generateMediaName($record->name, $mediaFeatureVideoExtension, 200);

            $record->addMediaFromUrl($mediaFeatureVideoUrl)
                ->usingName($record->name)
                ->usingFileName($mediaFeatureVideoFileName)
                ->withCustomProperties(
                    [
                        "caption" => $record->name,
                        "alt"     => $record->name,
                        "role"    => MediaHelper::MEDIA_ROLE_UPLOAD_FEATURE_VIDEO,
                    ]
                )
                ->toMediaCollection($record->media_collection_name);
        }
    }

    private static function saveMainMedia(UploadRequest $request, Upload $record)
    {
        if ($request->hasFile('upload_main_media')) {
            self::deleteExtingMainMedia($record);

            $mainMedia = $request->file('upload_main_media');

            if ($mainMedia) {
                $extension = $mainMedia->getClientOriginalExtension();
                $fileName  = MediaHelper::generateMediaName($record->name, $extension, 200);

                $record->addMedia($mainMedia)
                    ->usingFileName($fileName)
                    ->usingName($record->name)
                    ->withCustomProperties(
                        [
                            "alt"     => $record->name,
                            "caption" => $record->name,
                            "role"    => MediaHelper::MEDIA_ROLE_UPLOAD_MAIN_MEDIA,
                        ]
                    )
                    ->toMediaCollection($record->media_collection_name);
            }
        }
    }

    private static function deleteExtingFeatureImage(Upload $record)
    {
        $extingFeatureImage = $record->featureImage();
        if ($extingFeatureImage) {
            $extingFeatureImage->delete();
        }
    }

    private static function deleteExtingFeatureVideo(Upload $record)
    {
        $extingFeatureVideo = $record->featureVideo();
        if ($extingFeatureVideo) {
            $extingFeatureVideo->delete();
        }
    }

    private static function deleteExtingMainMedia(Upload $record)
    {
        $extingMainMedia = $record->mainMedia();
        if ($extingMainMedia) {
            $extingMainMedia->delete();
        }
    }

    private function uploadCategoryTreeByUploadCategoryId($id): array
    {
        $uploadCategory = UploadCategory::where('id', $id)->firstOrFail();
        return $uploadCategory->bloodline()->pluck('id')->toArray();
    }

}
