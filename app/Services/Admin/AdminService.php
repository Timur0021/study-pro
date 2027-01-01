<?php

namespace App\Services\Admin;

use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;
use Throwable;

class AdminService
{
    public function getAdminById(int $id): Admin
    {
        return Admin::find($id);
    }

    /**
     * @param array $data
     * @return Admin
     * @throws Throwable
     */
    public function storeAdmin(array $data): Admin
    {
        try {
            $admin = Admin::query()
                ->create([
                    'name' => $data['name'],
                    'last_name' => $data['last_name'],
                    'email' => $data['email'],
                    'password' => Hash::make($data['password']),
                ]);

            $role =Role::query()
                ->where('name', $data['role'])
                ->where('guard_name', 'admin')
                ->firstOrFail();

            $admin->assignRole($role);

            return $admin;
        } catch (Throwable $e) {
            Log::error(
                json_encode([
                    'success' => false,
                    'message' => 'Server error',
                    'error' => $e->getMessage(),
                    'line' => $e->getLine(),
                    'file' => $e->getFile(),
                ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
            );

            throw $e;
        }
    }
}
