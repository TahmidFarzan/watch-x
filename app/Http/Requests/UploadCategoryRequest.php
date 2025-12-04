<?php
namespace App\Http\Requests;

use App\Models\UploadCategory;
use App\Rules\MediaUrlMediaDimensionsRule;
use App\Rules\MediaUrlMediaIsImageRule;
use App\Rules\MediaUrlMediaMimesRule;
use App\Rules\MediaUrlTimeoutRule;
use Illuminate\Foundation\Http\FormRequest;

class UploadCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules()
    {
        return [
            "name"                               => ["required", "string", "max:200"],
            "brief"                              => ["nullable"],
            "description"                        => ["nullable"],
            "parent_id"                          => ["nullable", "required_if_accepted:has_parent", "integer"],
            "upload_thumbnail_image"             => ["nullable", "image", "mimes:jpg,jpeg,png,webp", "dimensions:min-width=512,min-height=512", "dimensions:ratio=1/1"],
            'media_selected_thumbnail_image_url' => [
                'nullable',
                "url",
                new MediaUrlTimeoutRule(),
                new MediaUrlMediaIsImageRule(),
                new MediaUrlMediaMimesRule(['jpg', 'jpeg', 'png', 'webp']),
                new MediaUrlMediaDimensionsRule(['ratio' => "1:1", 'min_width' => 512, 'min_height' => 512]),
            ],
            "seo_title"                          => ["nullable"],
            "seo_brief"                          => ["nullable"],
            "seo_keywords"                       => ["nullable"],
        ];
    }

    public function messages()
    {
        return [
            "name.required"                                 => __("form-requests.upload_category.name.required"),
            "name.string"                                   => __("form-requests.upload_category.name.string"),
            "name.max"                                      => __("form-requests.upload_category.name.max"),

            'brief.required'                                => __("form-requests.upload_category.brief.required"),

            "parent_id.required_if_accepted"                => __("form-requests.upload_category.parent_id.required"),

            "upload_thumbnail_image.image"                  => __("form-requests.upload_category.upload_thumbnail_image.image"),
            "upload_thumbnail_image.mimes"                  => __("form-requests.upload_category.upload_thumbnail_image.mimes"),
            "upload_thumbnail_image.dimensions"             => __("form-requests.upload_category.upload_thumbnail_image.dimensions"),

            "media_selected_thumbnail_image_url.url"      => __("form-requests.upload_category.media_selected_thumbnail_image_url.url"),
            "media_selected_thumbnail_image_url.image"      => __("form-requests.upload_category.media_selected_thumbnail_image_url.image"),
            "media_selected_thumbnail_image_url.mimes"      => __("form-requests.upload_category.media_selected_thumbnail_image_url.mimes"),
            "media_selected_thumbnail_image_url.dimensions" => __("form-requests.upload_category.media_selected_thumbnail_image_url.dimensions"),
            "media_selected_thumbnail_image_url.timeout"    => __("form-requests.api.timeout"),
        ];
    }

    public function withValidator($validator)
    {

        $uploadCategory = UploadCategory::where('slug', $this->route('slug'))->first();

        $validator->after(function ($validator) use ($uploadCategory) {
            $aVData = $validator->getData();

            if (isset($aVData["has_parent"]) && ($aVData["has_parent"] == 1)) {
                if ($aVData["parent_id"] == null) {
                    $validator->errors()->add(
                        'parent_id', __("form-requests.upload_category.parent_id.required"),
                    );
                } else {
                    $parentCount = UploadCategory::where("id", $aVData["parent_id"]);
                    if ($uploadCategory) {
                        $parentCount = $parentCount->where("id", "!=", $uploadCategory->id);
                    }
                    $parentCount = $parentCount->count();
                    if ($parentCount == 0) {
                        $validator->errors()->add(
                            'parent_id', __("form-requests.upload_category.parent_id.not_found"),
                        );
                    }
                }
            }

            if (isset($aVData["name"])) {
                $sameCount = UploadCategory::where("name", $aVData["name"]);
                if ($uploadCategory) {
                    $sameCount = $sameCount->where("id", "!=", $uploadCategory->id);
                }
                if (isset($aVData["has_parent"])) {
                    $sameCount = $sameCount->where("parent_id", $aVData["parent_id"]);
                }

                $sameCount = $sameCount->count();
                if ($sameCount > 0) {
                    $validator->errors()->add(
                        'name', __("form-requests.upload_category.name.unique"),
                    );
                }
            }

            if (isset($aVData['upload_thumbnail_image']) && isset($aVData['media_selected_thumbnail_image_url'])) {
                $validator->errors()->add(
                    'upload_thumbnail_image', __("form-requests.upload_category.upload_thumbnail_image.select_one")
                );

                $validator->errors()->add(
                    'media_selected_thumbnail_image_url', __("form-requests.upload_category.upload_thumbnail_image.select_one")
                );
            }

        });
    }
}
