<?php
namespace App\Helpers;

use Illuminate\Support\Collection;

class MenuHelper
{
    public const MENU_ITEM_MODEL_UPLOAD_CATEGORY = 'UploadCategory';
    public const MENU_ITEM_MODEL_PAGE      = 'Page';


    public static function menuItemModels(): Collection
    {
        return collect([
            (object) ['id' => self::MENU_ITEM_MODEL_UPLOAD_CATEGORY, 'name' => self::MENU_ITEM_MODEL_UPLOAD_CATEGORY],
            (object) ['id' => self::MENU_ITEM_MODEL_PAGE, 'name' => self::MENU_ITEM_MODEL_PAGE],
        ]);
    }
}
