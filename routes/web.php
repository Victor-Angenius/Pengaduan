<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AspirasiController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InputAspirasiController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman publik
|--------------------------------------------------------------------------
*/
Route::get('/', [InputAspirasiController::class, 'welcome'])->name('welcome');
Route::get('/profil', [InputAspirasiController::class, 'profil'])->name('profil');
Route::get('/search', [InputAspirasiController::class, 'search'])->name('search');

Route::post('/inputaspirasi', [InputAspirasiController::class, 'store'])
    ->middleware('throttle:20,1')
    ->name('inputaspirasi.store');

/*
|--------------------------------------------------------------------------
| Autentikasi
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Area admin (wajib login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    Route::resource('siswa', SiswaController::class)->except(['show']);
    Route::resource('kategori', KategoriController::class)->except(['show']);

    Route::resource('inputaspirasi', InputAspirasiController::class)
        ->only(['index', 'show', 'edit', 'update', 'destroy']);

    Route::get('/inputaspirasi/{inputaspirasi}/tanggapan', [AspirasiController::class, 'show'])
        ->name('aspirasi.show');

    Route::resource('aspirasi', AspirasiController::class)
        ->only(['index', 'store', 'edit', 'update', 'destroy']);

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/cetak', [LaporanController::class, 'pdf'])->name('laporan.pdf');
});
