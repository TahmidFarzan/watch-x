<?php
namespace App\Http\Controllers\BackOffice;

use App\Contracts\Service\BackOffice\SettingServiceContract;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\SettingRequest;
use Inertia\Inertia;
use Illuminate\Support\Str;

class SettingController extends Controller
{
    protected $settingService;

    public function __construct(SettingServiceContract $settingService)
    {
        $this->settingService = $settingService;
        $this->middleware(['auth', 'verified', 'administrator.only']);
    }

    public function index()
    {
        $records  = $this->settingService->settings();
        $robotsTxt = $this->settingService->robotsTxtFromRobotsTxtFile();
        $adsTxt    = $this->settingService->adsTxtFromAdsTxtFile();

        return Inertia::render('back-office/settings/Index', [
            'robotsTxt' => $robotsTxt,
            'adsTxt'    => $adsTxt,
            'records'  => $records,

        ]);
    }

    public function settingEdit($slug)
    {
        $record = $this->settingService->setting($slug);

        $viewName = Str::studly($record->name);
        return Inertia::render("back-office/settings/{$viewName}Edit", [
            'record' => $record,
        ]);
    }

    public function robotsTxtEdit()
    {
        $robotsTxt = $this->settingService->robotsTxtFromRobotsTxtFile();
        return Inertia::render('back-office/settings/RobotsTxtEdit', [
            'robotsTxt' => $robotsTxt,
        ]);
    }

    public function adsTxtEdit()
    {
        $adsTxt = $this->settingService->adsTxtFromAdsTxtFile();
        return Inertia::render('back-office/settings/AdsTxtEdit', [
            'adsTxt' => $adsTxt,
        ]);
    }

    public function queueStart()
    {
        $result = $this->settingService->queueStart();
        return to_route('back-office.settings.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function queueReStart()
    {
        $result = $this->settingService->queueReStart();
        return to_route('back-office.settings.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function queueClear()
    {
        $result = $this->settingService->queueClear();
        return to_route('back-office.settings.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function queueFlush()
    {
        $result = $this->settingService->queueFlush();
        return to_route('back-office.settings.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function queueMonitorStale()
    {
        $result = $this->settingService->queueMonitorStale();

        return to_route('back-office.settings.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function queueMonitorPurge()
    {
        $result = $this->settingService->queueMonitorPurge();
        return to_route('back-office.settings.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function storageLinkGenerate()
    {
        $result = $this->settingService->storageLinkGenerate();
        return to_route('back-office.settings.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function robotsTxtSave(Request $request)
    {
        $result = $this->settingService->robotsTxtSave($request);
        return to_route('back-office.settings.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function adsTxtSave(Request $request)
    {
        $result = $this->settingService->adsTxtSave($request);
        return to_route('back-office.settings.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function settingSave(string $slug, SettingRequest $request)
    {
        $result = $this->settingService->settingSave($slug, $request);
        return to_route('back-office.settings.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }
}
