<?php
namespace App\Services\BackOffice;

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
        $uploadCategory = UploadCategory::where('id', $id)->firstOrFail();
        return $uploadCategory->bloodline()->pluck('id')->toArray();
    }

    public function new (): UploadCategory
    {
        return new UploadCategory();
    }

    public function findBySlug(string $slug): UploadCategory
    {
        return UploadCategory::where('slug', $slug)->firstOrFail();
    }

    public function loadRelations(UploadCategory $uploadCategory): UploadCategory
    {
        $uploadCategory->load([
            'parent',
            'bloodline',
            'createdBy',
            'activities' => fn($query) => $query->latest()->take(5),
            'activities.causer',
        ]);

        $uploadCategory->updated_by = $uploadCategory->updatedBy() ?? null;

        return $uploadCategory;
    }

    public function search(Request $request)
    {
        $perPage = $request->input('per_page', 10);

        $query = UploadCategory::query()->with('parent');

        if ($request->filled('is_active') && $request->boolean('is_active') == true) {
            $query->where('is_active', true);
        }

        if ($request->filled('is_active') && $request->boolean('is_active') == false) {
            $query->where('is_active', false);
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

    public function save(UploadCategoryRequest $request, UploadCategory $uploadCategory): array
    {
        try {
            $isNew = empty($uploadCategory->id);

            DB::transaction(function () use ($request, $uploadCategory, $isNew) {
                LogBatch::startBatch();

                $uploadCategory->name         = $request->input('name');
                $uploadCategory->is_active    = $request->boolean('is_active');
                $uploadCategory->description  = $request->input('description');
                $uploadCategory->brief        = $request->input('brief');
                $uploadCategory->parent_id    = $request->boolean('has_parent') ? $request->input('parent_id') : null;
                $uploadCategory->seo_title    = $request->input('seo_title') ?? $request->input('name');
                $uploadCategory->seo_brief    = $request->input('seo_brief') ?? $request->input('brief');
                $uploadCategory->seo_keywords = $request->filled('seo_keywords')
                    ? TagifyHelper::dataStringFormatFull($request->input('seo_keywords'))
                    : null;

                if ($isNew) {
                    $uploadCategory->created_by_id = $uploadCategory->created_by_id ?? Auth::id();
                }
                $uploadCategory->thumbnail_url = $request->input('thumbnail_url');

                $uploadCategory->save();

                LogBatch::endBatch();
            });

            return [
                'status'  => 'success',
                'message' => __('status-messages.upload_category.save.success'),
            ];
        } catch (Exception $exception) {

            Log::error('Upload Category save failed.', [
                'exception' => $exception,
            ]);

            return [
                'status'  => 'error',
                'message' => __('status-messages.upload_category.save.failed'),
            ];
        }
    }

    public function activate(UploadCategory $uploadCategory): array
    {
        try {

            DB::transaction(function () use ($uploadCategory) {
                LogBatch::startBatch();

                $uploadCategory->is_active = true;
                $uploadCategory->save();

                LogBatch::endBatch();
            });

            return [
                'status'  => 'success',
                'message' => __('status-messages.upload_category.active.success'),
            ];
        } catch (Exception $exception) {

            Log::error('Upload Category active failed.', [
                'exception' => $exception,
            ]);

            return [
                'status'  => 'error',
                'message' => __('status-messages.upload_category.active.failed'),
            ];
        }
    }

    public function deactivate(UploadCategory $uploadCategory): array
    {
        try {

            DB::transaction(function () use ($uploadCategory) {
                LogBatch::startBatch();

                $uploadCategory->is_active = false;
                $uploadCategory->save();

                LogBatch::endBatch();
            });

            return [
                'status'  => 'success',
                'message' => __('status-messages.upload_category.inactive.success'),
            ];
        } catch (Exception $exception) {

            Log::error('Upload Category inactive failed.', [
                'exception' => $exception,
            ]);

            return [
                'status'  => 'error',
                'message' => __('status-messages.upload_category.inactive.failed'),
            ];
        }
    }

    public function delete(UploadCategory $uploadCategory): array
    {
        try {

            DB::transaction(function () use ($uploadCategory) {
                LogBatch::startBatch();

                $uploadCategory->delete();

                LogBatch::endBatch();
            });

            return [
                'status'  => 'success',
                'message' => __('status-messages.upload_category.delete.success'),
            ];
        } catch (Exception $exception) {

            Log::error('Upload Category delete failed.', [
                'exception' => $exception,
            ]);

            return [
                'status'  => 'error',
                'message' => __('status-messages.upload_category.delete.failed'),
            ];
        }
    }

}
