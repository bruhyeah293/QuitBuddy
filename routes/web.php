<?php

use App\Http\Controllers\ChatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SmokingLogController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Trang chủ -> chuyển về dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Các route cần đăng nhập
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Ghi log hút thuốc
    Route::post('/smoking-log', [SmokingLogController::class, 'store'])
        ->name('smoking-log.store');

    // Chat với AI
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/chat', [ChatController::class, 'send'])->name('chat.send');

    // Cài đặt
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');
});

// Auth routes (login, register, logout...)
require __DIR__ . '/auth.php';