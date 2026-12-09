<?php
namespace App\Helpers;

use Illuminate\Support\Collection;

class UserPermissionHelper
{
    private const SEPARATOR = ': ';

    public const ACCESS_VIEW_ANY     = 'View any';
    public const ACCESS_VIEW         = 'View';
    public const ACCESS_CREATE       = 'Create';
    public const ACCESS_UPDATE       = 'Update';
    public const ACCESS_DELETE       = 'Delete';
    public const ACCESS_RESTORE      = 'Restore';
    public const ACCESS_FORCE_DELETE = 'Force delete';

    public const MODULE_GOOGLE_ADSENCE = 'Google Adsence';

    public const MODULE_MENU      = 'Menu';
    public const MODULE_MENU_ITEM = 'Menu item';
    public const MODULE_PAGE      = 'Page';
    public const MODULE_SETTING   = 'Setting';

    public const MODULE_UPLOAD_CATEGORY = 'Upload Category';
    public const MODULE_UPLOAD_TAG = 'Upload Tag';

    public const MODULE_UPLOAD = 'Upload';
    public const MODULE_UPLOAD_DOWNLOAD_LINK = 'Upload Download Link';
    public const MODULE_UPLOAD_DOWNLOAD_RESOLUTION = 'Upload Download Resolution';


    public const MODULE_USER = 'User';

    public static function modules(): Collection
    {
        return SystemHelper::toOptions([
            self::MODULE_GOOGLE_ADSENCE,
            self::MODULE_MENU,
            self::MODULE_MENU_ITEM,
            self::MODULE_PAGE,
            self::MODULE_SETTING,

            self::MODULE_UPLOAD_CATEGORY,
            self::MODULE_UPLOAD_TAG,

            self::MODULE_UPLOAD,
            self::MODULE_UPLOAD_DOWNLOAD_LINK,
            self::MODULE_UPLOAD_DOWNLOAD_RESOLUTION,

            self::MODULE_USER,
        ]);
    }

    public static function modulesPermissions(string $moduleName = self::MODULE_UPLOAD_CATEGORY): Collection
    {
        $fullPermissionModules = [
            self::MODULE_PAGE,
            self::MODULE_USER,
        ];

        if (in_array($moduleName, $fullPermissionModules, true)) {
            return SystemHelper::toOptions([
                self::ACCESS_VIEW_ANY,
                self::ACCESS_VIEW,
                self::ACCESS_CREATE,
                self::ACCESS_UPDATE,
                self::ACCESS_DELETE,
                self::ACCESS_RESTORE,
                self::ACCESS_FORCE_DELETE,
            ]);
        }

        if ($moduleName == self::MODULE_SETTING) {
            return SystemHelper::toOptions([
                self::ACCESS_VIEW_ANY,
                self::ACCESS_VIEW,
                self::ACCESS_UPDATE,
            ]);
        }

        return SystemHelper::toOptions([
            self::ACCESS_VIEW_ANY,
            self::ACCESS_VIEW,
            self::ACCESS_CREATE,
            self::ACCESS_UPDATE,
            self::ACCESS_DELETE,
        ]);
    }

    public static function modulePermissingNameGenerates(string $moduleName, string $accessName): string
    {
        return $moduleName . self::SEPARATOR . $accessName;
    }

}
