<?php

namespace App\Services\BackOffice;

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

class UploadManagementService
{
    public function new(): Upload
    {
        return new Upload();
    }

    public function findBySlug(string $slug): Upload
    {
        return Upload::where('slug', $slug)->firstOrFail();
    }

    public function loadRelations(Upload $upload): Upload
    {
        $upload->load([
            'uploadCategory',
            'createdBy',
            'activities' => fn($query) => $query->latest()->take(5),
            'activities.causer',
            'uploadCategory.bloodline',
        ]);

        $upload->updated_by = $upload->updatedBy() ?? null;
        $upload->feature_image = $upload->featureImage() ?? null;
        $upload->feature_video = $upload->featureVideo() ?? null;
        $upload->main_media = $upload->mainMedia() ?? null;
        $upload->extra_medias = $upload->extraMedias() ?? null;
        $upload->social_share_thumbnail_url = $upload->socialShareThumbnailUrl() ?? null;

        return $upload;
    }

    public function search(Request $request)
    {
        $perPage = $request->input('per_page', 10);

        $query = Upload::query()->with('uploadCategory');

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        if ($request->filled('is_inactive')) {
            $query->where('is_active', ! $request->boolean('is_inactive'));
        }

        if ($request->filled('upload_category_id')) {
            $ids = $this->categoryTree($request->input('upload_category_id'));
            $query->whereIn('upload_category_id', $ids);
        }

        if ($request->filled('created_by_id')) {
            $query->where('created_by_id', $request->input('created_by_id'));
        }

        if ($request->filled('date')) {
            $date = $request->input('date');
            $date = is_string($date) ? new \DateTime($date) : $date;
            $query->whereDate('created_at', '<=', $date);
        }

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('brief', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('seo_brief', 'like', "%{$search}%")
                    ->orWhere('seo_description', 'like', "%{$search}%")
                    ->orWhere('seo_title', 'like', "%{$search}%");
            });
        }

        return $query->orderByDesc('id')
            ->paginate($perPage)
            ->appends($request->all());
    }

    public function save(UploadRequest $request, Upload $upload): array
    {
        DB::beginTransaction();

        try {
            $isNew = empty($upload->id);

            LogBatch::startBatch();

            $upload->name = $request->input('name');
            $upload->is_active = $request->boolean('is_active');
            $upload->description = $request->input('description');
            $upload->brief = $request->input('brief');
            $upload->upload_category_id = $request->input('upload_category_id');
            $upload->upload_type = $request->input('upload_type');
            $upload->seo_title = $request->input('seo_title') ?? $request->input('name');
            $upload->seo_brief = $request->input('seo_brief') ?? $request->input('brief');
            $upload->seo_keywords = $request->filled('seo_keywords')
                ? TagifyHelper::dataStringFormatFull($request->input('seo_keywords'))
                : null;

            if ($isNew) {
                $upload->created_by_id = $upload->created_by_id ?? Auth::id();
            }

            $upload->save();

            $this->saveFeatureImage($request, $upload);
            $this->saveFeatureVideo($request, $upload);
            $this->saveMainMedia($request, $upload);

            LogBatch::endBatch();
            DB::commit();

            return [
                'status' => 'success',
                'message' => __('status-messages.upload.save.success'),
            ];
        } catch (Exception $exception) {
            DB::rollback();

            Log::error('Upload save failed.', [
                'exception' => $exception,
                'request_data' => $request->input(),
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.upload.save.failed'),
            ];
        }
    }

    public function activate(Upload $upload): array
    {
        DB::beginTransaction();

        try {
            LogBatch::startBatch();

            $upload->is_active = true;
            $upload->save();

            LogBatch::endBatch();
            DB::commit();

            return [
                'status' => 'success',
                'message' => __('status-messages.upload.active.success'),
            ];
        } catch (Exception $exception) {
            DB::rollback();

            Log::error('Upload activate failed.', [
                'exception' => $exception,
                'request_data' => $upload,
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.upload.active.failed'),
            ];
        }
    }

    public function deactivate(Upload $upload): array
    {
        DB::beginTransaction();

        try {
            LogBatch::startBatch();

            $upload->is_active = false;
            $upload->save();

            LogBatch::endBatch();
            DB::commit();

            return [
                'status' => 'success',
                'message' => __('status-messages.upload.inactive.success'),
            ];
        } catch (Exception $exception) {
            DB::rollback();

            Log::error('Upload deactivate failed.', [
                'exception' => $exception,
                'request_data' => $upload,
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.upload.inactive.failed'),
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
                'status' => 'success',
                'message' => __('status-messages.upload.delete.success'),
            ];
        } catch (Exception $exception) {
            DB::rollback();

            Log::error('Upload delete failed.', [
                'exception' => $exception,
                'request_data' => $upload,
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.upload.delete.failed'),
            ];
        }
    }

    private function saveFeatureImage(UploadRequest $request, Upload $upload)
    {
        if ($request->hasFile('upload_feature_image')) {
            $this->deleteFeatureImage($upload);

            $file = $request->file('upload_feature_image');
            $extension = $file->getClientOriginalExtension();
            $fileName = MediaHelper::generateMediaName($upload->name, $extension, 200);

            $upload->addMedia($file)
                ->usingFileName($fileName)
                ->usingName($upload->name)
                ->withCustomProperties([
                    'alt' => $upload->name,
                    'caption' => $upload->name,
                    'role' => MediaHelper::MEDIA_ROLE_UPLOAD_FEATURE_IMAGE,
                ])
                ->toMediaCollection($upload->media_collection_name);
        }

        if ($request->filled('media_selected_feature_image_url')) {
            $this->deleteFeatureImage($upload);

            $url = $request->input('media_selected_feature_image_url');
            $extension = pathinfo($url, PATHINFO_EXTENSION);
            $fileName = MediaHelper::generateMediaName($upload->name, $extension, 200);

            $upload->addMediaFromUrl($url)
                ->usingName($upload->name)
                ->usingFileName($fileName)
                ->withCustomProperties([
                    'caption' => $upload->name,
                    'alt' => $upload->name,
                    'role' => MediaHelper::MEDIA_ROLE_UPLOAD_FEATURE_IMAGE,
                ])
                ->toMediaCollection($upload->media_collection_name);
        }
    }

    private function saveFeatureVideo(UploadRequest $request, Upload $upload)
    {
        if ($request->hasFile('upload_feature_video')) {
            $this->deleteFeatureVideo($upload);

            $file = $request->file('upload_feature_video');
            $extension = $file->getClientOriginalExtension();
            $fileName = MediaHelper::generateMediaName($upload->name, $extension, 200);

            $upload->addMedia($file)
                ->usingFileName($fileName)
                ->usingName($upload->name)
                ->withCustomProperties([
                    'alt' => $upload->name,
                    'caption' => $upload->name,
                    'role' => MediaHelper::MEDIA_ROLE_UPLOAD_FEATURE_VIDEO,
                ])
                ->toMediaCollection($upload->media_collection_name);
        }

        if ($request->filled('media_selected_feature_video_url')) {
            $this->deleteFeatureVideo($upload);

            $url = $request->input('media_selected_feature_video_url');
            $extension = pathinfo($url, PATHINFO_EXTENSION);
            $fileName = MediaHelper::generateMediaName($upload->name, $extension, 200);

            $upload->addMediaFromUrl($url)
                ->usingName($upload->name)
                ->usingFileName($fileName)
                ->withCustomProperties([
                    'caption' => $upload->name,
                    'alt' => $upload->name,
                    'role' => MediaHelper::MEDIA_ROLE_UPLOAD_FEATURE_VIDEO,
                ])
                ->toMediaCollection($upload->media_collection_name);
        }
    }

    private function saveMainMedia(UploadRequest $request, Upload $upload)
    {
        if ($request->hasFile('upload_main_media')) {
            $this->deleteMainMedia($upload);

            $file = $request->file('upload_main_media');
            $extension = $file->getClientOriginalExtension();
            $fileName = MediaHelper::generateMediaName($upload->name, $extension, 200);

            $upload->addMedia($file)
                ->usingFileName($fileName)
                ->usingName($upload->name)
                ->withCustomProperties([
                    'alt' => $upload->name,
                    'caption' => $upload->name,
                    'role' => MediaHelper::MEDIA_ROLE_UPLOAD_MAIN_MEDIA,
                ])
                ->toMediaCollection($upload->media_collection_name);
        }
    }

    private function deleteFeatureImage(Upload $upload)
    {
        $existing = $upload->featureImage();

        if ($existing) {
            $existing->delete();
        }
    }

    private function deleteFeatureVideo(Upload $upload)
    {
        $existing = $upload->featureVideo();

        if ($existing) {
            $existing->delete();
        }
    }

    private function deleteMainMedia(Upload $upload)
    {
        $existing = $upload->mainMedia();

        if ($existing) {
            $existing->delete();
        }
    }

    private function categoryTree(int $id): array
    {
        $category = UploadCategory::where('id', $id)->firstOrFail();
        return $category->bloodline()->pluck('id')->toArray();
    }
}
