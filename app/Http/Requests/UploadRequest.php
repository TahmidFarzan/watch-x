<?php
namespace App\Http\Requests;

use App\Models\UploadTag;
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
            "name"                 => ["required", "string", "max:200"],

            "brief"                => ["nullable"],
            "description"          => ["nullable"],

            "upload_type_id"          => ["required", "exists:upload_types,id"],
            "upload_category_id"   => ["required", "exists:upload_categories,id"],

            "feature_image_url"    => ["nullable", "url"],
            "feature_video_url"    => ["nullable", "url"],
            "social_thumbnail_url" => ["nullable", "url"],

            "seo_title"            => ["nullable"],
            "seo_brief"            => ["nullable"],
            "seo_keywords"         => ["nullable"],
        ];
    }

    public function messages()
    {
        return [
            "name.required"               => __("form-requests.upload_category.name.required"),
            "name.string"                 => __("form-requests.upload_category.name.string"),
            "name.max"                    => __("form-requests.upload_category.name.max"),

            "upload_category_id.required" => __("form-requests.upload_category.upload_category_id.required"),
            "upload_category_id.exists"   => __("form-requests.upload_category.upload_category_id.exists"),

            "upload_type_id.required"        => __("form-requests.upload_category.upload_type.required"),
            "upload_type_id.exists"              => __("form-requests.upload_category.upload_type.exists"),

            "feature_image_url.url"       => __("form-requests.upload_category.feature_image_url.url"),
            "feature_video_url.url"       => __("form-requests.upload_category.feature_video_url.url"),
            "social_thumbnail_url.url"    => __("form-requests.upload_category.social_thumbnail_url.url"),
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $aVData = $validator->getData();

            if (isset($aVData['upload_tag_ids'])) {
                foreach ($aVData['upload_tag_ids'] as $tagId) {
                    if (! UploadTag::where('id', $tagId)->where("is_active", true)->exists()) {
                        $validator->errors()->add('upload_tags_ids', __("form-requests.upload.upload_brand_ids.unknown"));
                    }
                }
            }
        });
    }

}
