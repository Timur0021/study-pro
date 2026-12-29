<?php

namespace App\Http\Controllers\Admin\Team\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShowAdminController extends Controller
{
    public function show(Admin $admin): View
    {
        return view('admin.team.admins.actions.show', compact('admin'));
    }
}
