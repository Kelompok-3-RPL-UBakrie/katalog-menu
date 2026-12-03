<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\CatalogController;
use Illuminate\Support\Facades\Route;

// Halaman Katalog Publik
Route::get('/', [CatalogController::class, 'index'])->name('catalog.index');

// Halaman Login & Dashboard Admin
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
    Route::get('/dashboard', [AdminAuthController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
});