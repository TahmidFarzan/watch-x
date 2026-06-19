<?php

namespace App\Http\Controllers\BackOffice;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\BackOffice\ActivityLogService;
use Inertia\Inertia;

class ActivityLogController extends Controller
{
    protected ActivityLogService $service;

    public function __construct(ActivityLogService $service)
    {
        $this->service = $service;
        $this->middleware(['auth', 'verified', 'administrator.only']);
    }

    public function index(Request $request)
    {
        $showSubjectType = true;
        $activityLogs = $this->service->search(null, null, $request);

        return Inertia::render('back-office/activity-logs/Index', [
            'activityLogs' => $activityLogs,
            'showSubjectType' => $showSubjectType,
        ]);
    }

    public function indexForModel(?string $modelType = null, ?int $recordId = null, Request $request)
    {
        $showSubjectType = false;
        $activityLogs = $this->service->search($modelType, $recordId, $request);

        return Inertia::render('back-office/activity-logs/Index', [
            'activityLogs' => $activityLogs,
            'showSubjectType' => $showSubjectType,
        ]);
    }

    public function details(int $id)
    {
        $activityLog = $this->service->findById($id);
        $activityLog = $this->service->loadRelations($activityLog);

        return Inertia::render('back-office/activity-logs/Details', [
            'activityLog' => $activityLog,
        ]);
    }

    public function delete(int $id)
    {
        $activityLog = $this->service->findById($id);

        $result = $this->service->delete($activityLog);

        return to_route('back-office.activity-logs.index')->with('flash_message', [
            'message' => $result['message'],
            'status' => $result['status'],
        ]);
    }
}
