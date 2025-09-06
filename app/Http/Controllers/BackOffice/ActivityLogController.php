<?php

namespace App\Http\Controllers\BackOffice;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use App\Contracts\Service\BackOffice\ActivityLogServiceContract;

use Inertia\Inertia;

class ActivityLogController extends Controller
{
    protected $activityLogService;

    public function __construct(ActivityLogServiceContract $activityLogService)
    {
        $this->activityLogService = $activityLogService;
        $this->middleware(['auth', 'verified', 'administrator.only']);
    }

    public function index(Request $request)
    {
        $showSubjectType = true;
        $record = $this->activityLogService->new();

        Gate::authorize('viewAny', $record);
        $records = $this->activityLogService->search(null, null ,$request);

        return Inertia::render('back-office/activity-logs/Index', [
            'records' => $records,
            'showSubjectType' => $showSubjectType
        ]);
    }

    public function indexForModel($modelSlug = null, $recordSlug = null, Request $request)
    {
        $showSubjectType = false;
        $record = $this->activityLogService->new();

        Gate::authorize('viewAny', $record);
        $records = $this->activityLogService->search($modelSlug, $recordSlug, $request);

        return Inertia::render('back-office/activity-logs/Index', [
            'records' => $records,
            'showSubjectType' => $showSubjectType
        ]);
    }

    public function details(Request $request, $slug)
    {
        $record = $this->activityLogService->record($slug);
        $record = $this->activityLogService->lazyLoad($request, $record);
        Gate::authorize('view', $record);

        return Inertia::render('back-office/activity-logs/Details', [
            'record' => $record,
        ]);
    }

    public function delete($slug)
    {
        $record = $this->activityLogService->record($slug);
        Gate::authorize('delete', $record);

        $result = $this->activityLogService->delete($record);

        return to_route('back-office.activity-logs.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }
}
