<?php

namespace App\Policies;

use App\Models\User;
use App\Models\UploadCategory;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Log;

class UploadCategoryPolicy
{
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
