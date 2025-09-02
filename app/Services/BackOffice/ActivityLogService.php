<?php
namespace App\Services\BackOffice;

use App\Contracts\Service\BackOffice\ActivityLogServiceContract;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Spatie\Activitylog\Facades\LogBatch;
use Exception;

class ActivityLogService implements ActivityLogServiceContract
{
    public function new(): ActivityLog
    {
        return new ActivityLog();
    }

    public function record($slug): ActivityLog
    {
        return ActivityLog::where("slug", $slug)->firstOrFail();
    }

    public function lazyLoad(Request $request, ActivityLog $activityLog): ActivityLog
    {
        $activityLog->load(
            [
                'causer',
                'subject'
            ]
        );
        return $activityLog;
    }

    public function search($modelSlug = null, $recordSlug = null, Request $request)
    {
        $perPage = $request->input('per_page', 10) ?? 10;

        $filters = array_filter($request->only([
            'user',
            'subject_type',
            'date',
            'search',
        ]), fn($value) => $value !== null && $value !== '');

        $activityLogs = ActivityLog::query();

        if ( (isset($modelSlug) && isset($recordSlug) ) || $request->filled('subject_type')) {
            $fullModel = 'App\Models\\' . Str::studly($modelSlug);
            $activityLogs->where('subject_type', $fullModel)
                ->whereHas('subject', function ($query) use ($recordSlug) {
                    $query->where('slug', $recordSlug);
                });
        }

        if ($request->filled('causer_id')) {
            $activityLogs->where('causer_id', $request->input('causer_id'));
        }

        if ($request->filled('event')) {
            $activityLogs->where('event', $request->input('event'));
        }

        if ($request->filled('log_name')) {
            $activityLogs->where('log_name', 'like', '%' . $request->input('log_name') . '%');
        }

        if ($request->filled('search')) {
            $activityLogs->where('name', 'like', '%' . $request->input('search') . '%');
        }

        $activityLogs = $activityLogs->orderBy("id", "desc")->orderBy("id", "desc")->paginate($perPage)->appends($request->all());

        return $activityLogs;
    }

    public function delete(ActivityLog $activityLog): array
    {
        DB::beginTransaction();

        try {
            LogBatch::startBatch();

            $activityLog->delete();

            LogBatch::endBatch();
            DB::commit();

            return [
                "status" => "success",
                "message" => __("status-messages.activity_log.delete.success")
            ];
        } catch (Exception $ex) {
            DB::rollBack();

            Log::error("Activity log delete failed.", [
                'exception'    => $ex,
                'request_data' => $activityLog
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.activity_log.delete.failed"),
            ];
        }
    }
}
