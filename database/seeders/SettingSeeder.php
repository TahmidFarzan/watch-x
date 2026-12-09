<?php
namespace Database\Seeders;

use App\Helpers\SettingHelper;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        Setting::firstOrCreate(
            ['name' => SettingHelper::NAME_THEME_SETTING],
            ['options' => SettingHelper::wrappedThemeOptions()]
        );

        Setting::firstOrCreate(
            ['name' => SettingHelper::NAME_GOOGLE_ADS_SETTING],
            ['options' => SettingHelper::wrappedGoogleAdsOptions()]
        );
    }
}
