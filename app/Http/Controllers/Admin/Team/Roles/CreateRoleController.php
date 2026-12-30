<?php

namespace App\Http\Controllers\Admin\Team\Roles;

use Illuminate\View\View;

class CreateRoleController
{
    public function create(): View
    {
        return view('admin.team.roles.actions.create');
    }
}
