<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRolePermissionRequest;
use App\Http\Requests\StoreRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use App\Models\Role;
use App\Services\RoleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoleController extends Controller
{
    /**
     * RoleController constructor with dependency injection.
     */
    public function __construct(
        protected RoleService $roleService
    ) {}

    /**
     * Display a listing of roles.
     */
    public function index(Request $request): View
    {
        $roles = $this->roleService->getPaginatedList($request->only('search'));

        return view('settings.roles.index', compact('roles'));
    }

    /**
     * Store a newly created role.
     */
    public function store(StoreRoleRequest $request): RedirectResponse
    {
        $this->roleService->createRole($request->validated());

        return redirect()->route('roles.index')
            ->with('success', 'Role baru berhasil ditambahkan.');
    }

    /**
     * Update the specified role.
     */
    public function update(UpdateRoleRequest $request, Role $role): RedirectResponse
    {
        $this->roleService->updateRole($role, $request->validated());

        return redirect()->route('roles.index')
            ->with('success', 'Data role berhasil diperbarui.');
    }

    /**
     * Remove the specified role.
     */
    public function destroy(Role $role): RedirectResponse
    {
        $this->roleService->deleteRole($role);

        return redirect()->route('roles.index')
            ->with('success', 'Role berhasil dihapus.');
    }

    /**
     * Display the permissions setup matrix for the specified role.
     */
    public function createRolePermission(Role $role): View
    {
        $matrix = $this->roleService->getRolePermissionsMatrix($role);

        return view('settings.roles.create_role_permission', [
            'role' => $role,
            'groups' => $matrix['groups'],
            'rolePermissions' => $matrix['rolePermissions'],
        ]);
    }

    /**
     * Store and sync permissions for the specified role.
     */
    public function storeRolePermission(StoreRolePermissionRequest $request, Role $role): RedirectResponse
    {
        $this->roleService->syncRolePermissions($role, $request->input('permission', []));

        return redirect()->route('roles.create-permission', $role)
            ->with('success', 'Konfigurasi hak akses role berhasil disimpan.');
    }
}
