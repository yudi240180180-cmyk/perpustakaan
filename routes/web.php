<?php

use App\Http\Controllers\BukuController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;
use App\Http\Controllers\Anggota\DashboardController as AnggotaDashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\PengembalianController;    
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Anggota\KatalogController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Forgot Password Routes (tidak perlu auth)
Route::get('/forgot-password', [ForgotPasswordController::class, 'create'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'store'])->name('password.store');
Route::get('/reset-password/{token?}', [ForgotPasswordController::class, 'reset'])->name('password.reset');
Route::post('/reset-password', [ForgotPasswordController::class, 'update'])->name('password.update');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    });

    Route::middleware(['auth', 'role:petugas'])->prefix('petugas')->group(function () {
        Route::get('/dashboard', [PetugasDashboardController::class, 'index'])->name('petugas.dashboard');
    });

    // Grup Anggota
    Route::middleware(['auth', 'role:anggota'])->prefix('anggota')->group(function () {
        Route::get('/dashboard', [AnggotaDashboardController::class, 'index'])->name('anggota.dashboard');
        Route::get('/katalog', [KatalogController::class, 'index'])->name('anggota.katalog');
        
        // 👈 UBAH DI SINI: URL diubah menjadi /anggota/peminjaman agar jalurnya unik dan tidak tabrakan
        Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
    });

    Route::middleware(['auth', 'role:admin'])->group(function () {
        Route::resource('user', UserController::class);
    });

    Route::middleware(['auth', 'role:admin,petugas'])->group(function () {
        Route::resource('buku', BukuController::class);
        Route::resource('anggota', AnggotaController::class)->parameters(['anggota' => 'anggota']);
        
        // Kembalikan ke setingan awal yang aman untuk admin/petugas
        Route::resource('peminjaman', PeminjamanController::class)->only(['index', 'create', 'store', 'show']);
        
        // Routes untuk approval dan rejection peminjaman
        Route::post('/peminjaman/{peminjaman}/approve', [PeminjamanController::class, 'approve'])->name('peminjaman.approve');
        Route::post('/peminjaman/{peminjaman}/reject', [PeminjamanController::class, 'reject'])->name('peminjaman.reject');
        
        Route::resource('pengembalian', PengembalianController::class)->only(['index', 'create', 'store', 'show']);

        Route::prefix('laporan')->name('laporan.')->group(function () {
            Route::get('/', [LaporanController::class, 'index'])->name('index');
            Route::get('/buku', [LaporanController::class, 'buku'])->name('buku');
            Route::get('/buku/pdf', [LaporanController::class, 'bukuPdf'])->name('buku.pdf');
            Route::get('/anggota', [LaporanController::class, 'anggota'])->name('anggota');
            Route::get('/anggota/pdf', [LaporanController::class, 'anggotaPdf'])->name('anggota.pdf');
            Route::get('/peminjaman', [LaporanController::class, 'peminjaman'])->name('peminjaman');
            Route::get('/peminjaman/pdf', [LaporanController::class, 'peminjamanPdf'])->name('peminjaman.pdf');
            Route::get('/pengembalian', [LaporanController::class, 'pengembalian'])->name('pengembalian');
            Route::get('/pengembalian/pdf', [LaporanController::class, 'pengembalianPdf'])->name('pengembalian.pdf');
        });
    });
});

require __DIR__.'/auth.php';