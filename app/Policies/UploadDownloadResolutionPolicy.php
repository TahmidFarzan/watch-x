<?php
namespace App\Policies;

use App\Models\UploadDownloadResolution;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use App\Helpers\UserPermissionHelper;

class UploadDownloadResolutionPolicy
{
    public function before(User $authUser, string $ability): bool | null
    {
        if ($authUser->is_super_admin) {
            return true;
        }

        return null;
    }

    public function viewAny(User $authUser): Response
    {
        $module = UserPermissionHelper::MODULE_UPLOAD_DOWNLOAD_RESOLUTION;
        $access = UserPermissionHelper::ACCESS_VIEW_ANY;

        return $authUser->hasUserPermission($module, $access) ? Response::allow() : Response::deny();
    }

    public function view(User $authUser, UploadDownloadResolution $uploadDownloadResolution): Response
    {
        $module = UserPermissionHelper::MODULE_UPLOAD_DOWNLOAD_RESOLUTION;
        $access = UserPermissionHelper::ACCESS_VIEW;

        return $authUser->hasUserPermission($module, $access) ? Response::allow() : Response::deny();
    }

    public function create(User $authUser): Response
    {
        $module = UserPermissionHelper::MODULE_UPLOAD_DOWNLOAD_RESOLUTION;
        $access = UserPermissionHelper::ACCESS_CREATE;

        return $authUser->hasUserPermission($module, $access) ? Response::allow() : Response::deny();
    }

    public function update(User $authUser, UploadDownloadResolution $uploadDownloadResolution): Response
    {
        $module = UserPermissionHelper::MODULE_UPLOAD_DOWNLOAD_RESOLUTION;
        $access = UserPermissionHelper::ACCESS_UPDATE;

        if ($authUser->hasUserPermission($module, $access)) {
            return Response::allow();
        }

        return Response::deny();
    }

    public function delete(User $authUser, UploadDownloadResolution $uploadDownloadResolution): Response
    {

        $module = UserPermissionHelper::MODULE_UPLOAD_DOWNLOAD_RESOLUTION;
        $access = UserPermissionHelper::ACCESS_DELETE;

        if ($authUser->hasUserPermission($module, $access)) {
            return Response::allow();
        }

        return Response::deny();
    }
}
