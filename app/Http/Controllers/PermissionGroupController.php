<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePermissionGroupRequest;
use App\Http\Requests\UpdatePermissionGroupRequest;
use App\Models\PermissionGroup;
use App\Services\PermissionGroupService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PermissionGroupController extends Controller
{
    /**
     * PermissionGroupController constructor with dependency injection.
     */
    public function __construct(
        protected PermissionGroupService $permissionGroupService
    ) {}

    /**
     * Display a listing of permission groups.
     */
    public function index(Request $request): View
    {
        $groups = $this->permissionGroupService->getPaginatedList($request->only('search'));

        return view('settings.permission_groups.index', compact('groups'));
    }

    /**
     * Store a newly created permission group.
     */
    public function store(StorePermissionGroupRequest $request): RedirectResponse
    {
        $this->permissionGroupService->createGroup($request->validated());

        return redirect()->route('permission-groups.index')
            ->with('success', 'Grup hak akses baru berhasil ditambahkan.');
    }

    /**
     * Update the specified permission group.
     */
    public function update(UpdatePermissionGroupRequest $request, PermissionGroup $permissionGroup): RedirectResponse
    {
        $this->permissionGroupService->updateGroup($permissionGroup, $request->validated());

        return redirect()->route('permission-groups.index')
            ->with('success', 'Data grup hak akses berhasil diperbarui.');
    }

    /**
     * Remove the specified permission group.
     */
    public function destroy(PermissionGroup $permissionGroup): RedirectResponse
    {
        $this->permissionGroupService->deleteGroup($permissionGroup);

        return redirect()->route('permission-groups.index')
            ->with('success', 'Grup hak akses berhasil dihapus.');
    }
}
