<?php

use App\Http\Controllers\LupaSandiController;
use App\Http\Controllers\PenggunaEmailController;
use App\Http\Controllers\AkunController;
use App\Http\Controllers\ArsipController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GambarUkurController;
use App\Http\Controllers\GuTerhapusController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\RekapController;
use App\Http\Middleware\CekAktif;
use Illuminate\Support\Facades\Route; 

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'form'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/lupa-sandi', [LupaSandiController::class, 'formPermintaan'])->name('password.request');
    Route::post('/lupa-sandi', [LupaSandiController::class, 'kirimTautan'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-sandi/{token}', [LupaSandiController::class, 'formReset'])->name('password.reset');
    Route::post('/reset-sandi', [LupaSandiController::class, 'simpan'])->middleware('throttle:5,1')->name('password.update');
});

Route::middleware(['auth', CekAktif::class])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Ubah kata sandi akun sendiri (semua peran)
    Route::put('/akun/sandi', [AkunController::class, 'ubahSandi'])->name('akun.sandi');

    // Pengelolaan pengguna (khusus admin)
    Route::middleware('peran:admin')->prefix('pengguna')->name('pengguna.')->group(function () {
        Route::get('/', [PenggunaController::class, 'index'])->name('index');
        Route::post('/', [PenggunaController::class, 'store'])->name('store');
        Route::put('/{pengguna}', [PenggunaController::class, 'update'])->name('update');
        Route::put('/{pengguna}/aktif', [PenggunaController::class, 'ubahAktif'])->name('aktif');
        Route::put('/{pengguna}/sandi', [PenggunaController::class, 'resetSandi'])->name('sandi');
        Route::put('/{user}/email', [PenggunaEmailController::class, 'update'])->name('email');
    });

    // GU yang sudah dihapus dan pemulihannya (khusus admin)
    Route::middleware('peran:admin')->group(function () {
        Route::get('/gu-terhapus', [GuTerhapusController::class, 'index'])->name('gu-terhapus.index');
        Route::put('/gu-terhapus/{id}/pulihkan', [GuTerhapusController::class, 'pulihkan'])->name('gu-terhapus.pulihkan');
    });

    // Data GU
    Route::get('/gu', [GambarUkurController::class, 'index'])->name('gu.index');
    Route::middleware('peran:admin,ukur')->group(function () {
        Route::get('/gu/create', [GambarUkurController::class, 'create'])->name('gu.create');
        Route::post('/gu', [GambarUkurController::class, 'store'])->name('gu.store');
        Route::post('/gu/{gu}/status', [GambarUkurController::class, 'ubahStatus'])->name('gu.status');
        Route::put('/gu/{gu}', [GambarUkurController::class, 'update'])->name('gu.update');
    });
    // Hapus GU: admin, petugas ukur, dan petugas arsip (pimpinan tidak boleh)
    Route::middleware('peran:admin,ukur,arsip')->group(function () {
        Route::delete('/gu/{gu}', [GambarUkurController::class, 'destroy'])->name('gu.destroy');
    });
    // Mundurkan status GU (koreksi, khusus admin)
    Route::middleware('peran:admin')->post('/gu/{gu}/mundur', [GambarUkurController::class, 'mundurkan'])->name('gu.mundur');
    Route::get('/gu/{gu}', [GambarUkurController::class, 'show'])->name('gu.show');

    // Scan dan arsip
    Route::get('/arsip', [ArsipController::class, 'index'])->name('arsip.index');
    Route::get('/arsip/{gu}/berkas', [ArsipController::class, 'berkas'])->name('arsip.berkas');
    Route::middleware('peran:admin,arsip')->group(function () {
        Route::post('/arsip/{gu}/scan', [ArsipController::class, 'scan'])->name('arsip.scan');
        Route::post('/arsip/{gu}/simpan', [ArsipController::class, 'simpan'])->name('arsip.simpan');
        Route::post('/arsip/{gu}/berkas', [ArsipController::class, 'unggah'])->name('arsip.unggah');
    });

    // Laporan
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export', [LaporanController::class, 'export'])->name('laporan.export');
    Route::get('/laporan/rekap', [RekapController::class, 'index'])->name('laporan.rekap');
    Route::get('/laporan/rekap/excel', [RekapController::class, 'excel'])->name('laporan.rekap.excel');
});