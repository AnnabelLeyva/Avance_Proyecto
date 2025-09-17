<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    //rutas de usuarios
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users.create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        // Rutas adicionales para gestión de roles y permisos
        Route::get('/users/{user}/roles/edit', [UserController::class, 'editRoles'])->name('users.roles.edit');
        Route::get('/users/{user}/permissions/edit', [UserController::class, 'editPermissions'])->name('users.permissions.edit');
        Route::get('users/{user}/rol/edit', [UserController::class, 'editRoles'])->name('users.rol.edit');


        Route::put('users/{user}/roles/update', [UserController::class, 'updateRoles'])->name('users.roles.update');
Route::delete('users/{user}/roles/{role}/remove', [UserController::class, 'removeRole'])->name('users.roles.remove');

        Route::get('/users/{user}/roles', [UserController::class, 'editRoles'])->name('roles.edit');
        Route::put('/users/{user}/roles', [UserController::class, 'updateRoles'])->name('roles.update');
        Route::get('/users/{user}/permissions', [UserController::class, 'editPermissions'])->name('permissions.edit');
        Route::put('/users/{user}/permissions', [UserController::class, 'updatePermissions'])->name('permissions.update');

        Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
        Route::get('/roles/create', [RoleController::class, 'create'])->name('roles.create');
        Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
        Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit');
        Route::put('/roles/{role}', [RoleController::class, 'update'])->name('roles.update');
        Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');
        Route::get('/roles/{role}/permissions', [RoleController::class, 'editPermissions'])->name('roles.permissions.edit');
        Route::put('/roles/{role}/permissions', [RoleController::class, 'updatePermissions'])->name('permissions.update');



        // Rutas para gestión de permisos
        Route::get('users/{user}/permissions/edit', [UserController::class, 'editPermissions'])->name('users.permissions.edit');
        Route::put('users/{user}/permissions/update', [UserController::class, 'updatePermissions'])->name('users.permissions.update');
        Route::delete('users/{user}/permissions/{permission}/remove', [UserController::class, 'removePermission'])->name('users.permissions.remove');

});
