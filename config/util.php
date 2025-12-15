<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Upload Settings
    |--------------------------------------------------------------------------
    */
    'upload' => [
        'is_populer' => env('UPLOAD_POPULER_AFTER_HIT_COUNT', 1),

        'show_hit_count_after_reach' => env('UPLOAD_SHOW_HIT_COUNT_AFTER_REACH', 1),
        'show_hit_count' => env('UPLOAD_SHOW_HIT_COUNT', true),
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
