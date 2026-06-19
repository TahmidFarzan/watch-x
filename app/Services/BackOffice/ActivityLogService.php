<?php
namespace App\Services\BackOffice;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Spatie\Activitylog\Facades\LogBatch;
use Spatie\Activitylog\Models\Activity;

class ActivityLogService
{
    public function findById(int $id): Activity
    {
        return Activity::query()->findOrFail($id);
    }

    public function loadRelations(Activity $activityLog): Activity
    {
        $activityLog->load([
            'causer',
            'subject',
        ]);

        return $activityLog;
    }

    public function search(?string $modelType, ?int $recordId, Request $request)
    {
        $perPage = (int) $request->input('per_page', 10);

        $query = Activity::query();

        if ($modelType !== null && $recordId !== null) {
            $subjectModel = 'App\\Models\\' . Str::studly($modelType);

            $query->where('subject_type', $subjectModel)
                ->where('subject_id', $recordId);
        }

        if ($request->filled('subject_type')) {
            $query->where('subject_type', $request->input('subject_type'));
        }

        if ($request->filled('causer_id')) {
            $query->where('causer_id', $request->input('causer_id'));
        }

        if ($request->filled('event')) {
            $query->where('event', $request->input('event'));
        }

        if ($request->filled('log_name')) {
            $query->where('log_name', 'like', '%' . $request->input('log_name') . '%');
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->input('search') . '%');
        }

        return $query->orderByDesc('id')
            ->paginate($perPage)
            ->appends($request->all());
    }

    public function delete(Activity $activityLog): array
    {
        try {

            DB::transaction(function () use ($activityLog) {
                LogBatch::startBatch();

                $activityLog->delete();

                LogBatch::endBatch();
            });

            return [
                'status'  => 'success',
                'message' => __('status-messages.activity_log.delete.success'),
            ];
        } catch (Exception $exception) {

            Log::error('Activity log delete failed.', [
                'exception'    => $exception,
                'activity_log' => $activityLog,
            ]);

            return [
                'status'  => 'error',
                'message' => __('status-messages.activity_log.delete.failed'),
            ];
        }
    }
}
