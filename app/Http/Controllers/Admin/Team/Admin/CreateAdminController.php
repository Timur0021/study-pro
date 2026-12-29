<?php

namespace App\Http\Controllers\Admin\Team\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CreateAdminController extends Controller
{
    public function create(): View
    {
        return view('admin.team.admins.actions.create');
    }
}
