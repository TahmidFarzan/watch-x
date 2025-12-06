<?php
namespace App\Http\Requests;

use App\Models\Menu;
use App\Models\Theme;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class ThemeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            "name"           => ["required", "string", "max:200"],
            "topbar_menu_id" => ["required"],
            "header_menu_id" => ["required"],
            "footer_menu_id" => ["required"],
        ];
    }

    public function messages()
    {
        return [
            "name.required"           => __("form-requests.theme.name.required"),
            "name.string"             => __("form-requests.theme.name.string"),
            "name.max"                => __("form-requests.theme.name.max"),

            "topbar_menu_id.required" => __("form-requests.theme.topbar_menu_id.required"),
            "header_menu_id.required" => __("form-requests.theme.header_menu_id.required"),
            "footer_menu_id.required" => __("form-requests.theme.footer_menu_id.required"),
        ];
    }

    public function withValidator($validator)
    {
        $theme = Theme::where('slug', $this->route('slug'))->first();

        $validator->after(function ($validator) use ($theme) {
            $aVData = $validator->getData();

            $menuPreFixs = ["topbar", "header", "footer"];

            foreach ($menuPreFixs as $menuPreFix) {
                $menuInput = "{$menuPreFix}_menu_id";
                if (isset($aVData[$menuInput])) {
                    $menuCount = Menu::where("id", $aVData[$menuInput])->count();
                    if ($menuCount == 0 ) {
                        $validator->errors()->add(
                            $menuInput, __("form-requests.theme.{$menuInput}.not_found"),
                        );
                    }
                }
            }

        });
    }
}
