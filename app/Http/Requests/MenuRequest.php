<?php
namespace App\Http\Requests;

use App\Models\Menu;
use App\Models\MenuType;
use Illuminate\Foundation\Http\FormRequest;

class MenuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules()
    {
        return [
            "name" => ["required", "string", "max:200"],
            "menu_type_id" => ["required", "integer"],
        ];
    }

    public function messages()
    {
        return [
            "name.required" => __("form-requests.menu.name.required"),
            "name.string"   => __("form-requests.menu.name.string"),
            "name.max"      => __("form-requests.menu.name.max"),

            "menu_type_id.required" => __("form-requests.menu.menu_type_id.required"),
        ];
    }

    public function withValidator($validator)
    {
        $menu = Menu::where('slug', $this->route('slug'))->first();

        $validator->after(function ($validator) use ($menu) {
            $aVData = $validator->getData();

            if (isset($aVData["name"])) {
                $sameCount = Menu::where("name", $aVData["name"]);
                if ($menu) {
                    $sameCount = $sameCount->where("id", "!=", $menu->id);
                }

                $sameCount = $sameCount->count();
                if ($sameCount > 0) {
                    $validator->errors()->add(
                        'name', __("form-requests.menu.name.unique"),
                    );
                }
            }

            if (! empty($data["menu_type_id"])) {
                $menuTypeQuery = MenuType::where("id", $data["menu_type_id"]);

                if ($menuTypeQuery->count() === 0) {
                    $validator->errors()->add(
                        'menu_type_id',
                        __("form-requests.menu.menu_type_id.not_found")
                    );
                }
            }
        });
    }

}
