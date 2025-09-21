<?php

namespace App\Contracts\Service\BackOffice;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\UserRequest;

interface UserServiceContract
{
    public function new(): User;
    public function record(string $slug): User;
    public function recordWithTrash(string $slug): User;
    public function recordOnlyTrash(string $slug): User;
    public function lazyLoad(Request $request, User $record): User;
    public function search(Request $request);
    public function save(UserRequest $request,User $record): array;
    public function active(User $record): array;
    public function inactive(User $record): array;
    public function delete(User $record): array;
}
