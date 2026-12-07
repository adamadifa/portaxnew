<?php

use App\Http\Controllers\CabangController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\PermissionGroupController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Data Master
    Route::resource('cabang', CabangController::class)->except(['create', 'edit', 'show']);

    // User Management
    Route::resource('users', UserController::class);

    // Roles & Permission Setup
    Route::get('roles/{role}/permissions', [RoleController::class, 'createRolePermission'])->name('roles.create-permission');
    Route::post('roles/{role}/permissions', [RoleController::class, 'storeRolePermission'])->name('roles.store-permission');
    Route::resource('roles', RoleController::class);

    // Permission Groups & Permissions
    Route::resource('permission-groups', PermissionGroupController::class);
    Route::resource('permissions', PermissionController::class);
});

require __DIR__.'/auth.php';
