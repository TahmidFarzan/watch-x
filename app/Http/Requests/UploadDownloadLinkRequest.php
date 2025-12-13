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
            "name"     => ["required", "string", "max:200"],
            "url"      => ["required", "string", "url"],
            "sort_url" => ["nullable", "string", "url"],
        ];
    }

    public function messages()
    {
        return [
            "name.required" => __("form-requests.upload_download_link.name.required"),
            "name.string"   => __("form-requests.upload_download_link.name.string"),
            "name.max"      => __("form-requests.upload_download_link.name.max"),

            "url.max"       => __("form-requests.upload_download_link.url.required"),
            "url.max"       => __("form-requests.upload_download_link.url.string"),
            "url.max"       => __("form-requests.upload_download_link.url.url"),

            "sort_url.max"  => __("form-requests.upload_download_link.sort_url.string"),
            "sort_url.max"  => __("form-requests.upload_download_link.sort_url.url"),
        ];
    }
}
