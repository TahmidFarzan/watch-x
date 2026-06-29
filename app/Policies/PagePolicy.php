<?php
namespace App\Policies;

use App\Helpers\UserPermissionHelper;
use App\Models\Page;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PagePolicy
{
    public function viewAny(User $authUser): Response
    {
        return Response::allow();
    }

    public function view(User $authUser, Page $page): Response
    {
        return Response::allow();
    }

    public function create(User $authUser): Response
    {
        return Response::allow();
    }

    public function update(User $authUser, Page $page): Response
    {
        return Response::allow();
    }

    public function delete(User $authUser, Page $page): Response
    {
        return Response::allow();
    }

    public function restore(User $authUser, Page $page): Response
    {

        return Response::allow();
    }

    public function forceDelete(User $authUser, Page $page): Response
    {
        return Response::allow();
    }
}
