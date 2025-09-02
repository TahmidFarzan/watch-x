<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MediaRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            "name"       => ["required", "string", "max:200"],
            "alt"        => ["nullable", "string"],
            "caption"    => ["nullable", "string"],
            "media_type" => ["required", "in:Upload,Url"],
            "media"      => ["nullable", "required_if:media_type,Upload", "mimetypes:*"],
            "media_url"  => ["nullable", "required_if:media_type,Url", "url"],
        ];
    }

    public function messages()
    {
        return [
            'name.required'         => __('form-requests.media.name.required'),
            'name.string'           => __('form-requests.media.name.string'),
            'name.max'              => __('form-requests.media.name.max'),

            'alt.string'            => __('form-requests.media.alt.string'),
            'caption.string'        => __('form-requests.media.caption.string'),

            'media_type.required'   => __('form-requests.media.media_type.required'),
            'media_type.in'         => __('form-requests.media.media_type.in'),

            'media.required_if'     => __('form-requests.media.media.required_if'),

            'media_url.required_if' => __('form-requests.media.media_url.required_if'),
            'media_url.url'         => __('form-requests.media.media_url.url'),
        ];
    }
}
