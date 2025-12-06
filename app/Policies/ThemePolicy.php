<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Theme;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Log;

class ThemePolicy
{
    public function viewAny(User $user): Response
    {
        return Response::allow();
    }

    public function view(User $user, Theme $theme): Response
    {
        return Response::allow();
    }

    public function create(User $user): Response
    {
        return Response::allow();
    }

    public function update(User $user, Theme $theme): Response
    {
        return Response::allow();
    }

    public function delete(User $user, Theme $theme): Response
    {
        return Response::allow();
    }
}
