<?php

namespace App\Http\Requests;

use App\Models\UploadServer;
use Illuminate\Foundation\Http\FormRequest;

class UploadServerRequest extends FormRequest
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
            "name.required"  => __("form-requests.upload_server.name.required"),
            "name.string"    => __("form-requests.upload_server.name.string"),
            "name.max"       => __("form-requests.upload_server.name.max"),

            "url.max"       => __("form-requests.upload_server.url.required"),
            "url.max"       => __("form-requests.upload_server.url.string"),
            "url.max"       => __("form-requests.upload_server.url.url"),

            "sort_url.max"       => __("form-requests.upload_server.sort_url.string"),
            "sort_url.max"       => __("form-requests.upload_server.sort_url.url"),
        ];
    }
}
