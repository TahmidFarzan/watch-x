<?php

return [
    // Set the table to be used for monitoring data.
    'table' => 'queue_monitor',
    'connection' => null,

    /*
     * Set the model used for monitoring.
     * If using a custom model, be sure to implement the
     *   romanzipp\QueueMonitor\Models\Contracts\MonitorContract
     * interface or extend the base model.
     */
    'model' => \romanzipp\QueueMonitor\Models\Monitor::class,

    // Determined if the queued jobs should be monitored
    'monitor_queued_jobs' => true,

    // Specify the max character length to use for storing exception backtraces.
    'db_max_length_exception' => 4294967295,
    'db_max_length_exception_message' => 65535,

    // The optional UI settings.
    'ui' => [
        // Enable the UI
        'enabled' => true,

        // Accepts route group configuration
        'route' => [
            'prefix' => 'jobs',
            'middleware' => ['web', 'auth'],
        ],

        // Set the monitored jobs count to be displayed per page.
        'per_page' => env("QUEUE_CONNECTION_MONITOR_PER_PAGE", 25),

        // Show custom data stored on model
        'show_custom_data' => env("QUEUE_CONNECTION_MONITOR_SHOW_CUSTOM_DATA", false),

        // Allow the deletion of single monitor items.
        'allow_deletion' =>  env("QUEUE_CONNECTION_MONITOR_ALLOW_DELETE", true),

        // Allow retry for a single failed monitor item.
        'allow_retry' => env("QUEUE_CONNECTION_MONITOR_ALLOW_RETRY", true),

        // Allow purging all monitor entries.
        'allow_purge' => env("QUEUE_CONNECTION_MONITOR_ALLOW_PURGE", true),

        'show_metrics' => true,

        // Time frame used to calculate metrics values (in days).
        'metrics_time_frame' => env("QUEUE_CONNECTION_MONITOR_METRICS_TIMEFRAME", 14),

        // The interval before refreshing the dashboard (in seconds).
        'refresh_interval' => env("QUEUE_CONNECTION_MONITOR_REFRESH_INTERVAL", null),

        // Order the queued but not started jobs first
        'order_queued_first' => false,
    ],
];
