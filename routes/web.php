<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SaranaController as AdminSaranaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SaranaController;
use Illuminate\Support\Facades\Route;

// ---------- Publik (tanpa login) ----------
Route::get('/', [SaranaController::class, 'home'])->name('home');
Route::get('/sarana', [SaranaController::class, 'index'])->name('sarana.index');
Route::get('/sarana/{sarana}', [SaranaController::class, 'show'])->name('sarana.show');
Route::get('/tentang', [SaranaController::class, 'about'])->name('about');

// ---------- Auth ----------
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ---------- Admin (wajib login) ----------
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/sarana/laporan', [AdminSaranaController::class, 'laporan'])->name('sarana.laporan');
    Route::resource('sarana', AdminSaranaController::class);
});
