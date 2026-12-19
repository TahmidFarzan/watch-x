<?php
namespace Database\Seeders;

use App\Helpers\SettingHelper;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $themeSetting = Setting::query()->firstOrNew(['name' => SettingHelper::NAME_THEME_SETTING]);
        $themeOptions = is_array($themeSetting->options) ? $themeSetting->options : [];
        $googleAdOptions = $themeOptions['google-ad'] ?? null;

        unset($themeOptions['google-ad']);
        $themeSetting->options = array_replace_recursive(SettingHelper::themeOptions(), $themeOptions);
        $themeSetting->save();

        $googleSEOSetting = Setting::query()->firstOrNew(['name' => SettingHelper::NAME_GOOGLE_SEO_SETTING]);
        $googleSEOOptions = is_array($googleSEOSetting->options) ? $googleSEOSetting->options : [];
        $googleSEOSetting->options = array_replace_recursive(SettingHelper::googleSEOOptions(), $googleSEOOptions);
        $googleSEOSetting->save();

        $googleADSetting = Setting::query()->firstOrNew(['name' => SettingHelper::NAME_GOOGLE_AD_SETTING]);
        $existingGoogleADOptions = is_array($googleADSetting->options) ? $googleADSetting->options : [];

        if (empty($existingGoogleADOptions) && is_array($googleAdOptions)) {
            $existingGoogleADOptions = [
                SettingHelper::GOOGLE_AD_OPTION_INPUT_GOOGLE_AD_ENABLE => data_get($googleAdOptions, SettingHelper::GOOGLE_AD_OPTION_INPUT_GOOGLE_AD_ENABLE, data_get($googleAdOptions, 'google_ad_enable', false)),
                SettingHelper::GOOGLE_AD_OPTION_INPUT_GOOGLE_ADSENCE_CLIENT_ID => data_get($googleAdOptions, SettingHelper::GOOGLE_AD_OPTION_INPUT_GOOGLE_ADSENCE_CLIENT_ID, data_get($googleAdOptions, 'google_adsence_client_id', config('util.google-ad.test_client_id'))),
            ];
        }

        $legacy = Setting::query()->where('name', 'Google Ads Setting')->first();
        if (empty($existingGoogleADOptions) && $legacy && is_array($legacy->options)) {
            $legacyOptions = $legacy->options;
            $existingGoogleADOptions = [
                SettingHelper::GOOGLE_AD_OPTION_INPUT_GOOGLE_AD_ENABLE => data_get($legacyOptions, 'show_google_ad.value', data_get($legacyOptions, 'show_google_ad', data_get($legacyOptions, 'show-google-ad.value', data_get($legacyOptions, 'show-google-ad', false)))),
                SettingHelper::GOOGLE_AD_OPTION_INPUT_GOOGLE_ADSENCE_CLIENT_ID => data_get($legacyOptions, 'google_adsence_client_id.value', data_get($legacyOptions, 'google_adsence_client_id', data_get($legacyOptions, 'google-adsence-client-id.value', data_get($legacyOptions, 'google-adsence-client-id', config('util.google-ad.test_client_id'))))),
            ];
        }

        $googleADSetting->options = array_replace_recursive(SettingHelper::googleADOptions(), $existingGoogleADOptions);
        $googleADSetting->save();
    }
}