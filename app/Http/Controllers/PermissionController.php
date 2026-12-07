<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePermissionRequest;
use App\Http\Requests\UpdatePermissionRequest;
use App\Models\Permission;
use App\Services\PermissionGroupService;
use App\Services\PermissionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PermissionController extends Controller
{
    /**
     * PermissionController constructor with dependency injection.
     */
    public function __construct(
        protected PermissionService $permissionService,
        protected PermissionGroupService $permissionGroupService
    ) {}

    /**
     * Display a listing of permissions.
     */
    public function index(Request $request): View
    {
        $permissions = $this->permissionService->getPaginatedList(
            $request->only(['search', 'id_permission_group'])
        );
        $groups = $this->permissionGroupService->getAllGroups();

        return view('settings.permissions.index', compact('permissions', 'groups'));
    }

    /**
     * Store a newly created permission.
     */
    public function store(StorePermissionRequest $request): RedirectResponse
    {
        $this->permissionService->createPermission($request->validated());

        return redirect()->route('permissions.index')
            ->with('success', 'Hak akses baru berhasil ditambahkan.');
    }

    /**
     * Update the specified permission.
     */
    public function update(UpdatePermissionRequest $request, Permission $permission): RedirectResponse
    {
        $this->permissionService->updatePermission($permission, $request->validated());

        return redirect()->route('permissions.index')
            ->with('success', 'Data hak akses berhasil diperbarui.');
    }

    /**
     * Remove the specified permission.
     */
    public function destroy(Permission $permission): RedirectResponse
    {
        $this->permissionService->deletePermission($permission);

        return redirect()->route('permissions.index')
            ->with('success', 'Hak akses berhasil dihapus.');
    }
}
