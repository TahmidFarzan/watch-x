<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $setting = Str::studly($this->route('slug'));

        switch ($setting) {
            case 'App':
                return [
                    'app_name'            => ['required', 'string', 'max:255'],
                    'app_env'             => ['required', Rule::in(['local', 'production', 'staging', 'testing'])],
                    'app_url'             => ['required', 'url'],
                    'logo'                => ['nullable', 'image', 'mimes:jpeg,png,jpg,svg,webp'],
                    'favicon'             => ['nullable', 'image', 'mimes:jpeg,png,ico,svg'],
                    'app_locale'          => ['required', 'string', 'min:2', 'max:10'],
                    'app_content_locale'  => ['required', 'string', 'min:2', 'max:10'],
                    'app_fallback_locale' => ['required', 'string', 'min:2', 'max:10'],
                    'app_faker_locale'    => ['required', 'string', 'min:2', 'max:10'],
                ];

            case 'Session':
                return [
                    'session_driver'   => ['required', 'string', Rule::in(['file', 'cookie', 'database', 'redis', 'array'])],
                    'session_lifetime' => ['required', 'integer', 'min:60'],
                    'session_encrypt'  => ['required', 'boolean'],
                ];

            case 'Mail':
                return [
                    'mail_mailer'       => ['required', 'string', Rule::in(['smtp', 'sendmail', 'mailgun', 'postmark', 'ses', 'log', 'array'])],
                    'mail_host'         => ['required', 'string', 'max:255'],
                    'mail_port'         => ['required', 'integer'],
                    'mail_username'     => ['required', 'string'],
                    'mail_password'     => ['required', 'string'],
                    'mail_encryption'   => ['nullable', Rule::in(['tls', 'ssl'])],
                    'mail_from_address' => ['required', 'email'],
                ];

            case 'DateTime':
                return [
                    'time_zone'   => ['required', 'string', 'timezone'],
                    'date_format' => ['required', 'string', Rule::in(['Y-m-d', 'd-m-Y', 'm/d/Y'])],
                    'time_format' => ['required', 'string', Rule::in(['H:i', 'h:i A'])],
                ];

            case 'ActivityLogger':
                return [
                    'activity_logger_enabled'                        => ['required', 'boolean'],
                    'activity_logger_delete_records_older_than_days' => ['required', 'integer', 'min:1'],
                ];

            case 'Media':
                return [
                    'media_library_media_disk'    => ['required', 'string', Rule::in(['local', 's3'])],
                    'aws_access_key_id'           => ['nullable', 'string', 'required_if:media_library_media_disk,s3'],
                    'aws_secret_access_key'       => ['nullable', 'string', 'required_if:media_library_media_disk,s3'],
                    'aws_bucket'                  => ['nullable', 'string', 'required_if:media_library_media_disk,s3'],
                    'aws_use_path_style_endpoint' => ['required', 'boolean'],
                ];

            case 'LogViewer':
                return [
                    'log_viewer_enabled'         => ['required', 'boolean'],
                    'log_viewer_datetime_format' => ['required', 'string'],
                ];

            case 'Queue':
                return [
                    'queue_fail_limit'                           => ['required', 'integer', 'min:0'],
                    'queue_connection_monitor'                   => ['required', 'boolean'],
                    'queue_connection_monitor_per_page'          => ['required', 'integer', 'min:0'],
                    'queue_connection_monitor_allow_purge'       => ['required', 'boolean'],
                    'queue_connection_monitor_refresh_interval'  => ['required', 'integer', 'min:0'],
                    'queue_connection_monitor_metrics_timeframe' => ['required', 'integer', 'min:0'],
                    'queue_connection_monitor_allow_delete'      => ['required', 'boolean'],
                    'queue_connection_monitor_allow_retry'       => ['required', 'boolean'],
                    'queue_connection_monitor_show_custom_data'  => ['required', 'boolean'],
                ];

            default:
                return [];
        }
    }

    public function messages(): array
    {
        return [
            // App
            'app_name.required'                                       => __('form-requests.setting.app_name.required'),
            'app_env.required'                                        => __('form-requests.setting.app_env.required'),
            'app_url.url'                                             => __('form-requests.setting.app_url.url'),
            'logo.image'                                              => __('form-requests.setting.logo.image'),
            'logo.mimes'                                              => __('form-requests.setting.logo.mimes'),

            // Language
            'app_locale.required'                                     => __('form-requests.setting.app_locale.required'),
            'app_locale.min'                                          => __('form-requests.setting.app_locale.min'),
            'app_locale.max'                                          => __('form-requests.setting.app_locale.max'),

            'app_content_locale.required'                             => __('form-requests.setting.app_content_locale.required'),
            'app_content_locale.min'                                  => __('form-requests.setting.app_content_locale.min'),
            'app_content_locale.max'                                  => __('form-requests.setting.app_content_locale.max'),

            'app_fallback_locale.required'                            => __('form-requests.setting.app_fallback_locale.required'),
            'app_fallback_locale.min'                                 => __('form-requests.setting.app_fallback_locale.min'),
            'app_fallback_locale.max'                                 => __('form-requests.setting.app_fallback_locale.max'),

            'app_faker_locale.required'                               => __('form-requests.setting.app_faker_locale.required'),
            'app_faker_locale.min'                                    => __('form-requests.setting.app_faker_locale.min'),
            'app_faker_locale.max'                                    => __('form-requests.setting.app_faker_locale.max'),

            // Session
            'session_driver.required'                                 => __('form-requests.setting.session_driver.required'),
            'session_driver.in'                                       => __('form-requests.setting.session_driver.in'),

            'session_lifetime.required'                               => __('form-requests.setting.session_lifetime.required'),
            'session_lifetime.integer'                                => __('form-requests.setting.session_lifetime.integer'),
            'session_lifetime.min'                                    => __('form-requests.setting.session_lifetime.min'),

            'session_encrypt.required'                                => __('form-requests.setting.session_encrypt.required'),
            'session_encrypt.boolean'                                 => __('form-requests.setting.session_encrypt.boolean'),

            // Mail
            'mail_mailer.required'                                    => __('form-requests.setting.mail_mailer.required'),
            'mail_mailer.in'                                          => __('form-requests.setting.mail_mailer.in'),

            'mail_host.required'                                      => __('form-requests.setting.mail_host.required'),
            'mail_host.max'                                           => __('form-requests.setting.mail_host.max'),

            'mail_port.required'                                      => __('form-requests.setting.mail_port.required'),
            'mail_port.integer'                                       => __('form-requests.setting.mail_port.integer'),

            'mail_username.required'                                  => __('form-requests.setting.mail_username.required'),
            'mail_password.required'                                  => __('form-requests.setting.mail_password.required'),

            'mail_encryption.in'                                      => __('form-requests.setting.mail_encryption.in'),

            'mail_form_address.required'                              => __('form-requests.setting.mail_form_address.required'),
            'mail_form_address.email'                                 => __('form-requests.setting.mail_form_address.email'),

            // Datetime
            'time_zone.required'                                      => __('form-requests.setting.time_zone.required'),
            'time_zone.timezone'                                      => __('form-requests.setting.time_zone.timezone'),

            'date_format.required'                                    => __('form-requests.setting.date_format.required'),
            'date_format.in'                                          => __('form-requests.setting.date_format.in'),

            'time_format.required'                                    => __('form-requests.setting.time_format.required'),
            'time_format.in'                                          => __('form-requests.setting.time_format.in'),

            // Activity Log
            'activity_logger_enabled.required'                        => __('form-requests.setting.activity_logger_enabled.required'),
            'activity_logger_delete_records_older_than_days.required' => __('form-requests.setting.activity_logger_delete_records_older_than_days.required'),
            'activity_logger_delete_records_older_than_days.min'      => __('form-requests.setting.activity_logger_delete_records_older_than_days.min'),

            // Media
            'media_library_media_disk.required'                       => __('form-requests.setting.media_library_media_disk.required'),
            'media_library_media_disk.in'                             => __('form-requests.setting.media_library_media_disk.in'),

            'aws_access_key_id.string'                                => __('form-requests.setting.aws_access_key_id.string'),
            'aws_secret_access_key.string'                            => __('form-requests.setting.aws_secret_access_key.string'),
            'aws_bucket.string'                                       => __('form-requests.setting.aws_bucket.string'),

            'aws_use_path_style_endpoint.required'                    => __('form-requests.setting.aws_use_path_style_endpoint.required'),
            'aws_use_path_style_endpoint.boolean'                     => __('form-requests.setting.aws_use_path_style_endpoint.boolean'),

            // Log Viewer
            'log_viewer_enabled.required'                             => __('form-requests.setting.log_viewer_enabled.required'),
            'log_viewer_enabled.boolean'                              => __('form-requests.setting.log_viewer_enabled.boolean'),

            'log_viewer_datetime_format.required'                     => __('form-requests.setting.log_viewer_datetime_format.required'),
            'log_viewer_datetime_format.string'                       => __('form-requests.setting.log_viewer_datetime_format.string'),

            // Queue
            'queue_fail_limit.required'                               => __('form-requests.setting.queue_fail_limit.required'),
            'queue_fail_limit.integer'                                => __('form-requests.setting.queue_fail_limit.integer'),
            'queue_fail_limit.min'                                    => __('form-requests.setting.queue_fail_limit.min'),

            'queue_connection_monitor.required'                       => __('form-requests.setting.queue_connection_monitor.required'),
            'queue_connection_monitor.boolean'                        => __('form-requests.setting.queue_connection_monitor.boolean'),

            'queue_connection_monitor_per_page.required'              => __('form-requests.setting.queue_connection_monitor_per_page.required'),
            'queue_connection_monitor_per_page.integer'               => __('form-requests.setting.queue_connection_monitor_per_page.integer'),
            'queue_connection_monitor_per_page.min'                   => __('form-requests.setting.queue_connection_monitor_per_page.min'),

            'queue_connection_monitor_allow_purge.required'           => __('form-requests.setting.queue_connection_monitor_allow_purge.required'),
            'queue_connection_monitor_allow_purge.boolean'            => __('form-requests.setting.queue_connection_monitor_allow_purge.boolean'),

            'queue_connection_monitor_refresh_interval.required'      => __('form-requests.setting.queue_connection_monitor_refresh_interval.required'),
            'queue_connection_monitor_refresh_interval.integer'       => __('form-requests.setting.queue_connection_monitor_refresh_interval.integer'),
            'queue_connection_monitor_refresh_interval.min'           => __('form-requests.setting.queue_connection_monitor_refresh_interval.min'),

            'queue_connection_monitor_metrics_timeframe.required'     => __('form-requests.setting.queue_connection_monitor_metrics_timeframe.required'),
            'queue_connection_monitor_metrics_timeframe.integer'      => __('form-requests.setting.queue_connection_monitor_metrics_timeframe.integer'),
            'queue_connection_monitor_metrics_timeframe.min'          => __('form-requests.setting.queue_connection_monitor_metrics_timeframe.min'),

            'queue_connection_monitor_allow_delete.required'          => __('form-requests.setting.queue_connection_monitor_allow_delete.required'),
            'queue_connection_monitor_allow_delete.boolean'           => __('form-requests.setting.queue_connection_monitor_allow_delete.boolean'),

            'queue_connection_monitor_allow_retry.required'           => __('form-requests.setting.queue_connection_monitor_allow_retry.required'),
            'queue_connection_monitor_allow_retry.boolean'            => __('form-requests.setting.queue_connection_monitor_allow_retry.boolean'),

            'queue_connection_monitor_show_custom_data.required'      => __('form-requests.setting.queue_connection_monitor_show_custom_data.required'),
            'queue_connection_monitor_show_custom_data.boolean'       => __('form-requests.setting.queue_connection_monitor_show_custom_data.boolean'),
        ];
    }
}
