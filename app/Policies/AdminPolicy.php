<?php

namespace App\Policies;


use App\Models\Admin;
use Illuminate\Auth\Access\HandlesAuthorization;

class AdminPolicy
{
    use HandlesAuthorization;

    public function viewAny(Admin $admin): bool
    {
        return $admin->can('admins.view_all');
    }

    public function view(Admin $admin): bool
    {
        return $admin->can('admins.view');
    }

    public function create(Admin $admin): bool
    {
        return $admin->can('admins.create');
    }

    public function update(Admin $admin): bool
    {
        return $admin->can('admins.update');
    }

    public function delete(Admin $admin): bool
    {
        return $admin->can('admins.delete');
    }

    public function deleteAny(Admin $admin): bool
    {
        return $admin->can('admins.delete_any');
    }

    public function forceDelete(Admin $admin): bool
    {
        return $admin->can('admins.force_delete');
    }

    public function forceDeleteAny(Admin $admin): bool
    {
        return $admin->can('admins.force_delete_any');
    }

    public function restore(Admin $admin): bool
    {
        return $admin->can('admins.restore');
    }

    public function restoreAny(Admin $admin): bool
    {
        return $admin->can('admins.restore_any');
    }

    public function replicate(Admin $admin): bool
    {
        return $admin->can('admins.replicate');
    }

    public function reorder(Admin $admin): bool
    {
        return $admin->can('admins.reorder');
    }
}
