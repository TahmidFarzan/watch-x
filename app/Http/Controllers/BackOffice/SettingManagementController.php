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
    protected SettingManagementService $service;

    public function __construct(SettingManagementService $service)
    {
        $this->service = $service;
        $this->middleware(['auth', 'verified', 'administrator.only']);
    }

    public function index()
    {
        return Inertia::render('back-office/settings/Index');
    }

    public function editRobotsTxt()
    {
        $robotsTxt = $this->service->getRobotsTxt();

        return Inertia::render('back-office/settings/RobotsTxtEdit', [
            'robotsTxt' => $robotsTxt,
        ]);
    }

    public function editAdsTxt()
    {
        $adsTxt = $this->service->getAdsTxt();

        return Inertia::render('back-office/settings/AdsTxtEdit', [
            'adsTxt' => $adsTxt,
        ]);
    }

    public function queueStart()
    {
        $result = $this->service->queueStart();

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }

    public function queueRestart()
    {
        $result = $this->service->queueRestart();

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }

    public function queueClear()
    {
        $result = $this->service->queueClear();

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }

    public function queueFlush()
    {
        $result = $this->service->queueFlush();

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }

    public function queueMonitorStale()
    {
        $result = $this->service->queueMonitorStale();

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }

    public function queueMonitorPurge()
    {
        $result = $this->service->queueMonitorPurge();

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }

    public function generateStorageLink()
    {
        $result = $this->service->generateStorageLink();

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }

    public function saveRobotsTxt(Request $request)
    {
        $result = $this->service->saveRobotsTxt($request);

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }

    public function saveAdsTxt(Request $request)
    {
        $result = $this->service->saveAdsTxt($request);

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }

    public function updateSetting(string $slug, SettingRequest $request)
    {
        $result = $this->service->updateSetting($slug, $request);

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }
}
