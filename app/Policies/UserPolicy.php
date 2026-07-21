<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class UserPolicy
{
    public function viewAny(User $user): Response
    {
        return ($user->role === 'admin')
            ? Response::allow()
            : Response::deny('Only admins are allowed to perform this operation');
    }

    public function view(User $user): Response
    {
        return $this->allowAdmin($user);
    }

    public function create(User $user): Response
    {
        return $this->allowAdmin($user);
    }

    public function update(User $user): Response
    {
        return $this->allowAdmin($user);
    }

    public function delete(User $user): Response
    {
        return $this->allowAdmin($user);
    }

    private function allowAdmin(User $user): Response
    {
        return ($user->role === 'admin')
            ? Response::allow()
            : Response::deny('Only admins are allowed to perform this operation');
    }
}
