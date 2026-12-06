<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminMenuController;
use App\Http\Controllers\CatalogController;
use Illuminate\Support\Facades\Route;

// Halaman Katalog Publik (Bisa diakses semua pengunjung)
Route::get('/', [CatalogController::class, 'index'])->name('catalog.index');

// Route Admin
Route::prefix('admin')->group(function () {
    // Guest Admin (Belum Login)
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');

    // Protected Admin (Wajib Login sebagai Admin)
    Route::middleware(['admin'])->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

        // CRUD Menu
        Route::get('/dashboard', [AdminMenuController::class, 'index'])->name('admin.dashboard');
        Route::post('/menus', [AdminMenuController::class, 'store'])->name('admin.menus.store');
        Route::put('/menus/{menu}', [AdminMenuController::class, 'update'])->name('admin.menus.update');
        Route::delete('/menus/{menu}', [AdminMenuController::class, 'destroy'])->name('admin.menus.destroy');
    });
});