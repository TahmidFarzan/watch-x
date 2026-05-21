<?php
namespace App\Services\BackOffice;

use App\Http\Requests\UploadDownloadResolutionRequest;
use App\Models\UploadDownloadResolution;
use Exception;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Spatie\Activitylog\Facades\LogBatch;

class UploadDownloadResolutionManagementService
{
    public function new (): UploadDownloadResolution
    {
        return new UploadDownloadResolution();
    }

    public function findBySlug(string $slug): UploadDownloadResolution
    {
        return UploadDownloadResolution::where('slug', $slug)->firstOrFail();
    }

    public function loadRelations(UploadDownloadResolution $uploadDownloadResolution): UploadDownloadResolution
    {
        $uploadDownloadResolution->load([
            'createdBy',
            'activities' => fn($query) => $query->latest()->take(5),
            'activities.causer',
        ]);

        $uploadDownloadResolution->updated_by = $uploadDownloadResolution->updatedBy() ?? null;

        return $uploadDownloadResolution;
    }

    public function search(Request $request): LengthAwarePaginator
    {
        $perPage = 10;

        $query = UploadDownloadResolution::query();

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
                    ->orWhere('brief', 'like', '%' . $search . '%');
            });
        }

        return $query
            ->orderByDesc('id')
            ->paginate($perPage)
            ->appends($request->all());
    }

    public function save(UploadDownloadResolutionRequest $request, UploadDownloadResolution $uploadDownloadResolution): array
    {
        try {
            $isNew = ! isset($uploadDownloadResolution->id);

            DB::transaction(function () use ($request, $uploadDownloadResolution, $isNew) {
                LogBatch::startBatch();

                $uploadDownloadResolution->name  = $request->input('name');
                $uploadDownloadResolution->brief = $request->input('brief');
                if ($isNew) {
                    $uploadDownloadResolution->created_by_id = $uploadDownloadResolution->created_by_id ?? Auth::id();
                }

                $uploadDownloadResolution->save();

                LogBatch::endBatch();
            });

            return [
                'status'  => 'success',
                'message' => __('status-messages.upload_download_resolution.save.success'),
            ];
        } catch (Exception $exception) {

            Log::error('Upload tag save failed.', [
                'exception'    => $exception,
                'request_data' => $request->input(),
            ]);

            return [
                'status'  => 'error',
                'message' => __('status-messages.upload_download_resolution.save.failed'),
            ];
        }
    }

    public function delete(UploadDownloadResolution $uploadDownloadResolution): array
    {
        try {

            DB::transaction(function () use ($uploadDownloadResolution) {
                LogBatch::startBatch();

                $uploadDownloadResolution->delete();

                LogBatch::endBatch();
            });

            return [
                'status'  => 'success',
                'message' => __('status-messages.upload_download_resolution.delete.success'),
            ];
        } catch (Exception $exception) {

            Log::error('Upload tag delete failed.', [
                'exception'    => $exception,
                'request_data' => $uploadDownloadResolution,
            ]);

            return [
                'status'  => 'error',
                'message' => __('status-messages.upload_download_resolution.delete.failed'),
            ];
        }
    }
}
