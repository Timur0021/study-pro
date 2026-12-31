<?php

namespace App\Http\Controllers\Admin\Team\Roles;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Team\Roles\PermissionSyncRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Str;

class RolePermissionController extends Controller
{
    public function permissions(Role $role): View
    {
        $permissions = Permission::query()
            ->where('guard_name', $role->guard_name)
            ->orderBy('name')
            ->get()
            ->groupBy(fn(Permission $permission) => Str::before($permission->name, '.'));

        $assignedPermissions = $role->permissions
            ->pluck('id')
            ->all();

        return view('admin.team.roles.actions.role-permission', compact('role', 'permissions', 'assignedPermissions'));
    }

    public function syncPermissions(PermissionSyncRequest $request, Role $role): RedirectResponse
    {
        $permissions = Permission::query()
            ->whereIn('id', $request->validated()['permissions'] ?? [])
            ->where('guard_name', $role->guard_name)
            ->get();

        $role->syncPermissions($permissions);

        return redirect()->route('admin.roles.index');
    }
}
