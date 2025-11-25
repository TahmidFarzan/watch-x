<?php
namespace App\Http\Controllers\BackOffice;

use App\Services\BackOffice\SettingManagementService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\SettingRequest;
use Inertia\Inertia;
use Illuminate\Support\Str;

class SettingManagementController extends Controller
{
    protected SettingManagementService $settingManagementService;

    public function __construct(SettingManagementService $settingManagementService)
    {
        $this->settingManagementService = $settingManagementService;
        $this->middleware(['auth', 'verified', 'administrator.only']);
    }

    public function index()
    {
        $records  = $this->settingManagementService->settings();
        $robotsTxt = $this->settingManagementService->robotsTxtFromRobotsTxtFile();
        $adsTxt    = $this->settingManagementService->adsTxtFromAdsTxtFile();

        return Inertia::render('back-office/settings/Index', [
            'robotsTxt' => $robotsTxt,
            'adsTxt'    => $adsTxt,
            'records'  => $records,

        ]);
    }

    public function settingEdit($slug)
    {
        $record = $this->settingManagementService->setting($slug);

        $viewName = Str::studly($record->name);
        return Inertia::render("back-office/settings/{$viewName}Edit", [
            'record' => $record,
        ]);
    }

    public function robotsTxtEdit()
    {
        $robotsTxt = $this->settingManagementService->robotsTxtFromRobotsTxtFile();
        return Inertia::render('back-office/settings/RobotsTxtEdit', [
            'robotsTxt' => $robotsTxt,
        ]);
    }

    public function adsTxtEdit()
    {
        $adsTxt = $this->settingManagementService->adsTxtFromAdsTxtFile();
        return Inertia::render('back-office/settings/AdsTxtEdit', [
            'adsTxt' => $adsTxt,
        ]);
    }

    public function queueStart()
    {
        $result = $this->settingManagementService->queueStart();
        return to_route('back-office.settings.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function queueReStart()
    {
        $result = $this->settingManagementService->queueReStart();
        return to_route('back-office.settings.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function queueClear()
    {
        $result = $this->settingManagementService->queueClear();
        return to_route('back-office.settings.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function queueFlush()
    {
        $result = $this->settingManagementService->queueFlush();
        return to_route('back-office.settings.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function queueMonitorStale()
    {
        $result = $this->settingManagementService->queueMonitorStale();

        return to_route('back-office.settings.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function queueMonitorPurge()
    {
        $result = $this->settingManagementService->queueMonitorPurge();
        return to_route('back-office.settings.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function storageLinkGenerate()
    {
        $result = $this->settingManagementService->storageLinkGenerate();
        return to_route('back-office.settings.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function robotsTxtSave(Request $request)
    {
        $result = $this->settingManagementService->robotsTxtSave($request);
        return to_route('back-office.settings.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function adsTxtSave(Request $request)
    {
        $result = $this->settingManagementService->adsTxtSave($request);
        return to_route('back-office.settings.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function settingSave(string $slug, SettingRequest $request)
    {
        $result = $this->settingManagementService->settingSave($slug, $request);
        return to_route('back-office.settings.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }
}
