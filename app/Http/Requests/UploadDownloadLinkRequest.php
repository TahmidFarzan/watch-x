<?php
namespace App\Http\Requests;

use App\Models\Upload;
use App\Models\UploadDownloadLink;
use App\Models\UploadResolution;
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
            "upload_resolution_id" => ["required"],
        ];
    }

    public function messages()
    {
        return [
            "url.required"        => __("form-requests.upload_download_link.url.required"),
            "url.string"          => __("form-requests.upload_download_link.url.string"),

            "upload_resolution_id.required" => __("form-requests.upload_download_link.upload_resolution_id.required"),
        ];
    }

    public function withValidator($validator)
    {
        $upload = Upload::where('slug', $this->route('slug'))->first();
        $uploadDownloadLink = UploadDownloadLink::where('slug', $this->route('uploadSlug'))->first();

        $validator->after(function ($validator) use ($upload, $uploadDownloadLink) {
            $aVData = $validator->getData();

            if (isset($aVData["upload_resolution_id"])) {
                $uploadResolutionCount = UploadResolution::where("id", $aVData["upload_resolution_id"])->count();
                if($uploadResolutionCount == 0){
                    $validator->errors()->add(
                        'upload_resolution_id', __("form-requests.upload_resolution.upload_resolution_id.not_found"),
                    );
                }
                
                $sameDownloadLinkCount = UploadDownloadLink::where("upload_resolution_id", $aVData["upload_resolution_id"]);
                if($upload){
                    $sameDownloadLinkCount = $sameDownloadLinkCount->where("upload_id", $upload->id);
                }
                if ($uploadDownloadLink) {
                    $sameDownloadLinkCount = $sameDownloadLinkCount->where("id", "!=", $uploadDownloadLink->id);
                }

                $sameDownloadLinkCount = $sameDownloadLinkCount->count();
                if ($sameDownloadLinkCount > 0) {
                    $validator->errors()->add(
                        'upload_resolution_id', __("form-requests.upload_resolution.upload_resolution_id.unique"),
                    );
                }
            }
        });
    }
}
