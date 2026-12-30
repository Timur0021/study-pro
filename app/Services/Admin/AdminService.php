<?php

namespace App\Services\Admin;

use App\Models\Admin;

class AdminService
{
    public function getAdminById($id): Admin
    {
        return Admin::find($id);
    }

//    public function storeAdmin()
//    {
//
//    }
}
