<?php

namespace App\Services\BackOffice;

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

class UploadCategoryManagementService
{
    public function treeById(int $id): array
    {
        $category = UploadCategory::where('id', $id)->firstOrFail();
        return $category->bloodline()->pluck('id')->toArray();
    }

    public function new(): UploadCategory
    {
        return new UploadCategory();
    }

    public function findBySlug(string $slug): UploadCategory
    {
        return UploadCategory::where('slug', $slug)->firstOrFail();
    }

    public function loadRelations(UploadCategory $category): UploadCategory
    {
        $category->load([
            'parent',
            'bloodline',
            'createdBy',
            'activities' => fn($query) => $query->latest()->take(5),
            'activities.causer',
        ]);

        $category->updated_by = $category->updatedBy() ?? null;
        $category->thumbnailImage = $category->thumbnailImage() ?? null;

        return $category;
    }

    public function search(Request $request)
    {
        $perPage = $request->input('per_page', 10);

        $query = UploadCategory::query()->with('parent');

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        if ($request->filled('is_inactive')) {
            $query->where('is_active', ! $request->boolean('is_inactive'));
        }

        if ($request->filled('parent_id')) {
            $query->whereIn('id', $this->treeById($request->input('parent_id')));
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

    public function save(UploadCategoryRequest $request, UploadCategory $category): array
    {
        DB::beginTransaction();

        try {
            $isNew = empty($category->id);

            LogBatch::startBatch();

            $category->name = $request->input('name');
            $category->is_active = $request->boolean('is_active');
            $category->description = $request->input('description');
            $category->brief = $request->input('brief');
            $category->parent_id = $request->boolean('has_parent') ? $request->input('parent_id') : null;
            $category->seo_title = $request->input('seo_title') ?? $request->input('name');
            $category->seo_brief = $request->input('seo_brief') ?? $request->input('brief');
            $category->seo_keywords = $request->filled('seo_keywords')
                ? TagifyHelper::dataStringFormatFull($request->input('seo_keywords'))
                : null;

            if ($isNew) {
                $category->created_by_id = $category->created_by_id ?? Auth::id();
            }

            $category->save();

            $this->saveImage($request, $category);

            LogBatch::endBatch();
            DB::commit();

            return [
                'status' => 'success',
                'message' => __('status-messages.upload_category.save.success'),
            ];
        } catch (Exception $exception) {
            DB::rollback();

            Log::error('Upload Category save failed.', [
                'exception' => $exception,
                'request_data' => $request->input(),
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.upload_category.save.failed'),
            ];
        }
    }

    public function activate(UploadCategory $category): array
    {
        DB::beginTransaction();

        try {
            LogBatch::startBatch();

            $category->is_active = true;
            $category->save();

            LogBatch::endBatch();
            DB::commit();

            return [
                'status' => 'success',
                'message' => __('status-messages.upload_category.active.success'),
            ];
        } catch (Exception $exception) {
            DB::rollback();

            Log::error('Upload Category active failed.', [
                'exception' => $exception,
                'request_data' => $category,
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.upload_category.active.failed'),
            ];
        }
    }

    public function deactivate(UploadCategory $category): array
    {
        DB::beginTransaction();

        try {
            LogBatch::startBatch();

            $category->is_active = false;
            $category->save();

            LogBatch::endBatch();
            DB::commit();

            return [
                'status' => 'success',
                'message' => __('status-messages.upload_category.inactive.success'),
            ];
        } catch (Exception $exception) {
            DB::rollback();

            Log::error('Upload Category inactive failed.', [
                'exception' => $exception,
                'request_data' => $category,
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.upload_category.inactive.failed'),
            ];
        }
    }

    public function delete(UploadCategory $category): array
    {
        DB::beginTransaction();

        try {
            LogBatch::startBatch();

            $category->delete();

            LogBatch::endBatch();
            DB::commit();

            return [
                'status' => 'success',
                'message' => __('status-messages.upload_category.delete.success'),
            ];
        } catch (Exception $exception) {
            DB::rollback();

            Log::error('Upload Category delete failed.', [
                'exception' => $exception,
                'request_data' => $category,
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.upload_category.delete.failed'),
            ];
        }
    }

    private function saveImage(UploadCategoryRequest $request, UploadCategory $category)
    {
        if ($request->hasFile('upload_thumbnail_image')) {
            $this->deleteExistingThumbnailImage($category);

            $file = $request->file('upload_thumbnail_image');
            $extension = $file->getClientOriginalExtension();
            $fileName = MediaHelper::generateMediaName($category->name, $extension, 200);

            $category->addMedia($file)
                ->usingFileName($fileName)
                ->usingName($category->name)
                ->withCustomProperties([
                    'alt' => $category->name,
                    'caption' => $category->name,
                    'role' => MediaHelper::MEDIA_ROLE_THUMBNAIL_IMAGE,
                ])
                ->toMediaCollection($category->media_collection_name);
        }

        if ($request->filled('media_selected_thumbnail_image_url')) {
            $this->deleteExistingThumbnailImage($category);

            $url = $request->input('media_selected_thumbnail_image_url');
            $extension = pathinfo($url, PATHINFO_EXTENSION);
            $fileName = MediaHelper::generateMediaName($category->name, $extension, 200);

            $category->addMediaFromUrl($url)
                ->usingName($category->name)
                ->usingFileName($fileName)
                ->withCustomProperties([
                    'caption' => $category->name,
                    'alt' => $category->name,
                    'role' => MediaHelper::MEDIA_ROLE_THUMBNAIL_IMAGE,
                ])
                ->toMediaCollection($category->media_collection_name);
        }
    }

    private function deleteExistingThumbnailImage(UploadCategory $category)
    {
        $existing = $category->thumbnailImage();

        if ($existing) {
            $existing->delete();
        }
    }
}
