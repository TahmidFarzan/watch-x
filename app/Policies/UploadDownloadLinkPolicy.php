<?php
namespace App\Policies;

use App\Models\UploadDownloadLink;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use App\Helpers\UserPermissionHelper;

class UploadDownloadLinkPolicy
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
        $module = UserPermissionHelper::MODULE_UPLOAD_DOWNLOAD_LINK;
        $access = UserPermissionHelper::ACCESS_VIEW_ANY;

        return $authUser->hasUserPermission($module, $access) ? Response::allow() : Response::deny();
    }

    public function view(User $authUser, UploadDownloadLink $uploadDownloadLink): Response
    {
        $module = UserPermissionHelper::MODULE_UPLOAD_DOWNLOAD_LINK;
        $access = UserPermissionHelper::ACCESS_VIEW;

        return $authUser->hasUserPermission($module, $access) ? Response::allow() : Response::deny();
    }

    public function create(User $authUser): Response
    {
        $module = UserPermissionHelper::MODULE_UPLOAD_DOWNLOAD_LINK;
        $access = UserPermissionHelper::ACCESS_CREATE;

        return $authUser->hasUserPermission($module, $access) ? Response::allow() : Response::deny();
    }

    public function update(User $authUser, UploadDownloadLink $uploadDownloadLink): Response
    {
        $module = UserPermissionHelper::MODULE_UPLOAD_DOWNLOAD_LINK;
        $access = UserPermissionHelper::ACCESS_UPDATE;

        if ($authUser->hasUserPermission($module, $access)) {
            return Response::allow();
        }

        return Response::deny();
    }

    public function delete(User $authUser, UploadDownloadLink $uploadDownloadLink): Response
    {

        $module = UserPermissionHelper::MODULE_UPLOAD_DOWNLOAD_LINK;
        $access = UserPermissionHelper::ACCESS_DELETE;

        if ($authUser->hasUserPermission($module, $access)) {
            return Response::allow();
        }

        return Response::deny();
    }
}
