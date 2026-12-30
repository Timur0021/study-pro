<?php

namespace App\Http\Controllers\Admin\Team\Roles;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Team\Roles\StoreRequest;
use App\Services\Admin\RoleService;
use Illuminate\Http\RedirectResponse;
use Throwable;

class StoreRoleController extends Controller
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
    public function store(StoreRequest $request): RedirectResponse
    {
        $this->roleService->create(
            $request->validated()
        );

        return redirect()->route('admin.roles.index');
    }
}
