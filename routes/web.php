<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SuratMasukController;
use App\Http\Controllers\SuratKeluarController;
use App\Http\Controllers\DisposisiController;
use App\Http\Controllers\KategoriSuratController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Auth routes
Route::get('/', fn() => redirect()->route('login'));
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Surat Masuk
    Route::resource('surat_masuk', SuratMasukController::class);

    // Surat Keluar
    Route::resource('surat_keluar', SuratKeluarController::class);

    // Disposisi
    Route::resource('disposisi', DisposisiController::class);

    // Kategori Surat
    Route::get('/kategori', [KategoriSuratController::class, 'index'])->name('kategori.index');
    Route::post('/kategori', [KategoriSuratController::class, 'store'])->name('kategori.store');
    Route::put('/kategori/{kategori}', [KategoriSuratController::class, 'update'])->name('kategori.update');
    Route::delete('/kategori/{kategori}', [KategoriSuratController::class, 'destroy'])->name('kategori.destroy');

    // Pengaturan - Users
    Route::get('/pengaturan', fn() => redirect()->route('pengaturan.users'))->name('pengaturan');
    Route::get('/pengaturan/users', [UserController::class, 'index'])->name('pengaturan.users');
    Route::post('/pengaturan/users', [UserController::class, 'store'])->name('pengaturan.users.store');
    Route::put('/pengaturan/users/{user}', [UserController::class, 'update'])->name('pengaturan.users.update');
    Route::delete('/pengaturan/users/{user}', [UserController::class, 'destroy'])->name('pengaturan.users.destroy');
});
