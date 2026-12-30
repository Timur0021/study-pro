<?php

namespace App\Http\Controllers\Admin\Team\Roles;

use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class EditRoleController
{
    public function edit(Role $role): View
    {
        return view('admin.team.roles.actions.edit', compact('role'));
    }
}
