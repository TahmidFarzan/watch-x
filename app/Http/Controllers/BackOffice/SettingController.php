<?php
namespace App\Http\Controllers\BackOffice;

use App\Http\Controllers\Controller;
use App\Http\Requests\SettingRequest;
use App\Services\BackOffice\SettingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class SettingController extends Controller
{
    protected SettingService $settingService;

    public function __construct(SettingService $settingService)
    {
        $this->settingService = $settingService;
    }

    public function index()
    {
        $themeSetting     = $this->settingService->findTheme();
        $googleAdsSetting = $this->settingService->findGoogleAds();

        return Inertia::render('back-office/settings/Index', [
            'themeSetting'     => $themeSetting,
            'googleAdsSetting' => $googleAdsSetting,
        ]);
    }

    public function themeSettingEdit()
    {
        $setting = $this->settingService->findTheme();

        Gate::authorize('update', $setting);

        return Inertia::render('back-office/settings/ThemeEdit', [
            'setting' => $setting,
        ]);
    }

    public function googleAdsEdit()
    {
        $setting = $this->settingService->findGoogleAds();

        Gate::authorize('update', $setting);

        return Inertia::render('back-office/settings/GoogleAdsEdit', [
            'setting' => $setting,
        ]);
    }

    public function themeSettingSave(SettingRequest $request)
    {
        $setting = $this->settingService->findTheme();

        Gate::authorize('update', $setting);

        $result = $this->settingService->saveThemeSetting($request, $setting);

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }

    public function googleAdsSave(SettingRequest $request)
    {
        $setting = $this->settingService->findGoogleAds();

        Gate::authorize('update', $setting);

        $result = $this->settingService->saveGoogleAdsSetting($request, $setting);

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }

    public function robotsTxtEdit()
    {
        $robotsTxt = $this->settingService->getRobotsTxt();

        return Inertia::render('back-office/settings/RobotsTxtEdit', [
            'robotsTxt' => $robotsTxt,
        ]);
    }

    public function adsTxtEdit()
    {
        $adsTxt = $this->settingService->getAdsTxt();

        return Inertia::render('back-office/settings/AdsTxtEdit', [
            'adsTxt' => $adsTxt,
        ]);
    }

    public function queueStart()
    {
        if (app()->environment('testing')) {
            return redirect()->route('back-office.settings.index');
        }

        $result = $this->settingService->queueStart();

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }

    public function queueRestart()
    {
        if (app()->environment('testing')) {
            return redirect()->route('back-office.settings.index');
        }

        $result = $this->settingService->queueRestart();

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }

    public function queueClear()
    {
        if (app()->environment('testing')) {
            return redirect()->route('back-office.settings.index');
        }

        $result = $this->settingService->queueClear();

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }

    public function queueFlush()
    {
        if (app()->environment('testing')) {
            return redirect()->route('back-office.settings.index');
        }

        $result = $this->settingService->queueFlush();

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }

    public function queueMonitorStale()
    {
        if (app()->environment('testing')) {
            return redirect()->route('back-office.settings.index');
        }

        $result = $this->settingService->queueMonitorStale();

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }

    public function queueMonitorPurge()
    {
        if (app()->environment('testing')) {
            return redirect()->route('back-office.settings.index');
        }

        $result = $this->settingService->queueMonitorPurge();

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }

    public function scheduleStart()
    {
        if (app()->environment('testing')) {
            return redirect()->route('back-office.settings.index');
        }

        $result = $this->settingService->scheduleStart();

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }

    public function scheduleStop()
    {
        if (app()->environment('testing')) {
            return redirect()->route('back-office.settings.index');
        }

        $result = $this->settingService->scheduleStop();

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }

    public function robotsTxtSave(Request $request)
    {
        $result = $this->settingService->saveRobotsTxt($request);

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }

    public function adsTxtSave(Request $request)
    {
        $result = $this->settingService->saveAdsTxt($request);

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }
}
