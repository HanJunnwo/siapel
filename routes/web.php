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
    Route::get('/login',               [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',              [AuthController::class, 'login']);
    Route::get('/register',            [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register/send-otp',  [AuthController::class, 'sendOtp'])->name('register.send-otp');
    Route::post('/register/pegawai',       [AuthController::class, 'registerPegawai'])->name('register.pegawai');
    Route::post('/register/pemagang',      [AuthController::class, 'registerPemagang'])->name('register.pemagang');
    Route::post('/register/ahli-bidang',   [AuthController::class, 'registerAhliBidang'])->name('register.ahli-bidang');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ─── User Routes ──────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard',          [UserController::class, 'dashboard'])->name('dashboard');
    Route::get('/presensi',           [UserController::class, 'presensi'])->name('presensi');
    Route::get('/agenda',             [UserController::class, 'agenda'])->name('agenda');
    Route::get('/riwayat',            [UserController::class, 'riwayat'])->name('riwayat');
    Route::get('/profil',             [UserController::class, 'profil'])->name('profil');
    Route::put('/profil',             [UserController::class, 'updateProfil'])->name('profil.update');
    Route::post('/face/register',     [UserController::class, 'registerFace'])->name('face.register');
    Route::post('/absen',             [AttendanceController::class, 'store'])->name('absen');
    Route::get('/absen/riwayat',      [AttendanceController::class, 'riwayat'])->name('absen.riwayat');
});

// ─── Admin Routes ─────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:admin', 'cleanup.interns'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard',          [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/rekap',              [AdminController::class, 'rekap'])->name('rekap');
    Route::get('/rekap/pemagang/{id}', [AdminController::class, 'pemagangDetail'])->name('rekap.pemagang-detail');
    Route::get('/rekap/user-detail/{id}', [AdminController::class, 'rekapUserDetail'])->name('rekap.user-detail');
    Route::get('/rekap/export',       [AdminController::class, 'exportRekap'])->name('rekap.export');
    Route::get('/rekap/apel/export',  [AdminController::class, 'exportApelRekap'])->name('rekap.apel.export');
    Route::delete('/rekap/{id}',      [AdminController::class, 'deleteAttendance'])->name('rekap.delete');

    // Unified Personel Management (ASN, Pemagang, Ahli Bidang)
    Route::get('/personel',           [AdminController::class, 'personel'])->name('personel');
    Route::post('/personel',          [AdminController::class, 'storePersonel'])->name('personel.store');
    Route::put('/personel/{id}',      [AdminController::class, 'updatePersonel'])->name('personel.update');
    Route::delete('/personel/{id}',   [AdminController::class, 'deletePersonel'])->name('personel.delete');

    Route::get('/pemagang',           [AdminController::class, 'pemagang'])->name('pemagang');
    Route::delete('/pemagang/{id}',   [AdminController::class, 'deletePemagang'])->name('pemagang.delete');

    Route::get('/pegawai',            [AdminController::class, 'pegawai'])->name('pegawai');
    Route::delete('/pegawai/{id}',    [AdminController::class, 'deletePegawai'])->name('pegawai.delete');
    Route::post('/users/{id}/reset-face', [AdminController::class, 'resetFace'])->name('users.reset-face');

    Route::get('/pengaturan',         [AdminController::class, 'pengaturan'])->name('pengaturan');
    Route::post('/pengaturan',        [AdminController::class, 'updatePengaturan'])->name('pengaturan.update');

    // Kalender Hari Penting – CRUD & Monitoring Peserta
    Route::get('/hari-penting',           [ImportantDayController::class, 'index'])->name('hari-penting.index');
    Route::post('/hari-penting/generate-official', [ImportantDayController::class, 'generateOfficialCeremonies'])->name('hari-penting.generate-official');
    Route::get('/hari-penting/create',    [ImportantDayController::class, 'create'])->name('hari-penting.create');
    Route::post('/hari-penting',          [ImportantDayController::class, 'store'])->name('hari-penting.store');
    Route::post('/hari-penting/{id}/send-reminder', [ImportantDayController::class, 'sendReminder'])->name('hari-penting.send-reminder');
    Route::get('/hari-penting/{id}',      [ImportantDayController::class, 'show'])->name('hari-penting.show');
    Route::get('/hari-penting/{id}/edit', [ImportantDayController::class, 'edit'])->name('hari-penting.edit');
    Route::put('/hari-penting/{id}',      [ImportantDayController::class, 'update'])->name('hari-penting.update');
    Route::delete('/hari-penting/{id}',   [ImportantDayController::class, 'destroy'])->name('hari-penting.destroy');
});

// ─── Storage Fallback Route (Windows / Cloudflare Tunnel / Local Junction Support) ───
Route::get('/storage/{path}', function ($path) {
    $fullPath = storage_path('app/public/' . $path);
    if (!file_exists($fullPath)) {
        abort(404);
    }
    $mime = mime_content_type($fullPath) ?: 'image/webp';
    return response()->file($fullPath, [
        'Content-Type'  => $mime,
        'Cache-Control' => 'no-cache, private',
    ]);
})->where('path', '.*');
