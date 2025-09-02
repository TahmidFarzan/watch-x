<?php

namespace App\Contracts\Service\BackOffice;

use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Fluent;
use App\Http\Requests\SettingRequest;

interface SettingServiceContract
{
    public function settings(): Collection;
    public function setting(string $slug): Fluent;

    public function settingSave(string $settingCategorySlug, SettingRequest $request): array;
    public function robotsTxtSave(Request $request): array;
    public function adsTxtSave(Request $request): array;

    public function queueStart(): array;
    public function queueReStart(): array;
    public function queueClear(): array;
    public function queueFlush(): array;
    public function queueMonitorPurge(): array;
    public function queueMonitorStale(): array;

    public function storageLinkGenerate(): array;

    public function robotsTxtFromRobotsTxtFile(): string;
    public function adsTxtFromAdsTxtFile(): string;
}
