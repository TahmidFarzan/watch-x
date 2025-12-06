<?php
namespace App\Http\Requests;

use App\Models\Menu;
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
        ];
    }

    public function messages()
    {
        return [
            "name.required" => __("form-requests.menu.name.required"),
            "name.string"   => __("form-requests.menu.name.string"),
            "name.max"      => __("form-requests.menu.name.max"),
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
        });
    }

}
