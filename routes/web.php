<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Dashboard Route
// Hapus route closure dan gunakan controller saja
Route::get('/dashboard', [DashboardController::class, 'index'])
     ->middleware(['auth', 'verified'])
     ->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Transaksi Routes
    Route::prefix('transaksi')->group(function () {
        Route::resource('pengeluaran', \App\Http\Controllers\PengeluaranController::class);
        Route::resource('stok', StokController::class);
    });

    // Pesanan Routes
    Route::prefix('pesanan')->group(function() {
        Route::resource('pesanan', PesananController::class)->only(['index', 'create', 'store']);
        Route::get('/pesanan/{id}/struk', [PesananController::class, 'struk'])->name('pesanan.struk');
        Route::get('/{id}/detail', [PesananController::class, 'detail'])->name('pesanan.detail');
    });

    // Supplier Routes
    Route::prefix('supplier')->group(function () {
        Route::get('/', [SupplierController::class, 'index'])->name('supplier.index');
        Route::get('/create', [SupplierController::class, 'create'])->name('supplier.create');
        Route::post('/', [SupplierController::class, 'store'])->name('supplier.store');
        Route::get('/{supplier}/edit', [SupplierController::class, 'edit'])->name('supplier.edit');
        Route::put('/{supplier}', [SupplierController::class, 'update'])->name('supplier.update');
        Route::delete('/{supplier}', [SupplierController::class, 'destroy'])->name('supplier.destroy');
    });

    // Produk Routes
    Route::resource('produk', ProdukController::class);

    // Kategori Routes
    Route::resource('kategori', KategoriController::class)->except(['show']);
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/pemesanan', [PesananController::class, 'laporanPemesanan'])->name('laporan.pemesanan');
        Route::get('/laporan/pemesanan/pdf', [PesananController::class, 'generatePDF'])->name('laporan.pemesanan.pdf');
        Route::get('/laporan/pengeluaran', [LaporanController::class, 'pengeluaran'])->name('laporan.pengeluaran');
        Route::get('/laporan/pengeluaran', [PengeluaranController::class, 'laporanPengeluaran'])->name('laporan.pengeluaran');
        Route::get('/laporan/pengeluaran/pdf', [PengeluaranController::class, 'laporanPengeluaranPDF'])->name('laporan.pengeluaran.pdf');
    });

    Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::resource('users', UserController::class)->except(['index', 'show']);
    });

    // Pindahkan route yang khusus kasir di sini jika ada
    Route::middleware(['auth', 'role:kasir'])->group(function () {
        // Route khusus kasir jika ada
    });

require __DIR__.'/auth.php';
