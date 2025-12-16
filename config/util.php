<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Upload Settings
    |--------------------------------------------------------------------------
    */
    'upload' => [
        'show_social_share' => env('UPLOAD_SHOW_SOCIAL_SHARE', false),
        'populer_after_hit_count_threshold' => env('UPLOAD_POPULER_AFTER_HIT_COUNT_THRESHOLD', 1),

        'show_hit_count_after_reach_threshold' => env('UPLOAD_SHOW_HIT_COUNT_AFTER_REACH_THRESHOLD', 1),
        'show_hit_count' => env('UPLOAD_SHOW_HIT_COUNT', true),
        'is_latest_release_month_threshold' => env('UPLOAD_LATEST_RELEASE_MONTH_THRESHOLD', 1),
        'is_latest_added_days_threshold' => env('UPLOAD_NEW_ADDED_DAYS_THRESHOLD', 15),
    ],

    /*
    |--------------------------------------------------------------------------
    | TinyMCE Editor Settings
    |--------------------------------------------------------------------------
    */
    'tinymce' => [
        'license_key' => env('TINY_MCE_TEXT_EDITOR_LICENSE_KEY', 'gpl'),
    ],
];
