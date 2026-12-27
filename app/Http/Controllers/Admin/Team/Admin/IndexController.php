<?php

namespace App\Http\Controllers\Admin\Team\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function index(): View
    {
        $admins = Admin::all();

        return view('admin.team.admins.index', compact('admins'));
    }
}
