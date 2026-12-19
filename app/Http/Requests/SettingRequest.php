<?php
namespace App\Http\Requests;

use App\Helpers\SettingHelper;
use App\Models\Setting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $settingName = $this->resolveSettingName();

        if ($settingName === SettingHelper::NAME_GOOGLE_SEO_SETTING) {
            return [
                SettingHelper::GOOGLE_SEO_OPTION_INPUT_GOOGLE_SEARCH_CONSOLE_HEADER => ['nullable', 'string'],
                SettingHelper::GOOGLE_SEO_OPTION_INPUT_GOOGLE_ANALYTIC_HEADER       => ['nullable', 'string'],
                SettingHelper::GOOGLE_SEO_OPTION_INPUT_GOOGLE_TAG_MANAGER_HEADER    => ['nullable', 'string'],
                SettingHelper::GOOGLE_SEO_OPTION_INPUT_GOOGLE_TAG_MANAGER_BODY      => ['nullable', 'string'],
            ];
        }

        if ($settingName === SettingHelper::NAME_GOOGLE_AD_SETTING) {
            return [
                SettingHelper::GOOGLE_AD_OPTION_INPUT_GOOGLE_AD_ENABLE => ['nullable', Rule::in([true, false, 1, 0, '1', '0'])],
                SettingHelper::GOOGLE_AD_OPTION_INPUT_GOOGLE_ADSENCE_CLIENT_ID => ['nullable', 'string', 'max:255'],
            ];
        }

        return [
            SettingHelper::THEME_OPTION_INPUT_SHOW_TOPBAR_MENU => ['nullable', Rule::in([true, false, 1, 0, '1', '0'])],
            SettingHelper::THEME_OPTION_INPUT_SHOW_FOOTER_MENU => ['nullable', Rule::in([true, false, 1, 0, '1', '0'])],

            SettingHelper::THEME_OPTION_INPUT_FB_SOCIAL_LINK      => ['nullable', 'url', 'max:255'],
            SettingHelper::THEME_OPTION_INPUT_YOUTUBE_SOCIAL_LINK => ['nullable', 'url', 'max:255'],
        ];
    }

    public function messages(): array
    {
        $labels = [
            SettingHelper::THEME_OPTION_INPUT_SHOW_TOPBAR_MENU => 'Show topbar menu',
            SettingHelper::THEME_OPTION_INPUT_SHOW_FOOTER_MENU => 'Show footer menu',

            SettingHelper::THEME_OPTION_INPUT_FB_SOCIAL_LINK      => 'Facebook link',
            SettingHelper::THEME_OPTION_INPUT_YOUTUBE_SOCIAL_LINK => 'YouTube link',

            SettingHelper::GOOGLE_AD_OPTION_INPUT_GOOGLE_AD_ENABLE => 'Google ad enable',
            SettingHelper::GOOGLE_AD_OPTION_INPUT_GOOGLE_ADSENCE_CLIENT_ID => 'Google Adsence client id',

            SettingHelper::GOOGLE_SEO_OPTION_INPUT_GOOGLE_SEARCH_CONSOLE_HEADER => 'Google Search Console header',
            SettingHelper::GOOGLE_SEO_OPTION_INPUT_GOOGLE_ANALYTIC_HEADER       => 'Google Analytics header',
            SettingHelper::GOOGLE_SEO_OPTION_INPUT_GOOGLE_TAG_MANAGER_HEADER    => 'Google Tag Manager header',
            SettingHelper::GOOGLE_SEO_OPTION_INPUT_GOOGLE_TAG_MANAGER_BODY      => 'Google Tag Manager body',
        ];

        $messages = [];

        foreach ($labels as $field => $label) {
            $messages["{$field}.url"] = "{$label} must be a valid URL.";
            $messages["{$field}.max"] = "{$label} may not be greater than 255 characters.";
            $messages["{$field}.in"]  = "{$label} must be either true or false.";
        }

        return $messages;
    }

    private function resolveSettingName(): string
    {
        $routeName = (string) $this->route()?->getName();

        return match (true) {
            str_contains($routeName, 'settings.google-seo.') => SettingHelper::NAME_GOOGLE_SEO_SETTING,
            str_contains($routeName, 'settings.google-ad.') => SettingHelper::NAME_GOOGLE_AD_SETTING,
            str_contains($routeName, 'settings.theme.') => SettingHelper::NAME_THEME_SETTING,
            (bool) $this->route('slug') => Setting::where('slug', $this->route('slug'))->value('name') ?? SettingHelper::NAME_THEME_SETTING,
            default => SettingHelper::NAME_THEME_SETTING,
        };
    }
}