<?php
namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class UserPolicy
{
    public function before(User $authUser, string $ability): bool | null
    {
        if ($authUser->is_super_admin) {
            return true;
        }

        return null;
    }

    public function viewAny(User $loginUser): Response
    {
        return Response::allow();
    }

    public function view(User $loginUser, User $user): Response
    {
        return Response::allow();
    }

    public function create(User $loginUser): Response
    {
        return Response::allow();
    }

    public function update(User $loginUser, User $user): Response
    {
        return Response::allow();
    }

    public function delete(User $loginUser, User $user): Response
    {

        return Response::allow();
    }
}
