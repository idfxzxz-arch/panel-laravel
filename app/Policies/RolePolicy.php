<?php

namespace App\Policies;

use App\Models\User;
use Spatie\Permission\Models\Role;

class RolePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('Super Admin');
    }

    public function view(User $user, Role $role): bool
    {
        return $user->hasRole('Super Admin');
    }

    public function create(User $user): bool
    {
        return $user->hasRole('Super Admin');
    }

    public function update(User $user, Role $role): bool
    {
        if ($role->name === 'Super Admin') return false;
        return $user->hasRole('Super Admin');
    }

    public function delete(User $user, Role $role): bool
    {
        if (in_array($role->name, ['Super Admin', 'Admin', 'Developer', 'Client', 'Viewer'])) {
            return false;
        }
        return $user->hasRole('Super Admin');
    }
}
