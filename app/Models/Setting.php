<?php
namespace App\Models;

// Laravel
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Collection;
use Illuminate\Support\Fluent;
use Illuminate\Support\Str;

class Setting
{
    public static function all(): Collection
    {
        return collect(static::data())->map(function ($item) {
            return new Fluent([
                'id'          => $item['id'],
                'name'        => $item['name'],
                'slug'        => $item['slug'],
                'env_options' => new Fluent($item['env_options']),
            ]);
        });
    }

    public static function find(string $id): ?Fluent
    {
        return static::all()->firstWhere('id', $id);
    }

    public static function firstOrFail(string $key, $value): Fluent
    {
        $item = static::all()->firstWhere($key, $value);
        if (! $item) {
            throw (new ModelNotFoundException())->setModel(static::class, [$value]);
        }
        return $item;
    }

    public static function search(string $query): Collection
    {
        return static::all()->filter(function ($item) use ($query) {
            return Str::contains(Str::lower($item->name), Str::lower($query))
            || Str::contains(Str::lower($item->slug), Str::lower($query));
        })->values();
    }

    protected static function data(): array
    {
        return [
            [
                'id'          => 'App',
                'name'        => 'App',
                'slug'        => 'app',
                'env_options' => [
                    'app_name'            => env('APP_NAME'),
                    'app_env'             => env('APP_ENV'),
                    'app_debug'           => env("APP_DEBUG"),
                    'app_url'             => env('APP_URL'),
                    'app_logo'            => env('APP_LOGO'),
                    'app_favicon'         => env('APP_FAVICON'),
                    'app_locale'          => env('APP_LOCALE'),
                    'app_fallback_locale' => env('APP_FALLBACK_LOCALE'),
                    'app_facker_locale'   => env('APP_FAKER_LOCALE'),
                    'app_content_locale'  => env('APP_CONTENT_LOCALE'),
                ],
            ],
            [
                'id'          => 'Session',
                'name'        => 'Session',
                'slug'        => 'session',
                'env_options' => [
                    'session_driver'   => env('SESSION_DRIVER'),
                    'session_lifetime' => env('SESSION_LIFETIME'),
                    'session_encrypt'  => env('SESSION_ENCRYPT'),
                ],
            ],
            [
                'id'          => 'Mail',
                'name'        => 'Mail',
                'slug'        => 'mail',
                'env_options' => [
                    'mail_mailer'       => env('MAIL_MAILER'),
                    'mail_host'         => env('MAIL_HOST'),
                    'mail_port'         => env('MAIL_PORT'),
                    'mail_username'     => env('MAIL_USERNAME'),
                    'mail_password'     => env('MAIL_PASSWORD'),
                    'mail_encryption'   => env('MAIL_ENCRYPTION'),
                    'mail_form_address' => env('MAIL_FROM_ADDRESS'),
                ],
            ],
            [
                'id'          => 'DateTime',
                'name'        => 'Date Time',
                'slug'        => 'date-time',
                'env_options' => [
                    'time_zone'   => env('TIME_ZONE'),
                    'date_format' => env('DATE_FORMAT'),
                    'time_format' => env('TIME_FORMAT'),
                ],
            ],
            [
                'id'          => 'ActivityLogger',
                'name'        => 'Activity Logger',
                'slug'        => 'activity-logger',
                'env_options' => [
                    'activity_logger_enabled'                        => env('ACTIVITY_LOGGER_ENABLED'),
                    'activity_logger_delete_records_older_than_days' => env('ACTIVITY_LOGGER_DELETE_RECORDS_OLDER_THAN_DAYS'),
                ],
            ],
            [
                'id'          => 'Media',
                'name'        => 'Media',
                'slug'        => 'media',
                'env_options' => [
                    'media_library_media_disk'    => env('MEDIA_LIBRARY_MEDIA_DISK'),
                    'aws_access_key_id'           => env('AWS_ACCESS_KEY_ID'),
                    'aws_secret_access_key'       => env('AWS_SECRET_ACCESS_KEY'),
                    'aws_bucket'                  => env('AWS_BUCKET'),
                    'aws_use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT'),
                ],
            ],
            [
                'id'          => 'LogViewer',
                'name'        => 'Log Viewer',
                'slug'        => 'log-viewer',
                'env_options' => [
                    'log_viewer_enabled'         => env('LOG_VIEWER_ENABLED'),
                    'log_viewer_datetime_format' => env('LOG_VIEWER_DATETIME_FORMAT'),
                ],
            ],
            [
                'id'          => 'Queue',
                'name'        => 'Queue',
                'slug'        => 'queue',
                'env_options' => [
                    'queue_fail_limit'                           => env('QUEUE_FAIL_LIMIT'),
                    'queue_connection_monitor'                   => env('QUEUE_CONNECTION_MONITOR'),
                    'queue_connection_monitor_per_page'          => env('QUEUE_CONNECTION_MONITOR_PER_PAGE'),
                    'queue_connection_monitor_allow_purge'       => env('QUEUE_CONNECTION_MONITOR_ALLOW_PURGE'),
                    'queue_connection_monitor_refresh_interval'  => env('QUEUE_CONNECTION_MONITOR_REFRESH_INTERVAL'),
                    'queue_connection_monitor_metrics_timeframe' => env('QUEUE_CONNECTION_MONITOR_METRICS_TIMEFRAME'),
                    'queue_connection_monitor_allow_delete'      => env('QUEUE_CONNECTION_MONITOR_ALLOW_DELETE'),
                    'queue_connection_monitor_allow_retry'       => env('QUEUE_CONNECTION_MONITOR_ALLOW_RETRY'),
                    'queue_connection_monitor_show_custom_data'  => env('QUEUE_CONNECTION_MONITOR_SHOW_CUSTOM_DATA'),
                ],
            ],
        ];
    }
}
