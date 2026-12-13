<?php

use App\Http\Controllers\Api\V1\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Api\V1\Admin\UserController as AdminUserController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\PortalController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // ---------------------------------------------------------------------
    // Publik — data portal untuk konsumen frontend (Blade/Nuxt/mobile).
    // ---------------------------------------------------------------------
    Route::get('portal', [PortalController::class, 'index'])->name('api.portal');
    Route::get('categories', [PortalController::class, 'categories'])->name('api.categories');
    Route::get('services', [PortalController::class, 'services'])->name('api.services');
    Route::get('announcements', [PortalController::class, 'announcements'])->name('api.announcements');

    // ---------------------------------------------------------------------
    // Autentikasi admin (Sanctum: cookie SPA + bearer token).
    // ---------------------------------------------------------------------
    Route::post('auth/login', [AuthController::class, 'login'])
        ->middleware('throttle:login')
        ->name('api.auth.login');

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('auth/me', [AuthController::class, 'me'])->name('api.auth.me');
        Route::post('auth/logout', [AuthController::class, 'logout'])->name('api.auth.logout');
        Route::put('auth/password', [AuthController::class, 'updatePassword'])->name('api.auth.password');

        // -----------------------------------------------------------------
        // Admin — manajemen layanan (Super Admin & Admin Divisi).
        // -----------------------------------------------------------------
        Route::prefix('admin')->name('api.admin.')->group(function () {
            Route::get('meta', [AdminServiceController::class, 'meta'])->name('meta');

            Route::get('services', [AdminServiceController::class, 'index'])->name('services.index');
            Route::post('services', [AdminServiceController::class, 'store'])->name('services.store');
            Route::get('services/{service}', [AdminServiceController::class, 'show'])->name('services.show');
            Route::put('services/{service}', [AdminServiceController::class, 'update'])->name('services.update');
            Route::delete('services/{service}', [AdminServiceController::class, 'destroy'])->name('services.destroy');
            Route::post('services/{service}/restore', [AdminServiceController::class, 'restore'])
                ->withTrashed()
                ->name('services.restore');

            // -------------------------------------------------------------
            // Admin — manajemen akun (khusus Super Admin).
            // -------------------------------------------------------------
            Route::get('users', [AdminUserController::class, 'index'])->name('users.index');
            Route::get('users/meta', [AdminUserController::class, 'meta'])->name('users.meta');
            Route::post('users', [AdminUserController::class, 'store'])->name('users.store');
            Route::get('users/{user}', [AdminUserController::class, 'show'])->name('users.show');
            Route::put('users/{user}', [AdminUserController::class, 'update'])->name('users.update');
            Route::delete('users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
        });
    });
});
