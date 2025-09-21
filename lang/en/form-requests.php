<?php

return [
    "api"                       => [
        'timeout' => 'Api responce timeout.',
    ],

    "select_from_media_library" => [
        "url"        => "Selected media must be a valid url",
        'image'      => 'Selected media is not image.',
        'mimes'      => 'Selected media must be one of :allowed.',
        'dimensions' => 'Selected media dimensions must be ratio :ratio and minimum :min_width x :min_height pixels.',
    ],
    'setting'                   => [

        'setting'                                        => [
            'required' => 'Setting is required.',
            'string'   => 'Setting must be a string.',
        ],

        // App
        'app_name'                                       => [
            'required' => 'App Name is required.',
        ],
        'app_env'                                        => [
            'required' => 'Please select the application environment.',
        ],
        'app_url'                                        => [
            'url' => 'The App URL must be a valid URL.',
        ],
        'logo'                                           => [
            'image' => 'Logo must be a valid image.',
            'mimes' => 'Logo must have extension one out of [jpeg,png,jpg,svg,webp].',
        ],

        // Language
        'app_locale'                                     => [
            'required' => 'The application locale is required.',
            'min'      => 'The application locale must be at least 2 characters.',
            'max'      => 'The application locale may not be greater than 10 characters.',
        ],
        'app_content_locale'                             => [
            'required' => 'The application content locale is required.',
            'min'      => 'The application content locale must be at least 2 characters.',
            'max'      => 'The application content locale may not be greater than 10 characters.',
        ],
        'app_fallback_locale'                            => [
            'required' => 'The application fallback locale is required.',
            'min'      => 'The fallback locale must be at least 2 characters.',
            'max'      => 'The fallback locale may not be greater than 10 characters.',
        ],
        'app_faker_locale'                               => [
            'required' => 'The application faker locale is required.',
            'min'      => 'The faker locale must be at least 2 characters.',
            'max'      => 'The faker locale may not be greater than 10 characters.',
        ],

        // Session
        'session_driver'                                 => [
            'required' => 'Please select a session driver.',
            'in'       => 'Invalid session driver selected.',
        ],
        'session_lifetime'                               => [
            'required' => 'Session lifetime is required.',
            'integer'  => 'Session lifetime must be a number.',
            'min'      => 'Session lifetime must be at least 60 minutes.',
        ],
        'session_encrypt'                                => [
            'required' => 'Session encryption status is required.',
            'boolean'  => 'Session encryption must be true or false.',
        ],

        // Mail
        'mail_mailer'                                    => [
            'required' => 'Please select a mailer.',
            'in'       => 'Invalid mailer selected.',
        ],
        'mail_host'                                      => [
            'required' => 'The mail host is required.',
            'max'      => 'The mail host may not exceed 255 characters.',
        ],
        'mail_port'                                      => [
            'required' => 'The mail port is required.',
            'integer'  => 'The mail port must be a valid number.',
        ],
        'mail_username'                                  => [
            'required' => 'The mail username is required.',
        ],
        'mail_password'                                  => [
            'required' => 'The mail password is required.',
        ],
        'mail_encryption'                                => [
            'in' => 'The mail encryption must be tls or ssl.',
        ],
        'mail_form_address'                              => [
            'required' => 'The from address is required.',
            'email'    => 'The from address must be a valid email address.',
        ],

        // Datetime
        'time_zone'                                      => [
            'required' => 'Please select a time zone.',
            'timezone' => 'The selected time zone is invalid.',
        ],
        'date_format'                                    => [
            'required' => 'Please select a date format.',
            'in'       => 'The selected date format is invalid.',
        ],
        'time_format'                                    => [
            'required' => 'Please select a time format.',
            'in'       => 'The selected time format is invalid.',
        ],

        // Activity Log
        'activity_logger_enabled'                        => [
            'required' => 'Please specify if the activity logger is enabled.',
        ],
        'activity_logger_delete_records_older_than_days' => [
            'required' => 'Please provide a number of days.',
            'min'      => 'The number of days must be at least 1.',
        ],

        // Media
        'media_library_media_disk'                       => [
            'required' => 'Please select a media disk.',
            'in'       => 'Invalid media disk selected.',
        ],
        'aws_access_key_id'                              => [
            'string' => 'AWS Access Key ID must be a valid string.',
        ],
        'aws_secret_access_key'                          => [
            'string' => 'AWS Secret Access Key must be a valid string.',
        ],
        'aws_bucket'                                     => [
            'string' => 'AWS Bucket must be a valid string.',
        ],
        'aws_use_path_style_endpoint'                    => [
            'required' => 'Please specify if path style endpoint should be used.',
            'boolean'  => 'Path style endpoint must be true or false.',
        ],

        // Log Viewer
        'log_viewer_enabled'                             => [
            'required' => 'Please specify if Log Viewer is enabled.',
            'boolean'  => 'Log Viewer enabled must be true or false.',
        ],
        'log_viewer_datetime_format'                     => [
            'required' => 'Please select a datetime format.',
            'string'   => 'Invalid datetime format selected.',
        ],

        // Queue
        'queue_fail_limit'                               => [
            'required' => 'Please provide the queue fail limit.',
            'integer'  => 'Queue fail limit must be a number.',
            'min'      => 'Queue fail limit must be 0 or greater.',
        ],
        'queue_connection_monitor'                       => [
            'required' => 'Please specify if queue connection monitor is enabled.',
            'boolean'  => 'Queue connection monitor must be true or false.',
        ],
        'queue_connection_monitor_per_page'              => [
            'required' => 'Please specify items per page.',
            'integer'  => 'Items per page must be a number.',
            'min'      => 'Items per page must be 0 or greater.',
        ],
        'queue_connection_monitor_allow_purge'           => [
            'required' => 'Please specify if purge is allowed.',
            'boolean'  => 'Allow purge must be true or false.',
        ],
        'queue_connection_monitor_refresh_interval'      => [
            'required' => 'Please specify refresh interval.',
            'integer'  => 'Refresh interval must be a number.',
            'min'      => 'Refresh interval must be 0 or greater.',
        ],
        'queue_connection_monitor_metrics_timeframe'     => [
            'required' => 'Please specify metrics timeframe.',
            'integer'  => 'Metrics timeframe must be a number.',
            'min'      => 'Metrics timeframe must be 0 or greater.',
        ],
        'queue_connection_monitor_allow_delete'          => [
            'required' => 'Please specify if delete is allowed.',
            'boolean'  => 'Allow delete must be true or false.',
        ],
        'queue_connection_monitor_allow_retry'           => [
            'required' => 'Please specify if retry is allowed.',
            'boolean'  => 'Allow retry must be true or false.',
        ],
        'queue_connection_monitor_show_custom_data'      => [
            'required' => 'Please specify if custom data should be shown.',
            'boolean'  => 'Show custom data must be true or false.',
        ],

    ],

    'auth'                      => [
        'login'           => [
            'email'    => [
                'required' => 'Please enter your email address.',
                'email'    => 'Enter a valid email format.',
                'exists'   => 'Email does not found.',
            ],
            'password' => [
                'required' => 'Your password is required.',
            ],
        ],

        'register'        => [
            "is_not_allow" => "Registration is not allow",
            'name'         => [
                'required' => 'Please enter your name.',
            ],
            'email'        => [
                'required' => 'Please provide a valid email address.',
                'email'    => 'The email must be a valid email format.',
                'unique'   => 'This email is already registered.',
            ],
            'password'     => [
                'required'  => 'Please choose a password.',
                'min'       => 'Password must be at least 8 characters.',
                'confirmed' => 'Password confirmation does not match.',
            ],
        ],

        'forgot_password' => [
            'email' => [
                'required' => 'Please enter your email address.',
                'email'    => 'Enter a valid email address.',
                'exists'   => 'We can’t find a user with that email address.',
            ],
        ],

        'reset_password'  => [
            'token'    => [
                'required' => 'The reset token is missing or invalid.',
            ],
            'email'    => [
                'required' => 'Please enter your email.',
                'email'    => 'Enter a valid email address.',
                'exists'   => 'No account found with this email.',
            ],
            'password' => [
                'required'  => 'Please enter a new password.',
                'min'       => 'Password must be at least 8 characters.',
                'confirmed' => 'Password confirmation does not match.',
            ],
        ],

        'user_account'    => [
            'name'                  => [
                'required' => 'Name is required.',
                'string'   => 'Name must be string.',
                'max'      => 'Name max chars is 200.',
            ],
            'email'                 => [
                'required' => 'Email is required.',
                'string'   => 'Email must be string.',
                'max'      => 'Email max chars is 200.',
                'unique'   => 'Email must be unique.',
            ],
            'change_password'       => [
                'required' => 'Change password is required.',
            ],
            'password_confirmation' => [
                'required_if' => 'Password confirmation is required.',
            ],

            'password'              => [
                'required'  => 'Please enter a password.',
                'min'       => 'Password must be at least 8 characters.',
                'confirmed' => 'Password confirmation does not match.',
            ],
        ],

        'user_profile'    => [
            'name'           => [
                'required' => 'Name is required.',
                'max'      => 'Name max char is 255.',
            ],
            'birth_date'     => [
                'date' => 'Birth date must be a date.',
            ],
            'gender'         => [
                'required' => 'Gender is required.',
            ],
            'religion'       => [
                'required' => 'Religion is required.',
            ],
            'marital_status' => [
                'required' => 'Marital status is required.',
            ],
            'mobile'         => [
                'max'   => 'Mobile max char is 20.',
                'regex' => 'Mobile must be number.',
            ],
            'profession'     => [
                'required' => 'Profession is required.',
                'string'   => 'Profession must be string.',
                'max'      => 'Profession max chars is 200.',
            ],
            'profile_image'  => [
                'image'      => 'Upload feature image must be image.',
                'mimes'      => 'Upload feature image is mimes must be one out of [jpg,jpeg,png,webp].',
                'dimensions' => 'Upload feature image must be dimensions ratio is 1:1 and  size 512x512px.',
            ],
        ],
    ],

    'media'                     => [
        'name'       => [
            'required' => 'Name is required.',
            'string'   => 'Name must be string.',
            'max'      => 'Name max chars is 200.',
        ],
        'alt'        => [
            'string' => 'Alt must be string.',
        ],
        'caption'    => [
            'string' => 'Caption must be string.',
        ],
        'media_type' => [
            'required' => 'Media_type is required.',
            'in'       => "Media_type must be one out of ['Upload, Url'].",
        ],
        'media'      => [
            'required_if' => 'Media is required.',
        ],
        'media_url'  => [
            'required_if' => 'Media url is required.',
            'url'         => 'Media url must be url.',
        ],
    ],

    'upload_category'           => [
        'name'                               => [
            'required' => 'Name is required.',
            'string'   => 'Name must be string.',
            'max'      => 'Name max chars is 200.',
            'unique'   => 'Name must be unique.',
        ],

        'brief'                              => [
            'required' => 'Brief is required.',
        ],

        'parent_id'                          => [
            'required'  => 'Parent is required.',
            "not_found" => 'Parent is not exit.',
        ],

        'upload_thumbnail_imag'              => [
            'image'      => 'Upload feature image must be image.',
            'mimes'      => 'Upload feature image is mimes must be one out of [jpg,jpeg,png,webp].',
            'dimensions' => 'Upload feature image must be dimensions ratio is 1:1 and min size 512x512px.',
            "select_one" => "Select one out of [Upload or select from media].",
        ],
        "media_selected_thumbnail_image_url" => [
            "url"        => "Selecte feature image must be a valid url",
            "select_one" => "Select one out of [Upload or select from media].",
            'image'      => 'Selecte feature image must be image.',
            'mimes'      => 'Selecte feature image is mimes must be one out of [jpg,jpeg,png,webp].',
            'dimensions' => 'Selected feature image must be dimensions ratio is 1:1 and  min size 512x512px.',
        ],
    ],

    'upload_category'           => [
        'name'                             => [
            'required' => 'Name is required.',
            'string'   => 'Name must be string.',
            'max'      => 'Name max chars is 200.',
            'unique'   => 'Name must be unique.',
        ],

        'upload_category_id'               => [
            'required' => 'Upload category is required.',
            'exists'   => 'Unknown upload category is selected.',
        ],

        'upload_type'                      => [
            'required' => 'Upload type is required.',
            "in"       => 'Upload type must be on out of  [Video,Image,Application,Document]',
        ],

        'upload_feature_image'             => [
            'image'      => 'Upload feature image must be image.',
            'mimes'      => 'Upload feature image is mimes must be one out of [jpg,jpeg,png,webp].',
            'dimensions' => 'Upload feature image must be dimensions ratio is 16:9 and min size 1280x720px.',
            "select_one" => "Select one out of [Upload or select from media].",
        ],

        "media_selected_feature_image_url" => [
            "url"        => "Selecte feature image must be a valid url",
            "select_one" => "Select one out of [Upload or select from media].",
            'image'      => 'Selecte feature image must be image.',
            'mimes'      => 'Selecte feature image is mimes must be one out of [jpg,jpeg,png,webp].',
            'dimensions' => 'Selected feature image must be dimensions ratio is 16:9and min size 1280x720px.',
        ],

        'upload_feature_video'             => [
            'video'      => 'Upload feature video must be video.',
            "mimes" => "Select one out of [mp4,mov,avi,wmv,flv,mkv].",
            "select_one" => "Select one out of [Upload or select from media].",
        ],

        "media_selected_feature_video_url" => [
            "url"        => "Selecte feature video must be a valid url",
            "select_one" => "Select one out of [Upload or select from media].",
        ],

        'upload_main_media'                => [
            'required' => 'Upload main media is required.',
        ],
    ],

    'user'                      => [
        'name'                  => [
            'required' => 'Name is required.',
            'string'   => 'Name must be string.',
            'max'      => 'Name max chars is 200.',
            'unique'   => 'Name must be unique.',
        ],
        'email'                 => [
            'required' => 'Email is required.',
            'string'   => 'Email must be string.',
            'max'      => 'Email max chars is 200.',
            'unique'   => 'Email must be unique.',
        ],
        'birth_date'            => [
            'date' => 'Birth date must be a date.',
        ],
        'gender'                => [
            'required' => 'Gender is required.',
        ],
        'religion'              => [
            'required' => 'Religion is required.',
        ],
        'marital_status'        => [
            'required' => 'Marital status is required.',
        ],
        'mobile'                => [
            'max'   => 'Mobile max char is 20.',
            'regex' => 'Mobile must be number.',
        ],
        'profession'            => [
            'required' => 'Profession is required.',
            'string'   => 'Profession must be string.',
            'max'      => 'Profession max chars is 200.',
        ],
        'profile_image'         => [
            'image'      => 'Upload feature image must be image.',
            'mimes'      => 'Upload feature image is mimes must be one out of [jpg,jpeg,png,webp].',
            'dimensions' => 'Upload feature image must be dimensions ratio is 1:1 and  size 512x512px.',
        ],

        'change_password'       => [
            'required' => 'Change password is required.',
            'boolean'  => 'Change password must be true or false.',
        ],

        'password_confirmation' => [
            'required_if' => 'Password confirmation is required.',
            'boolean'     => 'Password confirmation must be true or false.',
        ],

        'password'              => [
            'required'  => 'Please enter a password.',
            'min'       => 'Password must be at least 8 characters.',
            'confirmed' => 'Password confirmation does not match.',
        ],
    ],

];
