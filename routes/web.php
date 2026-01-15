<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\ReturPenjualanController;
use App\Http\Controllers\ReturPembelianController;
use App\Http\Controllers\LaporanPembelianController;
use App\Http\Controllers\LaporanPenjualanController;
use App\Http\Controllers\LaporanLabaRugiController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Halaman login (terpisah dari dashboard)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard (hanya untuk user yang sudah login)
Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])
    ->name('dashboard')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::resource('supplier', SupplierController::class);
});

Route::middleware('auth')->group(function () {
    Route::resource('pelanggan', PelangganController::class);
});

Route::middleware('auth')->group(function () {
    Route::resource('kategori', KategoriController::class);
});

Route::middleware('auth')->group(function () {
    Route::resource('unit', UnitController::class);
});

Route::middleware('auth')->group(function () {
    Route::resource('barang', BarangController::class);
});

Route::middleware('auth')->group(function () {
    Route::resource('pembelian', PembelianController::class)->only(['index','create','store','show','destroy']);
});

Route::middleware('auth')->group(function () {
    // Resource utama
    Route::resource('penjualan', PenjualanController::class);
    // Tambahan custom route
    Route::get('penjualan/get-barang/{id}', [PenjualanController::class, 'getBarang'])
        ->name('penjualan.getBarang');
    Route::get('penjualan/{penjualan}/nota', [PenjualanController::class, 'nota'])
        ->name('penjualan.nota');
    Route::get('penjualan/{penjualan}/preview', [PenjualanController::class, 'preview'])
        ->name('penjualan.preview');
});


Route::middleware('auth')->group(function () {

    // Resource routes untuk retur-penjualan
    Route::resource('retur-penjualan', ReturPenjualanController::class)
     ->parameters(['retur-penjualan' => 'retur']);


    // Custom route: tandai retur selesai
    // Gunakan parameter {retur_penjualan} agar konsisten dengan resource parameter
    Route::post(
        'retur-penjualan/{retur_penjualan}/selesai',
        [ReturPenjualanController::class, 'selesai']
    )->name('retur-penjualan.selesai');

    // (Opsional) ambil data penjualan untuk AJAX jika diperlukan
    Route::get(
        'retur-penjualan/penjualan/{id}',
        [ReturPenjualanController::class, 'getPenjualan']
    )->name('retur-penjualan.get-penjualan');
});


Route::middleware('auth')->group(function () {

    Route::resource('retur-pembelian', ReturPembelianController::class);

    Route::post(
        'retur-pembelian/{retur}/barang-pengganti',
        [ReturPembelianController::class, 'barangPengganti']
    )->name('retur-pembelian.pengganti');

    Route::get(
        'retur-pembelian/pembelian/{id}',
        [ReturPembelianController::class, 'getPembelian']
    );
});

Route::get('laporan/pembelian', [LaporanPembelianController::class, 'index'])->name('laporan.pembelian.index');
Route::get('laporan/pembelian/pdf', [LaporanPembelianController::class, 'exportPdf'])->name('laporan.pembelian.pdf');
Route::get('laporan/pembelian/preview', [LaporanPembelianController::class, 'previewPdf'])->name('laporan.pembelian.preview');

Route::get('laporan/penjualan', [LaporanPenjualanController::class, 'index'])->name('laporan.penjualan.index');
Route::get('laporan/penjualan/pdf', [LaporanPenjualanController::class, 'exportPdf'])->name('laporan.penjualan.pdf');
Route::get('laporan/penjualan/preview', [LaporanPenjualanController::class, 'preview'])->name('laporan.penjualan.preview');

Route::get('laporan/laba-rugi', [LaporanLabaRugiController::class, 'index'])->name('laporan.laba-rugi.index');
Route::get('laporan/laba-rugi/pdf', [LaporanLabaRugiController::class, 'pdf'])->name('laporan.laba-rugi.pdf');

// Route::middleware(['auth', 'can:manage-users'])->group(function () {
//     Route::resource('users', UserController::class);
// });
// hanya pemilik boleh kelola user lain
Route::middleware(['auth', 'can:manage-users'])->group(function () {
    Route::get('users', [UserController::class, 'index'])->name('users.index');
    Route::get('users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('users', [UserController::class, 'store'])->name('users.store');
    Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
});

// semua user boleh edit dirinya sendiri
Route::middleware('auth')->group(function () {
    Route::get('users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('users/{user}', [UserController::class, 'update'])->name('users.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});