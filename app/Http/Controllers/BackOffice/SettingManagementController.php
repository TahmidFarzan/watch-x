<?php

namespace App\Http\Controllers\BackOffice;

use App\Services\BackOffice\SettingManagementService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SettingManagementController extends Controller
{
    protected SettingManagementService $settingService;

    public function __construct(SettingManagementService $settingService)
    {
        $this->settingService = $settingService;
        $this->middleware(['auth', 'verified', 'administrator.only']);
    }

    public function index()
    {
        return Inertia::render('back-office/settings/Index');
    }

    public function editRobotsTxt()
    {
        $robotsTxt = $this->settingService->getRobotsTxt();

        return Inertia::render('back-office/settings/RobotsTxtEdit', [
            'robotsTxt' => $robotsTxt,
        ]);
    }

    public function editAdsTxt()
    {
        $adsTxt = $this->settingService->getAdsTxt();

        return Inertia::render('back-office/settings/AdsTxtEdit', [
            'adsTxt' => $adsTxt,
        ]);
    }

    public function queueStart()
    {
        $result = $this->settingService->queueStart();

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }

    public function queueRestart()
    {
        $result = $this->settingService->queueRestart();

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }

    public function queueClear()
    {
        $result = $this->settingService->queueClear();

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }

    public function queueFlush()
    {
        $result = $this->settingService->queueFlush();

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }

    public function queueMonitorStale()
    {
        $result = $this->settingService->queueMonitorStale();

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }

    public function queueMonitorPurge()
    {
        $result = $this->settingService->queueMonitorPurge();

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }

    public function scheduleStart()
    {
        $result = $this->settingService->scheduleStart();

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }

    public function scheduleStop()
    {
        $result = $this->settingService->scheduleStop();

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }

    public function saveRobotsTxt(Request $request)
    {
        $result = $this->settingService->saveRobotsTxt($request);

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }

    public function saveAdsTxt(Request $request)
    {
        $result = $this->settingService->saveAdsTxt($request);

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }
}
