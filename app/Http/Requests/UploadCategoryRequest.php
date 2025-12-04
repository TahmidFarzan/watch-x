<?php
namespace App\Http\Requests;

use App\Models\UploadCategory;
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
            "name"          => ["required", "string", "max:200"],
            "brief"         => ["nullable"],
            "description"   => ["nullable"],
            "parent_id"     => ["nullable", "required_if_accepted:has_parent", "integer"],
            "thumbnail_url" => ["nullable", "url"],

            "seo_title"     => ["nullable"],
            "seo_brief"     => ["nullable"],
            "seo_keywords"  => ["nullable"],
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

            "thumbnail_url.url"                             => __("form-requests.upload_category.thumbnail_url.url"),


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

        });
    }
}
