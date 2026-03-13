<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\User\ProductController;
use Illuminate\Support\Facades\Route;

// ── Guest Routes ──────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('register', [RegisterController::class, 'create'])->name('register');
    Route::post('register', [RegisterController::class, 'store']);

    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store']);
});

// ── Authenticated Routes ──────────────────────────────────────────────────────
Route::middleware(['auth', 'not.blocked'])->group(function () {
    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

    // User product management
    Route::resource('products', ProductController::class)
        ->except(['show']);

    // Admin routes
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', fn () => redirect()->route('admin.users.index'));

        // User management
        Route::get('users', [AdminUserController::class, 'index'])->name('users.index');
        Route::patch('users/{user}/block', [AdminUserController::class, 'block'])->name('users.block');
        Route::patch('users/{user}/unblock', [AdminUserController::class, 'unblock'])->name('users.unblock');

        // Product management
        Route::get('products', [AdminProductController::class, 'index'])->name('products.index');
        Route::delete('products/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');
    });
});

// ── Root Redirect ─────────────────────────────────────────────────────────────
Route::get('/', fn () => redirect()->route('login'));
