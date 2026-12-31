<?php

namespace App\Policies;

use App\Models\Admin;
use Illuminate\Auth\Access\HandlesAuthorization;
use Spatie\Permission\Models\Role;

class RolePolicy
{
    use HandlesAuthorization;

    public function viewAny(Admin $admin): bool
    {
        return $admin->can('roles.view_all');
    }

    public function view(Admin $admin, Role $role): bool
    {
        return $admin->can('roles.view');
    }

    public function create(Admin $admin): bool
    {
        return $admin->can('roles.create');
    }

    public function update(Admin $admin, Role $role): bool
    {
        return $admin->can('roles.update');
    }

    public function delete(Admin $admin, Role $role): bool
    {
        return $admin->can('roles.delete');
    }

    public function deleteAny(Admin $admin): bool
    {
        return $admin->can('roles.delete_any');
    }

    public function forceDelete(Admin $admin, Role $role): bool
    {
        return $admin->can('roles.force_delete');
    }

    public function forceDeleteAny(Admin $admin): bool
    {
        return $admin->can('roles.force_delete_any');
    }

    public function restore(Admin $admin, Role $role): bool
    {
        return $admin->can('roles.restore');
    }

    public function restoreAny(Admin $admin): bool
    {
        return $admin->can('roles.restore_any');
    }

    public function replicate(Admin $admin, Role $role): bool
    {
        return $admin->can('roles.replicate');
    }

    public function reorder(Admin $admin): bool
    {
        return $admin->can('roles.reorder');
    }
}
