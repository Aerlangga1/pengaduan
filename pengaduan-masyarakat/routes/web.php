<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\KomentarController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\TanggapanController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Berita Routes
Route::middleware('auth')->group(function () {
    Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
    
    Route::middleware('role:admin,petugas')->group(function () {
        Route::get('/berita/create', [BeritaController::class, 'create'])->name('berita.create');
        Route::post('/berita', [BeritaController::class, 'store'])->name('berita.store');
        Route::get('/berita/{berita}/edit', [BeritaController::class, 'edit'])->name('berita.edit');
        Route::put('/berita/{berita}', [BeritaController::class, 'update'])->name('berita.update');
        Route::delete('/berita/{berita}', [BeritaController::class, 'destroy'])->name('berita.destroy');
    });
    
    Route::get('/berita/{berita}', [BeritaController::class, 'show'])->name('berita.show');
    Route::post('/berita/{berita}/komentar', [KomentarController::class, 'store'])->name('komentar.store');
    Route::post('/komentar/{komentar}/vote', [KomentarController::class, 'vote'])->name('komentar.vote');
    Route::delete('/komentar/{komentar}', [KomentarController::class, 'destroy'])->name('komentar.destroy');
});

// Pengaduan Routes
Route::middleware('auth')->group(function () {
    Route::get('/pengaduan', [PengaduanController::class, 'index'])->name('pengaduan.index');

    Route::middleware('role:masyarakat')->group(function () {
        Route::get('/pengaduan/create', [PengaduanController::class, 'create'])->name('pengaduan.create');
        Route::post('/pengaduan', [PengaduanController::class, 'store'])->name('pengaduan.store');
    });
    
    Route::get('/pengaduan/{pengaduan}', [PengaduanController::class, 'show'])->name('pengaduan.show');
});

// Admin Routes
Route::middleware(['auth', 'role:admin,petugas'])->prefix('admin')->group(function () {
    Route::get('/pengaduan/{pengaduan}', [TanggapanController::class, 'show'])->name('admin.pengaduan.show');
    Route::post('/pengaduan/{pengaduan}', [TanggapanController::class, 'store'])->name('admin.pengaduan.store');
    Route::get('/pengaduan/{pengaduan}/download', [TanggapanController::class, 'downloadFoto'])->name('admin.pengaduan.download');
    
    // Admin Berita Management
    Route::get('/berita', [BeritaController::class, 'index'])->name('admin.berita.index');
});

// Admin User Management (Only for Admin)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::resource('users', UserController::class)->names([
        'index' => 'admin.users.index',
        'create' => 'admin.users.create',
        'store' => 'admin.users.store',
        'show' => 'admin.users.show',
        'edit' => 'admin.users.edit',
        'update' => 'admin.users.update',
        'destroy' => 'admin.users.destroy',
    ]);
});

require __DIR__.'/auth.php';
