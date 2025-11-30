<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\GudangController;
use App\Http\Controllers\OperatorController;

// --- 1. HALAMAN LOGIN & LOGOUT ---
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {

    Route::get('/', function () {
        return redirect()->route('dashboard');
    });

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('master')->group(function () {
        // 1. Pengguna (Sudah ada sebelumnya)
        Route::get('/pengguna', [MasterDataController::class, 'pengguna'])->name('data-pengguna');
        Route::post('/pengguna', [MasterDataController::class, 'storePengguna'])->name('pengguna.store');
        Route::put('/pengguna/{id}', [MasterDataController::class, 'updatePengguna'])->name('pengguna.update');
        Route::delete('/pengguna/{id}', [MasterDataController::class, 'destroyPengguna'])->name('pengguna.destroy');

        // 2. Bahan Baku (Sudah ada sebelumnya)
        Route::get('/bahan-baku', [MasterDataController::class, 'bahanBaku'])->name('data-bahan-baku');
        Route::post('/bahan-baku', [MasterDataController::class, 'storeBahanBaku'])->name('bahan-baku.store');
        Route::put('/bahan-baku/{id}', [MasterDataController::class, 'updateBahanBaku'])->name('bahan-baku.update');
        Route::delete('/bahan-baku/{id}', [MasterDataController::class, 'destroyBahanBaku'])->name('bahan-baku.destroy');

        // 3. Produk Jadi (BARU)
        Route::get('/produk-jadi', [MasterDataController::class, 'produkJadi'])->name('data-produk-jadi');
        Route::post('/produk-jadi', [MasterDataController::class, 'storeProduk'])->name('produk.store');
        Route::put('/produk-jadi/{id}', [MasterDataController::class, 'updateProduk'])->name('produk.update');
        Route::delete('/produk-jadi/{id}', [MasterDataController::class, 'destroyProduk'])->name('produk.destroy');

        // 4. Supplier (BARU)
        Route::get('/supplier', [MasterDataController::class, 'supplier'])->name('data-supplier');
        Route::post('/supplier', [MasterDataController::class, 'storeSupplier'])->name('supplier.store');
        Route::put('/supplier/{id}', [MasterDataController::class, 'updateSupplier'])->name('supplier.update');
        Route::delete('/supplier/{id}', [MasterDataController::class, 'destroySupplier'])->name('supplier.destroy');
    });

    // Laporan (Read Only)
    Route::prefix('laporan')->group(function () {
        Route::get('/stok', [ReportController::class, 'stok'])->name('laporan-stok');
        Route::get('/produksi', [ReportController::class, 'produksi'])->name('laporan-produksi');
        Route::get('/penggunaan', [ReportController::class, 'penggunaan'])->name('laporan-penggunaan-bahan-baku');
    });



    // Group Route untuk Manajer
    Route::prefix('manajer')->group(function () {
        Route::get('/dashboard', [ManagerController::class, 'dashboard'])->name('manager.dashboard');
        Route::get('/jadwal', [ManagerController::class, 'jadwal'])->name('manager.jadwal');
        Route::post('/jadwal', [ManagerController::class, 'storeJadwal'])->name('manager.jadwal.store');
        Route::get('/ketersediaan', [ManagerController::class, 'ketersediaan'])->name('manager.ketersediaan');
        Route::get('/laporan-hasil', [ManagerController::class, 'laporanHasil'])->name('manager.laporan-hasil');
        Route::get('/laporan-efisiensi', [ManagerController::class, 'laporanEfisiensi'])->name('manager.laporan-efisiensi');
    });

    // --- ROLE: GUDANG (Placeholder Sederhana) ---
    Route::prefix('gudang')->middleware(['auth'])->group(function () { // Tambahkan middleware auth jika perlu
        Route::get('/dashboard', [GudangController::class, 'dashboard'])->name('gudang.dashboard');
        Route::get('/bahan-baku', [GudangController::class, 'bahanBaku'])->name('gudang.bahan-baku');
        
        // Penerimaan
        Route::get('/penerimaan', [GudangController::class, 'penerimaan'])->name('gudang.penerimaan');
        Route::post('/penerimaan', [GudangController::class, 'storePenerimaan'])->name('gudang.penerimaan.store');
        
        // Pengeluaran
        Route::get('/pengeluaran', [GudangController::class, 'pengeluaran'])->name('gudang.pengeluaran');
        Route::post('/pengeluaran', [GudangController::class, 'storePengeluaran'])->name('gudang.pengeluaran.store');
    });


        // --- ROLE: OPERATOR (Placeholder Sederhana) ---
    Route::prefix('operator')->middleware(['auth'])->group(function () {
        Route::get('/dashboard', [OperatorController::class, 'dashboard'])->name('operator.dashboard');
        
        // Input Hasil
        Route::get('/input-hasil', [OperatorController::class, 'inputHasil'])->name('operator.input-hasil');
        Route::post('/input-hasil', [OperatorController::class, 'storeHasil'])->name('operator.input-hasil.store');
        
        // Lapor Masalah
        Route::get('/lapor-masalah', [OperatorController::class, 'laporMasalah'])->name('operator.lapor-masalah');
        Route::post('/lapor-masalah', [OperatorController::class, 'storeMasalah'])->name('operator.lapor-masalah.store');
    });
});

// Route darurat untuk logout paksa via URL
Route::get('/force-logout', function () {
    Auth::logout();
    Session::flush();
    return redirect('/login');
});