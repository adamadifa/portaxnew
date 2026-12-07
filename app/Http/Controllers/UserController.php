<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\Cabang;
use App\Models\Regional;
use App\Models\User;
use App\Services\RoleService;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(
        public readonly UserService $userService,
        public readonly RoleService $roleService
    ) {}

    public function index(Request $request): View
    {
        $users = $this->userService->getPaginatedList([
            'search' => $request->query('search'),
            'role' => $request->query('role'),
            'kode_cabang' => $this->scopedCabang($request->query('kode_cabang')),
            'status' => $request->query('status'),
        ]);
        $roles = $this->roleService->getAllRoles();
        $cabangs = Cabang::query()->orderBy('kode_cabang')->get();
        $regionals = Regional::query()->orderBy('kode_regional')->get();

        return view('settings.users.index', compact('users', 'roles', 'cabangs', 'regionals'));
    }

    public function create(): View
    {
        $roles = $this->roleService->getAllRoles();
        $cabangs = Cabang::query()->orderBy('kode_cabang')->get();
        $regionals = Regional::query()->orderBy('kode_regional')->get();

        return view('settings.users.create', compact('roles', 'cabangs', 'regionals'));
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $this->userService->createUser($request->validated());

        return redirect()
            ->route('users.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        $roles = $this->roleService->getAllRoles();
        $cabangs = Cabang::query()->orderBy('kode_cabang')->get();
        $regionals = Regional::query()->orderBy('kode_regional')->get();

        return view('settings.users.edit', compact('user', 'roles', 'cabangs', 'regionals'));
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $this->userService->updateUser($user, $request->validated());

        return redirect()
            ->route('users.index')
            ->with('success', 'Data user berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if (auth()->id() === $user->id) {
            return redirect()
                ->route('users.index')
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $this->userService->deleteUser($user);

        return redirect()
            ->route('users.index')
            ->with('success', 'User berhasil dihapus.');
    }
}
