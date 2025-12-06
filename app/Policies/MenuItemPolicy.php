<?php

namespace App\Policies;

use App\Models\User;
use App\Models\MenuItem;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Log;

class MenuItemPolicy
{
    public function viewAny(User $user): Response
    {
        return Response::allow();
    }

    public function view(User $user, MenuItem $menuItem): Response
    {
        return Response::allow();
    }

    public function create(User $user): Response
    {
        return Response::allow();
    }

    public function update(User $user, MenuItem $menuItem): Response
    {
        return Response::allow();
    }

    public function delete(User $user, MenuItem $menuItem): Response
    {

        return Response::allow();
    }
}
