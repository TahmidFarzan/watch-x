<?php

namespace App\Http\Requests;

use App\Models\UploadDownloadResolution;
use Illuminate\Foundation\Http\FormRequest;

class UploadDownloadResolutionRequest extends FormRequest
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
        $uploadDownloadResolution = UploadDownloadResolution::where('slug', $this->route('slug'))->first();

        $validator->after(function ($validator) use ($uploadDownloadResolution) {
            $aVData = $validator->getData();

            if (isset($aVData["name"])) {
                $sameCount = UploadDownloadResolution::where("name", $aVData["name"]);
                if ($uploadDownloadResolution) {
                    $sameCount = $sameCount->where("id", "!=", $uploadDownloadResolution->id);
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
