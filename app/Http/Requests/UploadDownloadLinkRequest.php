<?php
namespace App\Http\Requests;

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
            "url"        => ["required", "string", "url"],
            "resolution" => ["nullable", "string", "url"],
        ];
    }

    public function messages()
    {
        return [
            "url.required"        => __("form-requests.upload_download_link.url.required"),
            "url.string"          => __("form-requests.upload_download_link.url.string"),

            "resolution.required" => __("form-requests.upload_download_link.resolution.required"),
            "resolution.string"   => __("form-requests.upload_download_link.resolution.string"),
        ];
    }
}
