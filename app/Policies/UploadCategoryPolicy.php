<?php
namespace App\Policies;

use App\Models\UploadCategory;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class UploadCategoryPolicy
{
    public function before(User $authUser, string $ability): bool | null
    {
        if ($authUser->is_super_admin) {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): Response
    {
        return Response::allow();
    }

    public function view(User $user, UploadCategory $uploadCategory): Response
    {
        return Response::allow();
    }

    public function create(User $user): Response
    {
        return Response::allow();
    }

    public function update(User $user, UploadCategory $uploadCategory): Response
    {
        return Response::allow();
    }

    public function delete(User $user, UploadCategory $uploadCategory): Response
    {

        return Response::allow();
    }
}
