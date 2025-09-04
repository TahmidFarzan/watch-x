<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Upload;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Log;

class UploadPolicy
{
    public function viewAny(User $user): Response
    {
        return Response::allow();
    }

    public function view(User $user, Upload $upload): Response
    {
        return Response::allow();
    }

    public function create(User $user): Response
    {
        return Response::allow();
    }

    public function update(User $user, Upload $upload): Response
    {
        return Response::allow();
    }

    public function delete(User $user, Upload $upload): Response
    {

        return Response::allow();
    }
}
