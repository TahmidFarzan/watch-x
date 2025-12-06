<?php

namespace App\Policies;

use App\Models\User;
use App\Models\UploadTag;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Log;

class UploadTagPolicy
{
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
