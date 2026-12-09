<?php
namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        if ($this->routeIs('back-office.settings.google-ads.save')) {
            return [
                'show_google_ad'               => ['nullable', 'boolean'],
                'google_search_console_header' => ['nullable', 'string'],
                'google_analytic_header'       => ['nullable', 'string'],
                'google_tag_manager_header'    => ['nullable', 'string'],
                'google_tag_manager_body'      => ['nullable', 'string'],
                'google_adsence_client_id'     => ['nullable', 'string', 'max:255'],
            ];
        }

        return [
            'show_topbar_menu' => ['nullable', 'boolean'],
            'show_footer_menu' => ['nullable', 'boolean'],

            'fb_social_link'      => ['nullable', 'url', 'max:255'],
            'youtube_social_link' => ['nullable', 'url', 'max:255'],
        ];
    }

    public function messages(): array
    {
        $labels = [
            'show_topbar_menu' => 'Show topbar menu',
            'show_footer_menu' => 'Show footer menu',
            'show_google_ad'   => 'Show google ad',

            'fb_social_link'      => 'Facebook link',
            'youtube_social_link' => 'YouTube link',

            'google_search_console_header' => 'Google Search Console header',
            'google_analytic_header'       => 'Google Analytics header',
            'google_tag_manager_header'    => 'Google Tag Manager header',
            'google_tag_manager_body'      => 'Google Tag Manager body',
            'google_adsence_client_id'     => 'Google Adsence client id',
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
