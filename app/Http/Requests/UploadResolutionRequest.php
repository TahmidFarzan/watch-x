<?php

namespace App\Http\Requests;

use App\Models\UploadResolution;
use Illuminate\Foundation\Http\FormRequest;

class UploadResolutionRequest extends FormRequest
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
        ];
    }

    public function messages()
    {
        return [
            "name.required"                     => __("form-requests.upload_tag.name.required"),
            "name.string"                       => __("form-requests.upload_tag.name.string"),
            "name.max"                          => __("form-requests.upload_tag.name.max"),

            'brief.required'                    => __("form-requests.upload_tag.brief.required"),
        ];
    }

    public function withValidator($validator)
    {
        $uploadResolution = UploadResolution::where('slug', $this->route('slug'))->first();

        $validator->after(function ($validator) use ($uploadResolution) {
            $aVData = $validator->getData();

            if (isset($aVData["name"])) {
                $sameCount = UploadResolution::where("name", $aVData["name"]);
                if ($uploadResolution) {
                    $sameCount = $sameCount->where("id", "!=", $uploadResolution->id);
                }

                $sameCount = $sameCount->count();
                if ($sameCount > 0) {
                    $validator->errors()->add(
                        'name',
                        __("form-requests.upload_tag.name.unique"),
                    );
                }
            }
        });
    }
}
