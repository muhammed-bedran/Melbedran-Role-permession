<?php

use Illuminate\Support\Facades\Route;
use Melbedran\RolePermession\Http\Controllers\RoleController;
use Melbedran\RolePermession\Http\Controllers\UserController;

$prefix = config('role-permession.ui.prefix', 'admin/roles');
$namePrefix = config('role-permession.ui.route_name_prefix', 'role-permession.');
$middleware = config('role-permession.ui.middleware', ['web', 'auth']);

Route::middleware($middleware)
    ->prefix($prefix)
    ->name($namePrefix)
    ->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        Route::get('/', [RoleController::class, 'index'])->name('roles.index');
        Route::get('/create', [RoleController::class, 'create'])->name('roles.create');
        Route::post('/', [RoleController::class, 'store'])->name('roles.store');
        Route::get('/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit');
        Route::put('/{role}', [RoleController::class, 'update'])->name('roles.update');
        Route::delete('/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');
    });
