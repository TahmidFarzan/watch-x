<?php

namespace App\Services\BackOffice;

use App\Helpers\TagifyHelper;
use App\Http\Requests\UploadResolutionRequest;
use App\Models\UploadResolution;
use Exception;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Spatie\Activitylog\Facades\LogBatch;

class UploadResolutionManagementService
{
    public function new(): UploadResolution
    {
        return new UploadResolution();
    }

    public function findBySlug(string $slug): UploadResolution
    {
        return UploadResolution::where('slug', $slug)->firstOrFail();
    }

    public function loadRelations(UploadResolution $uploadResolution): UploadResolution
    {
        $uploadResolution->load([
            'createdBy',
            'activities' => fn($query) => $query->latest()->take(5),
            'activities.causer',
        ]);

        $uploadResolution->updated_by = $uploadResolution->updatedBy() ?? null;

        return $uploadResolution;
    }

    public function search(Request $request): LengthAwarePaginator
    {
        $perPage = 10;

        $query = UploadResolution::query();

        if ($request->filled('per_page')) {
            $perPage = (int) $request->input('per_page', $perPage);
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

            $query->where(function ($searchQuery) use ($search) {
                $searchQuery
                    ->where('name', 'like', '%' . $search . '%')
                    ->orWhere('brief', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%')
                    ->orWhere('seo_brief', 'like', '%' . $search . '%')
                    ->orWhere('seo_description', 'like', '%' . $search . '%')
                    ->orWhere('seo_title', 'like', '%' . $search . '%');
            });
        }

        return $query
            ->orderByDesc('id')
            ->paginate($perPage)
            ->appends($request->all());
    }

    public function save(UploadResolutionRequest $request, UploadResolution $uploadResolution): array
    {
        DB::beginTransaction();

        try {
            $isNewUploadResolution = ! isset($uploadResolution->id);

            LogBatch::startBatch();

            $uploadResolution->name         = $request->input('name');
            $uploadResolution->brief        = $request->input('brief');
            if ($isNewUploadResolution) {
                $uploadResolution->created_by_id = $uploadResolution->created_by_id ?? Auth::id();
            }

            $uploadResolution->save();

            LogBatch::endBatch();
            DB::commit();

            return [
                'status'  => 'success',
                'message' => __('status-messages.upload_resolution.save.success'),
            ];
        } catch (Exception $exception) {
            DB::rollBack();

            Log::error('Upload tag save failed.', [
                'exception'    => $exception,
                'request_data' => $request->input(),
            ]);

            return [
                'status'  => 'error',
                'message' => __('status-messages.upload_resolution.save.failed'),
            ];
        }
    }
    
    public function delete(UploadResolution $uploadResolution): array
    {
        DB::beginTransaction();

        try {
            LogBatch::startBatch();

            $uploadResolution->delete();

            LogBatch::endBatch();
            DB::commit();

            return [
                'status'  => 'success',
                'message' => __('status-messages.upload_resolution.delete.success'),
            ];
        } catch (Exception $exception) {
            DB::rollBack();

            Log::error('Upload tag delete failed.', [
                'exception'    => $exception,
                'request_data' => $uploadResolution,
            ]);

            return [
                'status'  => 'error',
                'message' => __('status-messages.upload_resolution.delete.failed'),
            ];
        }
    }
}
