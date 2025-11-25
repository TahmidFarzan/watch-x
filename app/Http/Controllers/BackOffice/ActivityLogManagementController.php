<?php

namespace App\Http\Controllers\BackOffice;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use App\Services\BackOffice\ActivityLogManagementService;

use Inertia\Inertia;

class ActivityLogManagementController extends Controller
{
    protected ActivityLogManagementService $activityLogManagementService;

    public function __construct(ActivityLogManagementService $activityLogManagementService)
    {
        $this->activityLogManagementService = $activityLogManagementService;
        $this->middleware(['auth', 'verified', 'administrator.only']);
    }

    public function index(Request $request)
    {
        $showSubjectType = true;
        $record = $this->activityLogManagementService->new();

        Gate::authorize('viewAny', $record);
        $records = $this->activityLogManagementService->search(null, null ,$request);

        return Inertia::render('back-office/activity-logs/Index', [
            'records' => $records,
            'showSubjectType' => $showSubjectType
        ]);
    }

    public function indexForModel($modelSlug = null, $recordSlug = null, Request $request)
    {
        $showSubjectType = false;
        $record = $this->activityLogManagementService->new();

        Gate::authorize('viewAny', $record);
        $records = $this->activityLogManagementService->search($modelSlug, $recordSlug, $request);

        return Inertia::render('back-office/activity-logs/Index', [
            'records' => $records,
            'showSubjectType' => $showSubjectType
        ]);
    }

    public function details(Request $request, $slug)
    {
        $record = $this->activityLogManagementService->record($slug);
        $record = $this->activityLogManagementService->lazyLoad( $record);
        Gate::authorize('view', $record);

        return Inertia::render('back-office/activity-logs/Details', [
            'record' => $record,
        ]);
    }

    public function delete($slug)
    {
        $record = $this->activityLogManagementService->record($slug);
        Gate::authorize('delete', $record);

        $result = $this->activityLogManagementService->delete($record);

        return to_route('back-office.activity-logs.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }
}
