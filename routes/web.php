<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PencairanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LaporanHarianController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'prevent-back-history'])->group(function () {
    
    // 1. DASHBOARD UTAMA (Bisa diakses Admin & Pimpinan)
    // Controller akan menampilkan view yang sesuai role atau view umum
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // 2. KHUSUS ADMIN (STAF) -> Manajemen Data Pencairan (CRUD)
    // Pak Roni (Pimpinan) TIDAK BISA akses ini karena middleware-nya 'admin'
    Route::middleware(['admin'])->group(function () {
        Route::resource('pencairan', PencairanController::class);
    });

    // 3. KHUSUS PIMPINAN (PAK RONI) -> Approval Laporan
    // Admin biasa TIDAK BISA akses ini (kecuali Anda buka aksesnya di middleware)
    Route::middleware(['pimpinan'])->group(function () {
        Route::get('/admin/laporan', [LaporanHarianController::class, 'indexAdmin'])->name('admin.laporan.index');
        Route::put('/admin/laporan/{id}/status', [LaporanHarianController::class, 'updateStatus'])->name('admin.laporan.updateStatus');
    });

    // 4. KHUSUS AO (Account Officer)
    Route::get('/dashboard-ao', [DashboardController::class, 'aoDashboard'])->name('ao.dashboard');
    
    // Rute Laporan Harian AO
    Route::prefix('laporan')->name('laporan.')->group(function() {
        Route::get('/create', [LaporanHarianController::class, 'create'])->name('create');
        Route::post('/', [LaporanHarianController::class, 'store'])->name('store');
        Route::get('/riwayat', [LaporanHarianController::class, 'riwayat'])->name('riwayat');
    });

    // 5. PROFIL (Semua Role)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Rute Autentikasi (Login, Register, dll)
require __DIR__.'/auth.php';