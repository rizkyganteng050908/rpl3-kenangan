<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Middleware\IsAdmin;

Route::get('/', fn () => redirect()->route('login'));

// Route untuk menampilkan foto & logo dari storage (mengatasi error 403 symlink di Wasmer)
Route::get('/media/{path}', function ($path) {
    if (!Storage::disk('public')->exists($path)) {
        abort(404);
    }
    return response()->file(Storage::disk('public')->path($path));
})->where('path', '.*');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::post('/messages', [HomeController::class, 'storeMessage'])->name('messages.store');
});

Route::middleware(['auth', IsAdmin::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::post('/photos', [AdminController::class, 'uploadPhoto'])->name('photos.upload');
    Route::delete('/photos/{photo}', [AdminController::class, 'deletePhoto'])->name('photos.delete');

    Route::post('/notifications/read', [AdminController::class, 'markNotificationsRead'])->name('notifications.read');
    Route::delete('/logs/{log}', [AdminController::class, 'deleteLog'])->name('logs.delete');
    Route::delete('/logs', [AdminController::class, 'clearLogs'])->name('logs.clear');

    Route::post('/password', [AdminController::class, 'updatePassword'])->name('password.update');
    Route::post('/school-accounts', [AdminController::class, 'storeSchoolAccount'])->name('school-accounts.store');
    Route::delete('/school-accounts/{schoolAccount}', [AdminController::class, 'deleteSchoolAccount'])->name('school-accounts.delete');

    Route::post('/logo', [AdminController::class, 'updateLogo'])->name('logo.update');
    Route::delete('/logo', [AdminController::class, 'deleteLogo'])->name('logo.delete');

    Route::delete('/messages/{message}', [AdminController::class, 'deleteMessage'])->name('messages.delete');
});