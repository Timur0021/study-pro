<?php

namespace App\Http\Controllers\Admin\Team\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index');
    }
}
