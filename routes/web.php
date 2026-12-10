<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminChatLogController;
use App\Http\Controllers\AdminMenuController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ChatbotController;
use Illuminate\Support\Facades\Route;

// Halaman Katalog Publik (Bisa diakses semua pengunjung)
Route::get('/', [CatalogController::class, 'index'])->name('catalog.index');

// Chatbot publik, dibatasi 20 pesan per menit per alamat IP
Route::post('/chat', [ChatbotController::class, 'chat'])
    ->middleware('throttle:20,1')
    ->name('chat.send');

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

        // Riwayat percakapan chatbot
        Route::get('/chat-logs', [AdminChatLogController::class, 'index'])->name('admin.chat-logs');
    });
});