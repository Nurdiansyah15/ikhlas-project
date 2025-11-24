<?php


namespace  App\Repositories\Eloquents;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;

class UserRepository implements UserRepositoryInterface
{
    public function findByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }

    public function findByIdWithPermissions(int $id): ?User
    {
        return User::with('roles.permissions.feature')->find($id);
    }
}
