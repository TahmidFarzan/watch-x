<?php

return [
    "api"                        => [
        'timeout' => 'Api responce timeout.',
    ],

    'auth'                       => [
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
                'required' => 'Password confirmation is required.',
            ],

            'current_password'      => [
                'required' => 'Please enter a current password.',
            ],

            'password'              => [
                'required'  => 'Please enter a password.',
                'min'       => 'Password must be at least 8 characters.',
                'confirmed' => 'Password confirmation does not match.',
            ],
        ],

        'user_profile'    => [
            'name'              => [
                'required' => 'Name is required.',
                'max'      => 'Name max char is 255.',
            ],
            'birth_date'        => [
                'date' => 'Birth date must be a date.',
            ],
            'gender'            => [
                'required' => 'Gender is required.',
            ],
            'religion'          => [
                'required' => 'Religion is required.',
            ],
            'marital_status'    => [
                'required' => 'Marital status is required.',
            ],
            'mobile'            => [
                'max'   => 'Mobile max char is 20.',
                'regex' => 'Mobile must be number.',
            ],
            'profession'        => [
                'required' => 'Profession is required.',
                'string'   => 'Profession must be string.',
                'max'      => 'Profession max chars is 200.',
            ],
            'profile_image_url' => [
                'url' => 'Upload feature image must be url.',
            ],
        ],
    ],

    'upload_category'            => [
        'name'          => [
            'required' => 'Name is required.',
            'string'   => 'Name must be string.',
            'max'      => 'Name max chars is 200.',
            'unique'   => 'Name must be unique.',
        ],

        'brief'         => [
            'required' => 'Brief is required.',
        ],

        'parent_id'     => [
            'required'  => 'Parent is required.',
            "not_found" => 'Parent is not exit.',
        ],

        "thumbnail_url" => [
            "url" => "Thumbnail url must be a valid url",
        ],
    ],

    'upload_tag'                 => [
        'name'  => [
            'required' => 'Name is required.',
            'string'   => 'Name must be string.',
            'max'      => 'Name max chars is 200.',
            'unique'   => 'Name must be unique.',
        ],

        'brief' => [
            'required' => 'Brief is required.',
        ],
    ],

    'upload_download_resolution' => [
        'name'  => [
            'required' => 'Name is required.',
            'string'   => 'Name must be string.',
            'max'      => 'Name max chars is 200.',
            'unique'   => 'Name must be unique.',
        ],

        'brief' => [
            'required' => 'Brief is required.',
        ],
    ],

    'upload'                     => [
        'name'                 => [
            'required' => 'Name is required.',
            'string'   => 'Name must be string.',
            'max'      => 'Name max chars is 200.',
            'unique'   => 'Name must be unique.',
        ],

        'upload_category_id'   => [
            'required' => 'Upload category is required.',
            'exists'   => 'Unknown upload category is selected.',
        ],

        'upload_tag_ids'       => [
            'unknown' => 'Unknown upload tag is selected.',
        ],

        'released_date'        => [
            'date' => 'Released datetime must be a valid date.',
        ],

        'feature_image_url'    => [
            "url" => "Feature image must be a valid url",
        ],

        'social_thumbnail_url' => [
            "url" => "Social thumbnail must be a valid url",
        ],
    ],

    'upload_download_link'       => [
        'url'                           => [
            'required' => 'Url is required.',
            'string'   => 'Url must be string.',
            'url'      => 'Url must be url.',
        ],

        'upload_download_resolution_id' => [
            'required'  => 'Upload Download Resolution is required.',
            'unique'    => 'Upload Download Resolution must be unique.',
            "not_found" => 'Upload Download Resolution is not exit.',
        ],
    ],

    'user'                       => [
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
        'profile_image_url'     => [
            'url' => 'Upload feature image must be url.',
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
        'user_permission_ids'   => [
            'required'               => 'Please select user permission.',
            "not_found"              => 'Selected user permission does not exit.',
            "do_not_have_permission" => 'Please select another user permission. You can not create user using this user permission.',
        ],
    ],

    'menu'                       => [
        'name' => [
            'required' => 'Name is required.',
            'string'   => 'Name must be string.',
            'max'      => 'Name max chars is 200.',
            'unique'   => 'Name must be unique.',
        ],
        'menu_type_id' => [
            'required'  => 'News type is required.',
            "not_found" => 'News type is not exit.',
        ],
    ],

    'menu_item'                  => [
        'name'               => [
            'required' => 'Name is required.',
            'string'   => 'Name must be string.',
            'max'      => 'Name max chars is 200.',
            'unique'   => 'Name must be unique.',
        ],

        'url'                => [
            'required_if_accepted' => 'Url is required.',
            'string'               => 'Url must be string.',
        ],

        'parent_id'          => [
            'required_if_accepted' => 'Parent is required.',
            "not_found"            => 'Parent is not exit.',
        ],

        'model'         => [
            'required_without' => 'Model is required.',
            "not_found"        => 'Model is not exit.',
            'in'               => 'Model must be one out of two [ProuctCategory, ProuctTag,ProuctBrand]',
        ],

        'upload_category_id' => [
            'required_if'        => 'Upload category is required.',
            "upload_category_id" => 'Upload category is not exit.',
        ],

        'upload_brand_id'    => [
            'required_if'     => 'Upload brand is required.',
            "upload_brand_id" => 'Upload brand is not exit.',
        ],

        'upload_tag_id'      => [
            'required_if'   => 'Upload tag is required.',
            "upload_tag_id" => 'Upload tag is not exit.',
        ],

        'position'           => [
            'numeric' => 'Position must be numeric.',
            'unique'  => 'Position must be unique.',
        ],
    ],

    'theme'                      => [
        'group' => [
            'required' => 'Group is required.',
            'string'   => 'Group must be a string.',
            'max'      => 'Group may not be greater than :max characters.',
            'not_exit' => 'Selected group does not exist.',
            'unique'   => 'A setting with this group and key already exists.',
        ],

        'label' => [
            'required' => 'Label is required.',
            'string'   => 'Label must be a string.',
            'max'      => 'Label may not be greater than :max characters.',
            'unique'   => 'A setting with this group and label already exists.',
        ],

        'type'  => [
            'required' => 'Type is required.',
            'string'   => 'Type must be a string.',
            'max'      => 'Type may not be greater than :max characters.',
            'not_exit' => 'Selected type does not exist.',
        ],

        'value' => [
            'required'     => 'Value is required.',
            'string'       => 'Value must be a string.',
            'max'          => 'Value may not be greater than :max characters.',
            'invalid_type' => 'Value does not match the selected setting type.',
        ],
    ],

    'google-adsence'             => [
        'name'     => [
            'required' => 'Name is required.',
            'string'   => 'Name must be a string.',
            'max'      => 'Name may not be greater than :max characters.',
        ],

        'slot_id'  => [
            'required' => 'Slot id is required.',
            'string'   => 'Slot id must be a string.',
            'max'      => 'Slot id may not be greater than :max characters.',
        ],

        'type'     => [
            'required' => 'Type is required.',
            'string'   => 'Type must be a string.',
            'max'      => 'Type may not be greater than :max characters.',
            'not_exit' => 'Selected type does not exist.',
        ],

        'position' => [
            'required' => 'Position is required.',
            'string'   => 'Position must be a string.',
            'max'      => 'Position may not be greater than :max characters.',
            'not_exit' => 'Selected position does not exist.',
        ],
    ],

    'page'                       => [
        'title'          => [
            'required' => 'Title is required.',
            'string'   => 'Title must be string.',
            'max'      => 'Title max chars is 200.',
            'unique'   => 'Title must be unique.',
        ],

        'body'           => [
            'required' => 'Body is required.',
        ],

        'parent_id'      => [
            'required'  => 'Parent is required.',
            "not_found" => 'Parent is not exit.',
        ],

        'default_use_as' => [
            'in' => 'Must be one out of [:values].',
        ],

    ],

];
