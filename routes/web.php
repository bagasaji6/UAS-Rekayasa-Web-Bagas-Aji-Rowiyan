<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KoleksiController;
use App\Http\Controllers\StorageController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::get('/', [KoleksiController::class, 'home'])->name('home');
Route::get('/koleksi/{koleksi}', [KoleksiController::class, 'publicShow'])->name('koleksi.show');
Route::get('/media/{path}', StorageController::class)
    ->where('path', '.*')
    ->name('media.file');

Route::middleware('auth')->group(function () {
    Route::prefix('admin')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/koleksi/export-pdf', [KoleksiController::class, 'exportPdf'])->name('koleksi.export-pdf');
        Route::resource('koleksi', KoleksiController::class)->except(['show']);
    });
});
