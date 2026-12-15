<?php
use App\\Http\\Controllers\\Admin\\AdController;
use App\\Http\\Controllers\\Admin\\DashboardController;
use App\\Http\\Controllers\\Auth\\LoginController;
use Illuminate\\Support\\Facades\\Route;
Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:login');
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::get('/adverts', [AdController::class, 'index'])->name('adverts.index');
    Route::post('/adverts/{advert}/publish', [AdController::class, 'publish'])->name('adverts.publish');
    Route::post('/adverts/{advert}/reject', [AdController::class, 'reject'])->name('adverts.reject');
    Route::get('/adverts/export', [AdController::class, 'export'])->name('adverts.export');
});