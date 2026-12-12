<?php

// use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AntrianController as AdminAntrianController;
use App\Http\Controllers\Admin\DokterController;
use App\Http\Controllers\Admin\PasienController;
use App\Http\Controllers\Admin\PetugasController;
use App\Http\Controllers\Admin\PoliController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Pasien\AntrianController;
use App\Http\Controllers\Pasien\DashboardController;
use App\Http\Controllers\Petugas\AntrianController as PetugasAntrianController;
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;
use Illuminate\Support\Facades\Route;

// Halaman awal
Route::get('/', function () {
    return redirect()->route('login');
});

// Autentikasi untuk pengunjung
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Dashboard admin
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        // CRUD Poli
        Route::resource('poli', PoliController::class)
            ->except(['show']);

        // Status Poli
        Route::patch('/poli/{poli}/status', [PoliController::class, 'toggleStatus'])
            ->name('poli.status');

        // CRUD Dokter
        Route::resource('dokter', DokterController::class)
            ->except(['show']);

        Route::patch('/dokter/{dokter}/status', [
            DokterController::class,
            'toggleStatus',
        ])->name('dokter.status');

        // CRUD PETUGAS
        Route::resource('petugas', PetugasController::class)
            ->parameters(['petugas' => 'petuga'])
            ->except(['show', 'destroy']);

        Route::patch('/petugas/{petuga}/status', [
            PetugasController::class,
            'toggleStatus',
        ])->name('petugas.status');

        Route::get('/antrian', [AdminAntrianController::class, 'index'])
            ->name('antrian.index');

        // Data Pasien
        Route::get('/pasien', [PasienController::class, 'index'])
            ->name('pasien.index');

        Route::get('/pasien/{pasien}', [PasienController::class, 'show'])
            ->name('pasien.show');
    });

Route::middleware(['auth', 'role:petugas'])
    ->prefix('petugas')
    ->name('petugas.')
    ->group(function () {

        Route::get('/dashboard', [PetugasDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/antrian', [PetugasAntrianController::class, 'index'])
            ->name('antrian.index');

    });

// Dashboard pasien
Route::middleware(['auth', 'role:pasien'])
    ->prefix('pasien')
    ->name('pasien.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/antrean', [AntrianController::class, 'index'])
            ->name('antrian.index');

        Route::post('/antrean/{poli}', [AntrianController::class, 'store'])
            ->name('antrian.store');

        Route::get('/antrean/riwayat', [AntrianController::class, 'riwayat'])
            ->name('antrian.riwayat');

        Route::get('/antrean/detail/{antrian}', [AntrianController::class, 'show'])
            ->name('antrian.show');

    });
