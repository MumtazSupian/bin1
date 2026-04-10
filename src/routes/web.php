<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\ProdukController;

// LANDING
Route::get('/', function () {
    return view('landing');
});

// LOGIN
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// ADMIN DAN PETUGAS 
Route::middleware(['role:admin,petugas'])->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // PRODUK
    Route::resource('produk', ProdukController::class);
    Route::post('produk/update-stok/{id}', [ProdukController::class, 'updateStok'])->name('produk.updateStok');

    // PEMBELIAN
    Route::get('/pembelian/export', [PembelianController::class, 'export'])->name('pembelian.export');
    Route::get('/pembelian', [PembelianController::class, 'index'])->name('pembelian.index');
    Route::get('/pembelian/create', [PembelianController::class, 'create'])->name('pembelian.create');
    Route::post('/pembelian/store', [PembelianController::class, 'store'])->name('pembelian.store');
    Route::get('/pembelian/proses/{id}', [PembelianController::class, 'proses'])->name('pembelian.proses');
    Route::post('/pembelian/bayar', [PembelianController::class, 'bayar'])->name('pembelian.bayar');
    Route::get('/pembelian/cek-member', [PembelianController::class, 'cekMember'])->name('pembelian.cekMember');
    Route::get('/pembelian/struk/{id}', [PembelianController::class, 'struk'])->name('pembelian.struk');
    Route::get('/pembelian/{id}', [PembelianController::class, 'show'])->name('pembelian.show');
});

// ADMIN 
Route::middleware(['role:admin'])->prefix('admin')->group(function () {

    Route::get('/user', [AdminController::class, 'index'])->name('admin.user.index');
    Route::get('/user/create', [AdminController::class, 'create'])->name('admin.user.create');
    Route::post('/user/store', [AdminController::class, 'store'])->name('admin.user.store');
    Route::get('/user/edit/{id}', [AdminController::class, 'edit'])->name('admin.user.edit');
    Route::put('/user/update/{id}', [AdminController::class, 'update'])->name('admin.user.update');
    Route::delete('/user/delete/{id}', [AdminController::class, 'destroy'])->name('admin.user.delete');
});