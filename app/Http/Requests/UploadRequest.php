<?php
namespace App\Http\Requests;

use App\Rules\MediaUrlMediaDimensionsRule;
use App\Rules\MediaUrlMediaIsImageRule;
use App\Rules\MediaUrlMediaMimesRule;
use App\Rules\MediaUrlTimeoutRule;
use Illuminate\Foundation\Http\FormRequest;

class UploadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            "name"                             => ["required", "string", "max:200"],

            "brief"                            => ["nullable"],
            "description"                      => ["nullable"],

            "upload_type"                      => ["required", "in:Video,Image,Application,Document"],
            "upload_category_id"               => ["required", "exists:upload_categories,id"],

            "upload_feature_image"             => ["nullable", "image", "mimes:jpg,jpeg,png,webp", "dimensions:min-width=1280,min-height=720", "dimensions:ratio=16/9"],
            'media_selected_feature_image_url' => [
                'nullable',
                "url",
                new MediaUrlTimeoutRule(),
                new MediaUrlMediaIsImageRule(),
                new MediaUrlMediaMimesRule(['jpg', 'jpeg', 'png', 'webp']),
                new MediaUrlMediaDimensionsRule(['ratio' => "16:9", 'min_width' => 1280, 'min_height' => 720]),
            ],

            "upload_feature_video"             => ["nullable", 'file','mimes:mp4,mov,avi,wmv,flv,mkv'],
            'media_selected_feature_video_url' => ['nullable', "url"],

            "upload_main_media"                => ["required"],

            "seo_title"                        => ["nullable"],
            "seo_brief"                        => ["nullable"],
            "seo_keywords"                     => ["nullable"],
        ];
    }

    public function messages()
    {
        return [
            "name.required"                               => __("form-requests.upload_category.name.required"),
            "name.string"                                 => __("form-requests.upload_category.name.string"),
            "name.max"                                    => __("form-requests.upload_category.name.max"),

            "upload_category_id.required"                 => __("form-requests.upload_category.upload_category_id.required"),
            "upload_category_id.exists"                   => __("form-requests.upload_category.upload_category_id.exists"),

            "upload_type.required"                        => __("form-requests.upload_category.upload_type.required"),
            "upload_type.in"                              => __("form-requests.upload_category.upload_type.in"),

            "upload_feature_image.image"                  => __("form-requests.upload_category.upload_feature_image.image"),
            "upload_feature_image.mimes"                  => __("form-requests.upload_category.upload_feature_image.mimes"),
            "upload_feature_image.dimensions"             => __("form-requests.upload_category.upload_feature_image.dimensions"),

            "media_selected_feature_image_url.url"        => __("form-requests.upload_category.media_selected_feature_image_url.url"),
            "media_selected_feature_image_url.image"      => __("form-requests.upload_category.media_selected_feature_image_url.image"),
            "media_selected_feature_image_url.mimes"      => __("form-requests.upload_category.media_selected_feature_image_url.mimes"),
            "media_selected_feature_image_url.dimensions" => __("form-requests.upload_category.media_selected_feature_image_url.dimensions"),
            "media_selected_feature_image_url.timeout"    => __("form-requests.api.timeout"),

            "upload_feature_video.file"                  => __("form-requests.upload_category.upload_feature_video.video"),
            "upload_feature_video.mimes"                  => __("form-requests.upload_category.upload_feature_video.mimes"),
            "media_selected_feature_video_url.url"        => __("form-requests.upload_category.media_selected_feature_video_url.url"),

            "upload_main_media.required"                  => __("form-requests.upload_category.upload_main_media.required"),
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $aVData = $validator->getData();

            if (isset($aVData['upload_feature_image']) && isset($aVData['media_selected_feature_image_url'])) {
                $validator->errors()->add(
                    'upload_feature_image', __("form-requests.upload_category.upload_feature_image.select_one")
                );

                $validator->errors()->add(
                    'media_selected_feature_image_url', __("form-requests.upload_category.upload_feature_image.select_one")
                );
            }

            if (isset($aVData['upload_feature_video']) && isset($aVData['media_selected_feature_video_url'])) {
                $validator->errors()->add(
                    'upload_feature_video', __("form-requests.upload_category.upload_feature_video.select_one")
                );

                $validator->errors()->add(
                    'media_selected_feature_video_url', __("form-requests.upload_category.upload_feature_video.select_one")
                );
            }

        });
    }
}
