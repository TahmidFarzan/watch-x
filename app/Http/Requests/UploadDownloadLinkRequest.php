<?php
namespace App\Http\Requests;

use App\Models\Upload;
use App\Models\UploadDownloadLink;
use App\Models\UploadDownloadResolution;
use Illuminate\Foundation\Http\FormRequest;

class UploadDownloadLinkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            "name"                          => ["required", "string", "max:255"],
            "url"                           => ["required", "string", "url"],
            "upload_download_resolution_id" => ["required"],
        ];
    }

    public function messages()
    {
        return [
            "name.required"                          => __("form-requests.upload_download_link.name.required"),
            "name.string"                            => __("form-requests.upload_download_link.name.string"),
            "name.max"                               => __("form-requests.upload_download_link.name.max"),

            "url.required"                           => __("form-requests.upload_download_link.url.required"),
            "url.string"                             => __("form-requests.upload_download_link.url.string"),

            "upload_download_resolution_id.required" => __("form-requests.upload_download_link.upload_download_resolution_id.required"),
        ];
    }

    public function withValidator($validator)
    {
        $upload             = Upload::where('slug', $this->route('slug'))->first();
        $uploadDownloadLink = UploadDownloadLink::where('slug', $this->route('uploadSlug'))->first();

        $validator->after(function ($validator) use ($upload, $uploadDownloadLink) {
            $aVData = $validator->getData();

            if (isset($aVData["upload_download_resolution_id"])) {
                $uploadDownloadResolutionCount = UploadDownloadResolution::where("id", $aVData["upload_download_resolution_id"])->count();
                if ($uploadDownloadResolutionCount == 0) {
                    $validator->errors()->add(
                        'upload_download_resolution_id', __("form-requests.upload_download_resolution.upload_download_resolution_id.not_found"),
                    );
                }
            }
        });
    }
}
