<?php

namespace App\Policies;

use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Auth\Access\Response;

class ActivityLogPolicy
{
    public function viewAny(User $user): Response
    {
        return Response::allow();
    }

    public function view(User $user, ActivityLog $record): Response
    {
        return Response::allow();
    }

    public function delete(User $user, ActivityLog $record): Response
    {
        return Response::allow();
    }
}
