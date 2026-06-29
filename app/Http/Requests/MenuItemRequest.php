<?php
namespace App\Http\Requests;

use App\Helpers\MenuHelper;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\UploadCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class MenuItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            "name"               => ["required", "string", "max:200"],
            "position"           => ["nullable", "numeric"],

            "url"                => ["nullable", "required_if_accepted:is_custom", "url"],
            "menu_model"         => ["nullable", "required_without:is_custom", "in:UploadCategory"],
            "parent_id"          => ["nullable", "required_if_accepted:has_parent", "integer"],

            "upload_category_id" => ["nullable", "required_if:menu_model,UploadCategory"],
        ];
    }

    public function messages()
    {
        return [
            "name.required"                  => __('form-requests.menu_item.name.required'),
            "name.string"                    => __('form-requests.menu_item.name.string'),
            "name.max"                       => __('form-requests.menu_item.name.max'),

            "position.numeric"               => __('form-requests.menu_item.position.numeric'),

            "url.required_if_accepted"       => __('form-requests.menu_item.url.required_if_accepted'),
            "url.url"                        => __('form-requests.menu_item.url.url'),

            "menu_model.required_without"    => __('form-requests.menu_item.menu_model.required_without'),
            "menu_model.in"                  => __('form-requests.menu_item.menu_model.in'),

            "parent_id.required_if_accepted" => __('form-requests.menu_item.parent_id.required_if_accepted'),
        ];
    }

    public function withValidator($validator)
    {
        $menu     = Menu::where('slug', $this->route('menuSlug'))->first();
        $menuItem = MenuItem::where('slug', $this->route('slug'))->first();

        $validator->after(function ($validator) use ($menu, $menuItem) {
            $aVData = $validator->getData();

            if (isset($aVData["name"])) {
                $sameCount = MenuItem::where("name", $aVData["name"]);
                if ($menuItem) {
                    $sameCount = $sameCount->whereNot('id', $menuItem->id);
                }
                if (isset($aVData["has_parent"])) {
                    $sameCount = $sameCount->where("parent_id", $aVData["parent_id"]);
                }

                $sameCount = $sameCount->count();
                if ($sameCount > 0) {
                    $validator->errors()->add(
                        'name', __("form-requests.menu_item.name.unique"),
                    );
                }
            }

            if (isset($aVData["has_parent"])) {
                if (! ($aVData["parent_id"] == null)) {
                    $parentCount = MenuItem::where("id", $aVData["parent_id"])->count();

                    if ($parentCount == 0) {
                        $validator->errors()->add(
                            'parent_id', __('form-requests.menu_item.parent_id.not_found')
                        );
                    }
                }
            }

            if (! isset($aVData["is_custom"]) && isset($aVData["menu_model"]) && ! ($aVData["menu_model"] == null)) {
                $menuModelIdInputPrifix = Str::lower(Str::snake($aVData["menu_model"]));
                $menuModelIdInput       = "{$menuModelIdInputPrifix}_id";

                if ($aVData[$menuModelIdInput] && ! ($aVData[$menuModelIdInput] == null)) {

                    $menuModel = $this->menuModel($aVData["menu_model"], $aVData[$menuModelIdInput]) ?? null;
                    if (! $menuModel) {
                        $validator->errors()->add(
                            $menuModelIdInput, __("form-requests.menu_item.{$menuModelIdInput}.not_found")
                        );
                    }
                }
            }

            if (isset($aVData["position"])) {
                $positionExting = MenuItem::where("menu_id", $menu->id)->where('position', $aVData["position"]);

                if ((isset($aVData["has_parent"])) && ($aVData["has_parent"]) && ! ($aVData["parent_id"] == null)) {
                    $positionExting = $positionExting->where('parent_id', $aVData["parent_id"]);
                }

                if ($menuItem) {
                    $positionExting = $positionExting->whereNot('id', $menuItem->id);
                }

                $positionExting = $positionExting->count();

                if ($positionExting > 0) {
                    $validator->errors()->add(
                        'position', __('form-requests.menu_item.position.unique')
                    );
                }
            }
        });
    }

    private function menuModel($menuModel, $menuModelId)
    {
        $model = null;

        switch ($menuModel) {
            case MenuHelper::MENU_ITEM_MODEL_UPLOAD_CATEGORY:
                $model = UploadCategory::where("id", $menuModelId)->first() ?? null;
                break;

            case MenuHelper::MENU_ITEM_MODEL_PAGE:
                $model = Page::where("id", $menuModelId)->first() ?? null;
                break;

            default:
                $model = UploadCategory::where("id", $menuModelId)->first() ?? null;
                break;
        }

        return $model;
    }
}
