<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PengajuanController as AdminPengajuanController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SimulasiController;
use Illuminate\Support\Facades\Route;

// ── Landing ──────────────────────────────────────────────────────────
Route::get('/', [LandingController::class, 'index'])->name('landing');

// ── Auth ─────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',    [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login',   [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register',[RegisterController::class, 'register']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// ── Simulasi (public) ─────────────────────────────────────────────────
Route::get('/simulasi',         [SimulasiController::class, 'index'])->name('simulasi.index');
Route::post('/simulasi/hitung', [SimulasiController::class, 'hitung'])->name('simulasi.hitung');
Route::post('/simulasi/api',    [SimulasiController::class, 'hitungApi'])->name('simulasi.api');

// ── Authenticated User ────────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile',           [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit',      [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',         [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password',  [ProfileController::class, 'updatePassword'])->name('profile.update-password');

    // Pengajuan KPR
    Route::get('/pengajuan',                        [PengajuanController::class, 'index'])->name('pengajuan.index');
    Route::get('/pengajuan/buat',                   [PengajuanController::class, 'create'])->name('pengajuan.create');
    Route::post('/pengajuan',                       [PengajuanController::class, 'store'])->name('pengajuan.store');
    Route::get('/pengajuan/{pengajuan}',            [PengajuanController::class, 'show'])->name('pengajuan.show');
    Route::get('/pengajuan/{pengajuan}/pdf',        [PengajuanController::class, 'exportPdf'])->name('pengajuan.export-pdf');
});

// ── Admin ─────────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {

    // Dashboard
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Pengajuan
    Route::get('/pengajuan',                              [AdminPengajuanController::class, 'index'])->name('pengajuan.index');
    Route::get('/pengajuan/{pengajuan}',                  [AdminPengajuanController::class, 'show'])->name('pengajuan.show');
    Route::patch('/pengajuan/{pengajuan}/status',         [AdminPengajuanController::class, 'updateStatus'])->name('pengajuan.update-status');
    Route::get('/pengajuan/{pengajuan}/pdf',              [AdminPengajuanController::class, 'exportPdf'])->name('pengajuan.export-pdf');
    Route::delete('/pengajuan/{pengajuan}',               [AdminPengajuanController::class, 'destroy'])->name('pengajuan.destroy');

    // Users
    Route::get('/users',               [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}',        [AdminUserController::class, 'show'])->name('users.show');
    Route::get('/users/{user}/edit',   [AdminUserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}',        [AdminUserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}',     [AdminUserController::class, 'destroy'])->name('users.destroy');
});
