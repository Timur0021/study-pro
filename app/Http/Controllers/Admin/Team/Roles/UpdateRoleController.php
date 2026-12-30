<?php

namespace App\Http\Controllers\Admin\Team\Roles;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Team\Roles\UpdateRequest;
use App\Services\Admin\RoleService;
use Illuminate\Http\RedirectResponse;
use Spatie\Permission\Models\Role;
use Throwable;

class UpdateRoleController extends Controller
{
    /**
     * @var RoleService
     */
    protected RoleService $roleService;

    public function __construct(RoleService $roleService)
    {
        $this->roleService = $roleService;
    }

    /**
     * @throws Throwable
     */
    public function update(UpdateRequest $request, Role $role): RedirectResponse
    {
        $this->roleService->update(
            $role,
            $request->validated()
        );

        return redirect()->route('admin.roles.index');
    }
}
