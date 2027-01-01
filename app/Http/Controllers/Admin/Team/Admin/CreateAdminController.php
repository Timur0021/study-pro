<?php

namespace App\Http\Controllers\Admin\Team\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class CreateAdminController extends Controller
{
    public function create(): View
    {
        $roles = Role::all();

        return view('admin.team.admins.actions.create', compact('roles'));
    }
}
