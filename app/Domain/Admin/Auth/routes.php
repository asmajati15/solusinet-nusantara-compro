<?php

// use Illuminate\Support\Facades\Route;

use App\Domain\Admin\Auth\Permissions\PermissionController;
use App\Domain\Admin\Auth\Roles\RoleController;
use App\Domain\Admin\Auth\Users\AdminUserController;
use App\Domain\Admin\Auth\LoginController;
use Illuminate\Support\Facades\Route;

// Auth
Route::name('admin.')->group(function () {
    Route::name('auth.')->prefix('auth')->group(function () {
        Route::middleware('guest:admin')->group(function () {
            Route::name('login.')->prefix('login')->group(function () {
                Route::get('/', [LoginController::class, 'showLoginForm'])->name('index');
                Route::post('/', [LoginController::class, 'login'])->name('process');
            });
        });
        
        Route::middleware('auth:admin')->group(function () {
            Route::name('logout')->prefix('logout')->group(function () {
                Route::get('/', [LoginController::class, 'logout']);
            });
        });
    });

    Route::middleware('auth:admin')->group(function () {
        Route::name('admin-user.')->prefix('admin-user')->group(function () {
            Route::get('/', [AdminUserController::class, 'index'])->name('index');
            Route::get('/tables', [AdminUserController::class, 'tables'])->name('tables');
            Route::post('/', [AdminUserController::class, 'store'])->name('store');
            Route::patch('/', [AdminUserController::class, 'changePassword'])->name('change-password');
            Route::put('/', [AdminUserController::class, 'update'])->name('update');
            Route::delete('/', [AdminUserController::class, 'delete'])->name('delete');
        });

        Route::name('role.')->prefix('role')->group(function () {
            Route::get('/', [RoleController::class, 'index'])->name('index');
            Route::get('/permission/{id}', [RoleController::class, 'permission'])->name('permission');
            Route::post('/AddPermission', [RoleController::class, 'addpermission'])->name('AddPermission');
            Route::post('/RemovePermission', [RoleController::class, 'RemovePermission'])->name('RemovePermission');

            Route::get('/tables', [RoleController::class, 'tables'])->name('tables');
            Route::post('/', [RoleController::class, 'store'])->name('store');
            Route::put('/', [RoleController::class, 'update'])->name('update');
            Route::delete('/', [RoleController::class, 'delete'])->name('delete');
        });

        Route::name('permission.')->prefix('permission')->group(function () {
            Route::get('/', [PermissionController::class, 'index'])->name('index');
            Route::get('/tables', [PermissionController::class, 'tables'])->name('tables');
            Route::post('/', [PermissionController::class, 'store'])->name('store');
            Route::put('/', [PermissionController::class, 'update'])->name('update');
            Route::delete('/', [PermissionController::class, 'delete'])->name('delete');
        });
    });
});