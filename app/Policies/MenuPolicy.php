<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Menu;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Log;

class MenuPolicy
{
    public function viewAny(User $user): Response
    {
        return Response::allow();
    }

    public function view(User $user, Menu $menu): Response
    {
        return Response::allow();
    }

    public function create(User $user): Response
    {
        return Response::allow();
    }

    public function update(User $user, Menu $menu): Response
    {
        return Response::allow();
    }

    public function delete(User $user, Menu $menu): Response
    {

        return Response::allow();
    }
}
