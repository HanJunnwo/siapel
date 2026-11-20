<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ImportantDayController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ─── Root Redirect ────────────────────────────────────────────────────────────
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('user.dashboard');
    }
    return redirect()->route('login');
});

// ─── Auth Routes ──────────────────────────────────────────────────────────────
Route::middleware(['guest', 'cleanup.interns'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register/pegawai', [AuthController::class, 'registerPegawai'])->name('register.pegawai');
    Route::post('/register/pemagang', [AuthController::class, 'registerPemagang'])->name('register.pemagang');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ─── User Routes ──────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
    Route::post('/absen', [AttendanceController::class, 'store'])->name('absen.store');
    Route::get('/riwayat', [AttendanceController::class, 'riwayat'])->name('riwayat');
});

// ─── Admin Routes ─────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:admin', 'cleanup.interns'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Hari Penting
    Route::resource('/hari-penting', ImportantDayController::class)->names([
        'index'   => 'hari-penting.index',
        'create'  => 'hari-penting.create',
        'store'   => 'hari-penting.store',
        'show'    => 'hari-penting.show',
        'edit'    => 'hari-penting.edit',
        'update'  => 'hari-penting.update',
        'destroy' => 'hari-penting.destroy',
    ]);

    // Pemagang
    Route::get('/pemagang', [AdminController::class, 'pemagang'])->name('pemagang');
    Route::delete('/pemagang/{user}', [AdminController::class, 'deletePemagang'])->name('pemagang.delete');

    // Pengaturan
    Route::get('/pengaturan', [AdminController::class, 'pengaturan'])->name('pengaturan');
    Route::post('/pengaturan', [AdminController::class, 'updatePengaturan'])->name('pengaturan.update');

    // Rekap Absensi
    Route::get('/rekap', [AdminController::class, 'rekap'])->name('rekap');
    Route::get('/rekap/export', [AdminController::class, 'exportRekap'])->name('rekap.export');
    Route::delete('/rekap/{attendance}', [AdminController::class, 'deleteAttendance'])->name('rekap.delete');
});
