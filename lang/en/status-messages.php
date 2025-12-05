<?php

return [


    'activity_log'    => [
        'delete' => [
            'success' => 'Activity log deleted successfully.',
            'failed'  => 'Failed to delete activity log.',
        ],
    ],

    'upload_category' => [
        'save'     => [
            'success' => 'Upload Category saved successfully.',
            'failed'  => 'Failed to save upload category.',
        ],
        'active'   => [
            'success' => 'Upload Category active successfully.',
            'failed'  => 'Failed to active upload category.',
        ],
        'inactive' => [
            'success' => 'Upload Category inactive successfully.',
            'failed'  => 'Failed to inactive upload category.',
        ],
        'delete'   => [
            'success' => 'Upload Category deleted successfully.',
            'failed'  => 'Failed to delete upload category.',
        ],
    ],

    'upload'          => [
        'save'     => [
            'success' => 'Upload saved successfully.',
            'failed'  => 'Failed to save upload.',
        ],
        'active'   => [
            'success' => 'Upload active successfully.',
            'failed'  => 'Failed to active upload.',
        ],
        'inactive' => [
            'success' => 'Upload inactive successfully.',
            'failed'  => 'Failed to inactive upload.',
        ],
        'delete'   => [
            'success' => 'Upload deleted successfully.',
            'failed'  => 'Failed to delete upload.',
        ],
    ],

    'upload_server' => [
        'save'     => [
            'success' => 'Upload Server saved successfully.',
            'failed'  => 'Failed to save upload server.',
        ],
        'active'   => [
            'success' => 'Upload Server active successfully.',
            'failed'  => 'Failed to active upload server.',
        ],
        'inactive' => [
            'success' => 'Upload Server inactive successfully.',
            'failed'  => 'Failed to inactive upload server.',
        ],
        'delete'   => [
            'success' => 'Upload Server deleted successfully.',
            'failed'  => 'Failed to delete upload server.',
        ],
    ],

    'setting'         => [
        'robots_txt'    => [
            'success'                       => 'Robots.txt saved successfully.',
            'failed'                        => 'Failed to save robots.txt.',
            'failed_directory'              => 'Failed to create directory for robots.txt.',
            'failed_directory_not_writable' => 'Directory is not writable.',
        ],
        'ads_txt'       => [
            'success'                       => 'Ads.txt saved successfully.',
            'failed'                        => 'Failed to save ads.txt.',
            'failed_directory'              => 'Failed to create directory for ads.txt.',
            'failed_directory_not_writable' => 'Directory is not writable.',
        ],

        'storage_link'  => [
            'success' => 'Storage link successfully generate.',
            'failed'  => 'Failed to generate storage link.',
        ],

        'setting'       => [
            'success' => 'Setting successfully Update',
            'failed'  => 'Failed toupdate setting.',
        ],

        'queue_monitor' => [
            'stale'   => [
                'success' => 'Queue monitor successfully stale.',
                'failed'  => 'Failed to stale queue monitor.',
            ],

            'purge'   => [
                'success' => 'Queue monitor successfully purge.',
                'failed'  => 'Failed to purge queue monitor.',
            ],

            'flush'   => [
                'success' => 'Queue monitor successfully flush.',
                'failed'  => 'Failed to flush queue monitor.',
            ],

            'clear'   => [
                'success' => 'Queue monitor successfully clear.',
                'failed'  => 'Failed to clear queue monitor.',
            ],

            'restart' => [
                'success' => 'Queue monitor successfully restart.',
                'failed'  => 'Failed to restart queue monitor.',
            ],

            'start'   => [
                'success' => 'Queue monitor successfully start.',
                'failed'  => 'Failed to start queue monitor.',
            ],
        ],
    ],

    'user'            => [
        'save'     => [
            'success' => 'User saved successfully.',
            'failed'  => 'Failed to save user.',
        ],
        'active'   => [
            'success' => 'User active successfully.',
            'failed'  => 'Failed to active user.',
        ],
        'inactive' => [
            'success' => 'User inactive successfully.',
            'failed'  => 'Failed to inactive user.',
        ],
        'delete'   => [
            'success' => 'User deleted successfully.',
            'failed'  => 'Failed to delete user.',
        ],
    ],

    // Auth
    'auth'            => [
        'login'              => [
            'success'         => 'Logged in successfully.',
            'fail'            => 'Login failed.',
            'credential_fail' => 'Login failed. Invalid credentials.',
        ],
        'logout'             => [
            'success' => 'Logged out successfully.',
            'fail'    => 'Logout failed.',
        ],
        'register'           => [
            'success' => 'Registered successfully.',
            'fail'    => 'Registration failed.',
        ],
        'reset_password'     => [
            'success' => 'Password reset successfully.',
            'fail'    => 'Password reset failed.',
        ],
        'forget_password'    => [
            'success' => 'Password reset request sent successfully.',
            'fail'    => 'Failed to send password reset request.',
        ],
        'email_verification' => [
            'success'         => 'Email verified successfully.',
            'fail'            => 'Email verification failed.',
            'request_success' => 'Email verification link sent successfully.',
            'request_fail'    => 'Failed to send email verification link.',
            'expired'         => 'Verification link is invalid or expired.',
        ],
        'profile'            => [
            'save' => [
                'success' => 'Auth user profile saved successfully.',
                'failed'  => 'Failed to save auth user profile.',
            ],
        ],
        'account'            => [
            'save' => [
                'success' => 'Auth user account saved successfully.',
                'failed'  => 'Failed to save auth user account.',
            ],
        ],
    ],
];
