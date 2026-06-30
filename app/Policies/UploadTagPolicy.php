<?php
namespace App\Policies;

use App\Models\UploadTag;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class UploadTagPolicy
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

    public function view(User $user, UploadTag $uploadTag): Response
    {
        return Response::allow();
    }

    public function create(User $user): Response
    {
        return Response::allow();
    }

    public function update(User $user, UploadTag $uploadTag): Response
    {
        return Response::allow();
    }

    public function delete(User $user, UploadTag $uploadTag): Response
    {

        return Response::allow();
    }
}
