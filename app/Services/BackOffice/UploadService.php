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

    public function lazyLoad(Request $request, Upload $upload): Upload
    {
        $upload->load([
            'uploadCategory',
            'createdBy',
            'activities' => fn($query) => $query->latest()->take(5),
            'activities.causer',
            'uploadCategory.bloodline',
        ]);
        $upload->updated_by                  = $upload->updatedBy() ?? null;
        $upload->feature_image               = $upload->featureImage() ?? null;
        $upload->feature_video               = $upload->featureVideo() ?? null;
        $upload->main_media                  = $upload->mainMedia() ?? null;
        $upload->extra_medias                = $upload->extraMedias() ?? null;
        $upload->social_share_thumbnail_url = $upload->socialShareThumbnailUrl() ?? null;
        return $upload;
    }

    public function search(Request $request)
    {
        $perPage = 10;

        $uploads = Upload::query()->with("uploadCategory");
        if ($request->filled("per_page")) {
            $perPage = $request->input('per_page', $perPage);
        }

        if ($request->filled("is_active")) {
            $uploads = $uploads->where("is_active", $request->input('is_active') ? true : false);
        }

        if ($request->filled("is_inactive")) {
            $uploads = $uploads->where("is_active", $request->input('is_inactive') ? false : true);
        }

        if ($request->filled("upload_category_id")) {
            $uploads = $uploads->whereIn('upload_category_id', self::uploadCategoryTreeByUploadCategoryId($request->input('upload_category_id')));
        }

        if ($request->filled("created_by_id")) {
            $uploads = $uploads->where("created_by_id", $request->input('created_by_id'));
        }

        if ($request->filled("date")) {
            $date    = $request->input('date');
            $date    = is_string($date) ? new \DateTime($date) : $date;
            $uploads = $uploads->whereDate("created_at", '<=', $date);
        }

        if ($request->filled("search")) {
            $uploads = $uploads->where('name', 'like', '%' . $request->input('search') . '%')
                ->orWhere('brief', 'like', '%' . $request->input('search') . '%')
                ->orWhere('description', 'like', '%' . $request->input('search') . '%')
                ->orWhere('seo_brief', 'like', '%' . $request->input('search') . '%')
                ->orWhere('seo_description', 'like', '%' . $request->input('search') . '%')
                ->orWhere('seo_title', 'like', '%' . $request->input('search') . '%');
        }
        $uploads = $uploads->orderBy("id", "desc")->paginate($perPage)->appends($request->all());

        return $uploads;
    }

    public function save(UploadRequest $request, Upload $upload): array
    {
        DB::beginTransaction();
        try {
            $isCreate = isset($upload->id) ? false : true;

            LogBatch::startBatch();

            $upload->name               = $request->input('name');
            $upload->is_active          = $request->input("is_active") ? true : false;
            $upload->description        = $request->input('description');
            $upload->brief              = $request->input('brief');
            $upload->upload_category_id = $request->input('upload_category_id');
            $upload->upload_type        = $request->input('upload_type');
            $upload->seo_title          = $request->input('seo_title') ?? $request->input('name');
            $upload->seo_brief          = $request->input('seo_brief') ?? $request->input('brief');
            $upload->seo_keywords       = $request->input('seo_keywords') ? TagifyHelper::dataStringFormatFull($request->input('seo_keywords')) : null;
            if ($isCreate) {
                $upload->created_by_id = $upload->created_by_id ?? Auth::id();
            }
            $upload->save();

            self::saveFeatureImage($request, $upload);
            self::saveFeatureVideo($request, $upload);
            self::saveMainMedia($request, $upload);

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

    public function active(Upload $upload): array
    {
        DB::beginTransaction();
        try {
            LogBatch::startBatch();

            $upload->is_active = true;
            $upload->save();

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
                'request_data' => $upload,
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.upload.active.failed"),
            ];
        }
    }

    public function inactive(Upload $upload): array
    {
        DB::beginTransaction();
        try {
            LogBatch::startBatch();

            $upload->is_active = false;
            $upload->save();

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
                'request_data' => $upload,
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.upload.inactive.failed"),
            ];
        }
    }

    public function delete(Upload $upload): array
    {
        DB::beginTransaction();
        try {
            LogBatch::startBatch();

            $upload->delete();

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
                'request_data' => $upload,
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.upload.delete.failed"),
            ];
        }
    }

    private static function saveFeatureImage(UploadRequest $request, Upload $upload)
    {
        if ($request->hasFile('upload_feature_image')) {
            self::deleteExtingFeatureImage($upload);

            $featureImage = $request->file('upload_feature_image');

            if ($featureImage) {
                $extension = $featureImage->getClientOriginalExtension();
                $fileName  = MediaHelper::generateMediaName($upload->name, $extension, 200);

                $upload->addMedia($featureImage)
                    ->usingFileName($fileName)
                    ->usingName($upload->name)
                    ->withCustomProperties(
                        [
                            "alt"     => $upload->name,
                            "caption" => $upload->name,
                            "role"    => MediaHelper::MEDIA_ROLE_UPLOAD_FEATURE_IMAGE,
                        ]
                    )
                    ->toMediaCollection($upload->media_collection_name);
            }
        }

        if ($request->input('media_selected_feature_image_url')) {
            self::deleteExtingFeatureImage($upload);
            $mediaFeatureImageUrl       = $request->input('media_selected_feature_image_url');
            $mediaFeatureImageExtension = pathinfo($mediaFeatureImageUrl, PATHINFO_EXTENSION);
            $mediaFeatureImageFileName  = MediaHelper::generateMediaName($upload->name, $mediaFeatureImageExtension, 200);

            $upload->addMediaFromUrl($mediaFeatureImageUrl)
                ->usingName($upload->name)
                ->usingFileName($mediaFeatureImageFileName)
                ->withCustomProperties(
                    [
                        "caption" => $upload->name,
                        "alt"     => $upload->name,
                        "role"    => MediaHelper::MEDIA_ROLE_UPLOAD_FEATURE_IMAGE,
                    ]
                )
                ->toMediaCollection($upload->media_collection_name);
        }
    }

    private static function saveFeatureVideo(UploadRequest $request, Upload $upload)
    {
        if ($request->hasFile('upload_feature_video')) {
            self::deleteExtingFeatureVideo($upload);

            $featureVideo = $request->file('upload_feature_video');

            if ($featureVideo) {
                $extension = $featureVideo->getClientOriginalExtension();
                $fileName  = MediaHelper::generateMediaName($upload->name, $extension, 200);

                $upload->addMedia($featureVideo)
                    ->usingFileName($fileName)
                    ->usingName($upload->name)
                    ->withCustomProperties(
                        [
                            "alt"     => $upload->name,
                            "caption" => $upload->name,
                            "role"    => MediaHelper::MEDIA_ROLE_UPLOAD_FEATURE_VIDEO,
                        ]
                    )
                    ->toMediaCollection($upload->media_collection_name);
            }
        }

        if ($request->input('media_selected_feature_video_url')) {
            self::deleteExtingFeatureVideo($upload);
            $mediaFeatureVideoUrl       = $request->input('media_selected_feature_video_url');
            $mediaFeatureVideoExtension = pathinfo($mediaFeatureVideoUrl, PATHINFO_EXTENSION);
            $mediaFeatureVideoFileName  = MediaHelper::generateMediaName($upload->name, $mediaFeatureVideoExtension, 200);

            $upload->addMediaFromUrl($mediaFeatureVideoUrl)
                ->usingName($upload->name)
                ->usingFileName($mediaFeatureVideoFileName)
                ->withCustomProperties(
                    [
                        "caption" => $upload->name,
                        "alt"     => $upload->name,
                        "role"    => MediaHelper::MEDIA_ROLE_UPLOAD_FEATURE_VIDEO,
                    ]
                )
                ->toMediaCollection($upload->media_collection_name);
        }
    }

    private static function saveMainMedia(UploadRequest $request, Upload $upload)
    {
        if ($request->hasFile('upload_main_media')) {
            self::deleteExtingMainMedia($upload);

            $mainMedia = $request->file('upload_main_media');

            if ($mainMedia) {
                $extension = $mainMedia->getClientOriginalExtension();
                $fileName  = MediaHelper::generateMediaName($upload->name, $extension, 200);

                $upload->addMedia($mainMedia)
                    ->usingFileName($fileName)
                    ->usingName($upload->name)
                    ->withCustomProperties(
                        [
                            "alt"     => $upload->name,
                            "caption" => $upload->name,
                            "role"    => MediaHelper::MEDIA_ROLE_UPLOAD_MAIN_MEDIA,
                        ]
                    )
                    ->toMediaCollection($upload->media_collection_name);
            }
        }
    }

    private static function deleteExtingFeatureImage(Upload $upload)
    {
        $extingFeatureImage = $upload->featureImage();
        if ($extingFeatureImage) {
            $extingFeatureImage->delete();
        }
    }

    private static function deleteExtingFeatureVideo(Upload $upload)
    {
        $extingFeatureVideo = $upload->featureVideo();
        if ($extingFeatureVideo) {
            $extingFeatureVideo->delete();
        }
    }

    private static function deleteExtingMainMedia(Upload $upload)
    {
        $extingMainMedia = $upload->mainMedia();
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
