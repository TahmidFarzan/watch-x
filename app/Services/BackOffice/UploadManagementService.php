<?php
namespace App\Services\BackOffice;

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
    public function new (): Upload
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
            "uploadTags",
            'uploadCategory',
            'createdBy',
            'activities'          => fn($query)          => $query->latest()->take(5),
            'activities.causer',
            'uploadDownloadLinks' => fn($query) => $query->latest()->take(5),
            "uploadDownloadLinks.uploadDownloadResolution",
        ]);

        $upload->updated_by = $upload->updatedBy() ?? null;
        return $upload;
    }

    public function search(Request $request)
    {
        $perPage = $request->input('per_page', 10);

        $query = Upload::query()->with('uploadCategory');

        if ($request->filled('is_active') && $request->boolean('is_active') == true) {
            $query->where('is_active', true);
        }

        if ($request->filled('is_active') && $request->boolean('is_active') == false) {
            $query->where('is_active', false);
        }

        if ($request->filled('upload_category_id')) {
            $ids = $this->categoryTree($request->input('upload_category_id'));
            $query->whereIn('upload_category_id', $ids);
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
        try {
            $isNew = empty($upload->id);

            DB::transaction(function () use ($request, $upload, $isNew) {
                LogBatch::startBatch();

                $upload->name               = $request->input('name');
                $upload->is_active          = $request->boolean('is_active');
                $upload->is_trending        = $request->boolean('is_trending');
                $upload->released_date      = $request->input('released_date');
                $upload->description        = $request->input('description');
                $upload->brief              = $request->input('brief');
                $upload->upload_category_id = $request->input('upload_category_id');
                $upload->seo_title          = $request->input('seo_title') ?? $request->input('name');
                $upload->seo_brief          = $request->input('seo_brief') ?? $request->input('brief');
                $upload->seo_keywords       = $request->filled('seo_keywords')
                    ? TagifyHelper::dataStringFormatFull($request->input('seo_keywords'))
                    : null;

                if ($isNew) {
                    $upload->created_by_id = $upload->created_by_id ?? Auth::id();
                }

                $upload->feature_image_url = $request->input('feature_image_url');
                $upload->social_thumbnail_url = $request->input('social_thumbnail_url');

                $upload->save();

                self::syncUploadTags($request, $upload);

                LogBatch::endBatch();
            });

            return [
                'status'  => 'success',
                'message' => __('status-messages.upload.save.success'),
            ];
        } catch (Exception $exception) {

            Log::error('Upload save failed.', [
                'exception' => $exception,
            ]);

            return [
                'status'  => 'error',
                'message' => __('status-messages.upload.save.failed'),
            ];
        }
    }

    public function activate(Upload $upload): array
    {
        try {

            DB::transaction(function () use ($upload) {
                LogBatch::startBatch();

                $upload->is_active = true;
                $upload->save();

                LogBatch::endBatch();
            });

            return [
                'status'  => 'success',
                'message' => __('status-messages.upload.active.success'),
            ];
        } catch (Exception $exception) {

            Log::error('Upload activate failed.', [
                'exception' => $exception,
            ]);

            return [
                'status'  => 'error',
                'message' => __('status-messages.upload.active.failed'),
            ];
        }
    }

    public function deactivate(Upload $upload): array
    {
        try {

            DB::transaction(function () use ($upload) {
                LogBatch::startBatch();

                $upload->is_active = false;
                $upload->save();

                LogBatch::endBatch();
            });

            return [
                'status'  => 'success',
                'message' => __('status-messages.upload.inactive.success'),
            ];
        } catch (Exception $exception) {

            Log::error('Upload deactivate failed.', [
                'exception' => $exception,
            ]);

            return [
                'status'  => 'error',
                'message' => __('status-messages.upload.inactive.failed'),
            ];
        }
    }

    public function delete(Upload $upload): array
    {
        try {

            DB::transaction(function () use ($upload) {
                LogBatch::startBatch();

                $upload->delete();

                LogBatch::endBatch();
            });

            return [
                'status'  => 'success',
                'message' => __('status-messages.upload.delete.success'),
            ];
        } catch (Exception $exception) {

            Log::error('Upload delete failed.', [
                'exception' => $exception,
            ]);

            return [
                'status'  => 'error',
                'message' => __('status-messages.upload.delete.failed'),
            ];
        }
    }

    private function categoryTree(int $id): array
    {
        $category = UploadCategory::where('id', $id)->firstOrFail();
        return $category->bloodline()->pluck('id')->toArray();
    }

    private static function syncUploadTags(UploadRequest $request, Upload $upload): void
    {
        $upload->uploadTags()->sync($request->input('upload_tag_ids', []));
    }
}
