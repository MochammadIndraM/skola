<?php

use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\AkademikController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Auth Routes (guest only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

// Protected Routes (auth required)
Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return view('dashboard.index');
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // User Management (CRUD)
    Route::prefix('users')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('users.index');
        Route::get('/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/', [UserController::class, 'store'])->name('users.store');
        Route::get('/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });

    // Kelas Management (CRUD)
    Route::prefix('kelas')->group(function () {
        Route::get('/', [KelasController::class, 'index'])->name('kelas.index');
        Route::get('/create', [KelasController::class, 'create'])->name('kelas.create');
        Route::post('/', [KelasController::class, 'store'])->name('kelas.store');
        Route::get('/{kela}/edit', [KelasController::class, 'edit'])->name('kelas.edit');
        Route::put('/{kela}', [KelasController::class, 'update'])->name('kelas.update');
        Route::delete('/{kela}', [KelasController::class, 'destroy'])->name('kelas.destroy');
    });

    // Mata Pelajaran Management (CRUD)
    Route::prefix('mapel')->group(function () {
        Route::get('/', [MataPelajaranController::class, 'index'])->name('mapel.index');
        Route::get('/create', [MataPelajaranController::class, 'create'])->name('mapel.create');
        Route::post('/', [MataPelajaranController::class, 'store'])->name('mapel.store');
        Route::get('/{mapel}/edit', [MataPelajaranController::class, 'edit'])->name('mapel.edit');
        Route::put('/{mapel}', [MataPelajaranController::class, 'update'])->name('mapel.update');
        Route::delete('/{mapel}', [MataPelajaranController::class, 'destroy'])->name('mapel.destroy');
    });

    // Akademik - Student Features
    Route::prefix('akademik')->group(function () {
        Route::get('/jadwal', [AkademikController::class, 'jadwal'])->name('akademik.jadwal');
    });

    // Absensi
    Route::prefix('absensi')->group(function () {
        Route::get('/', [AbsensiController::class, 'index'])->name('absensi.index');
        Route::get('/input', [AbsensiController::class, 'create'])->name('absensi.create');
        Route::post('/input', [AbsensiController::class, 'store'])->name('absensi.store');
        Route::get('/rekap', [AbsensiController::class, 'rekap'])->name('absensi.rekap');
    });
});

