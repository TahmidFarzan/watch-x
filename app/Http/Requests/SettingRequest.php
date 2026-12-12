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
        $settingName = $this->routeIs('back-office.settings.google-seo.save')
            ? SettingHelper::NAME_GOOGLE_SEO_SETTING
            : SettingHelper::NAME_THEME_SETTING;

        if ($this->route('slug')) {
            $setting = Setting::where('slug', $this->route('slug'))->first();

            if ($setting) {
                $settingName = $setting->name;
            }
        }

        if ($settingName === SettingHelper::NAME_GOOGLE_SEO_SETTING) {
            return [
                'google_search_console_header' => ['nullable', 'string'],
                'google_analytic_header'       => ['nullable', 'string'],
                'google_tag_manager_header'    => ['nullable', 'string'],
                'google_tag_manager_body'      => ['nullable', 'string'],
            ];
        }

        return [
            'show_topbar_menu' => ['nullable', Rule::in([true, false, 1, 0, '1', '0'])],
            'show_footer_menu' => ['nullable', Rule::in([true, false, 1, 0, '1', '0'])],

            'fb_social_link'      => ['nullable', 'url', 'max:255'],
            'youtube_social_link' => ['nullable', 'url', 'max:255'],

            'google_ad_enable' => ['nullable', Rule::in([true, false, 1, 0, '1', '0'])],
            'google_adsence_client_id' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        $labels = [
            'show_topbar_menu' => 'Show topbar menu',
            'show_footer_menu' => 'Show footer menu',

            'fb_social_link'      => 'Facebook link',
            'youtube_social_link' => 'YouTube link',

            'google_ad_enable' => 'Google ad enable',
            'google_adsence_client_id' => 'Google Adsence client id',

            'google_search_console_header' => 'Google Search Console header',
            'google_analytic_header'       => 'Google Analytics header',
            'google_tag_manager_header'    => 'Google Tag Manager header',
            'google_tag_manager_body'      => 'Google Tag Manager body',
        ];

        $messages = [];

        foreach ($labels as $field => $label) {
            $messages["{$field}.url"] = "{$label} must be a valid URL.";
            $messages["{$field}.max"] = "{$label} may not be greater than 255 characters.";
            $messages["{$field}.in"]  = "{$label} must be either true or false.";
        }

        return $messages;
    }
}
