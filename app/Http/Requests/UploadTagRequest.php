<?php
namespace App\Http\Requests;

use App\Models\UploadTag;
use Illuminate\Foundation\Http\FormRequest;

class UploadTagRequest extends FormRequest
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
        $uploadTag = UploadTag::where('slug', $this->route('slug'))->first();

        $validator->after(function ($validator) use ($uploadTag) {
            $aVData = $validator->getData();

            if (isset($aVData["name"])) {
                $sameCount = UploadTag::where("name", $aVData["name"]);
                if ($uploadTag) {
                    $sameCount = $sameCount->where("id", "!=", $uploadTag->id);
                }

                $sameCount = $sameCount->count();
                if ($sameCount > 0) {
                    $validator->errors()->add(
                        'name', __("form-requests.upload_tag.name.unique"),
                    );
                }
            }
        });
    }

}
