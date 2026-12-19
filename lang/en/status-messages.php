<?php

return [

    'activity_log'               => [
        'delete' => [
            'success' => 'Activity log deleted successfully.',
            'failed'  => 'Failed to delete activity log.',
        ],
    ],

    'upload_category'            => [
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

    'upload_tag'                 => [
        'save'     => [
            'success' => 'Upload tag saved successfully.',
            'failed'  => 'Failed to save upload tag.',
        ],
        'active'   => [
            'success' => 'Upload tag active successfully.',
            'failed'  => 'Failed to active upload tag.',
        ],
        'inactive' => [
            'success' => 'Upload tag inactive successfully.',
            'failed'  => 'Failed to inactive upload tag.',
        ],
        'delete'   => [
            'success' => 'Upload tag deleted successfully.',
            'failed'  => 'Failed to delete upload tag.',
        ],
    ],

    'upload_download_resolution' => [
        'save'     => [
            'success' => 'Upload Download Resolution saved successfully.',
            'failed'  => 'Failed to save upload download resolution.',
        ],
        'active'   => [
            'success' => 'Upload Download Resolution active successfully.',
            'failed'  => 'Failed to active upload download resolution.',
        ],
        'inactive' => [
            'success' => 'Upload Download Resolution inactive successfully.',
            'failed'  => 'Failed to inactive upload download resolution.',
        ],
        'delete'   => [
            'success' => 'Upload Download Resolution deleted successfully.',
            'failed'  => 'Failed to delete upload download resolution.',
        ],
    ],

    'upload'                     => [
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

    'upload_download_link'       => [
        'save'     => [
            'success' => 'Upload Download Link saved successfully.',
            'failed'  => 'Failed to save upload download link.',
        ],
        'active'   => [
            'success' => 'Upload Download Link active successfully.',
            'failed'  => 'Failed to active upload download link.',
        ],
        'inactive' => [
            'success' => 'Upload Download Link inactive successfully.',
            'failed'  => 'Failed to inactive upload download link.',
        ],
        'delete'   => [
            'success' => 'Upload Download Link deleted successfully.',
            'failed'  => 'Failed to delete upload download link.',
        ],
    ],

    'setting'                    => [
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

    'user'                       => [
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

    'menu'                       => [
        'save'     => [
            'success' => 'Menu saved successfully.',
            'failed'  => 'Failed to save menu.',
        ],
        'active'   => [
            'success' => 'Menu active successfully.',
            'failed'  => 'Failed to active menu.',
        ],
        'inactive' => [
            'success' => 'Menu inactive successfully.',
            'failed'  => 'Failed to inactive menu.',
        ],
        'delete'   => [
            'success' => 'Menu deleted successfully.',
            'failed'  => 'Failed to delete menu.',
        ],
    ],

    'menu_item'                  => [
        'save'     => [
            'success' => 'Menu item saved successfully.',
            'failed'  => 'Failed to save menu item.',
        ],
        'active'   => [
            'success' => 'Menu item active successfully.',
            'failed'  => 'Failed to active menu item.',
        ],
        'inactive' => [
            'success' => 'Menu item inactive successfully.',
            'failed'  => 'Failed to inactive menu item.',
        ],
        'delete'   => [
            'success' => 'Menu item deleted successfully.',
            'failed'  => 'Failed to delete menu item.',
        ],
    ],

    'theme'                      => [
        'warning' => [
            "theme_is_active"     => "Theme is active. Active theme can not delete.",
            'at_least_one_active' => 'At leaset one theme need to be active.',
        ],
        'save'    => [
            'success' => 'Theme saved successfully.',
            'failed'  => 'Failed to save theme.',
        ],
        'update'  => [
            'success' => 'Theme update successfully.',
            'failed'  => 'Failed to update theme.',
        ],
    ],
    'google_seo'                 => [
        'update' => [
            'success' => 'Google SEO setting updated successfully.',
            'failed'  => 'Failed to update Google SEO setting.',
        ],
    ],
    'google_ad'                  => [
        'update' => [
            'success' => 'Google Ad setting updated successfully.',
            'failed'  => 'Failed to update Google Ad setting.',
        ],
    ],

    'google-adsence'             => [
        'save'   => [
            'success' => 'Google adsence saved successfully.',
            'failed'  => 'Failed to save google adsence.',
        ],

        'update' => [
            'success' => 'Google adsence update successfully.',
            'failed'  => 'Failed to save update',
        ],

        'delete' => [
            'success' => 'Google adsence deleted successfully.',
            'failed'  => 'Failed to delete google adsence.',
        ],
    ],

    'page'                       => [
        'save'    => [
            'success' => 'Page saved successfully.',
            'failed'  => 'Failed to save page.',
        ],
        'update'  => [
            'success'         => 'Page updated successfully.',
            'failed'          => 'Failed to update page.',
            'default_warning' => 'Default page status can not change.',
        ],
        'delete'  => [
            'success'         => 'Page deleted successfully.',
            'failed'          => 'Failed to delete page.',
            'default_warning' => 'Default page can not deleted.',
        ],

        'trash'   => [
            'success' => 'Page trash successfully.',
            'failed'  => 'Failed to trash page.',
        ],

        'restore' => [
            'success' => 'Page restore successfully.',
            'failed'  => 'Failed to restore page.',
        ],
    ],

    // Auth
    'auth'                       => [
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
