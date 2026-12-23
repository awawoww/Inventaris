<?php

use App\Http\Controllers\AdminSistemController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\PenggunaDashboardController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\SarprasDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BerandaController::class, 'index'])->name('beranda');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', function () {
        return redirect()->route('beranda', ['login' => 1]);
    })->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/quick-login', [AuthController::class, 'quickLogin'])->name('login.quick');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->prefix('profil')->name('profil.')->group(function (): void {
    Route::get('/', [ProfilController::class, 'show'])->name('show');
    Route::put('/', [ProfilController::class, 'update'])->name('update');
    Route::put('/password', [ProfilController::class, 'updatePassword'])->name('password');
});

Route::middleware(['auth', 'role:siswa,guru'])->prefix('pengguna')->name('pengguna.')->group(function (): void {
    Route::get('/', [PenggunaDashboardController::class, 'index'])->name('dashboard');
    Route::get('/denah', [PenggunaDashboardController::class, 'denah'])->name('denah');
    Route::get('/aset', [PenggunaDashboardController::class, 'aset'])->name('aset');
    Route::get('/buat-laporan', [PenggunaDashboardController::class, 'createLaporan'])->name('buat-laporan');
    Route::get('/laporan', [PenggunaDashboardController::class, 'laporan'])->name('laporan');
    Route::get('/notifikasi', [PenggunaDashboardController::class, 'notifikasi'])->name('notifikasi');

    Route::post('/laporan', [PenggunaDashboardController::class, 'storeLaporan'])->name('laporan.store');
    Route::patch('/laporan/{laporan}/batalkan', [PenggunaDashboardController::class, 'batalkanLaporan'])->name('laporan.batalkan');
    Route::post('/notifikasi/baca', [PenggunaDashboardController::class, 'markNotificationsRead'])->name('notifikasi.read');
    Route::get('/notifikasi/poll', [PenggunaDashboardController::class, 'notificationsJson'])->name('notifikasi.poll');
});

Route::middleware(['auth', 'role:sarpras'])->prefix('sarpras')->name('sarpras.')->group(function (): void {
    Route::get('/', [SarprasDashboardController::class, 'index'])->name('dashboard');
    Route::get('/ruangan', [SarprasDashboardController::class, 'ruangan'])->name('ruangan');
    Route::get('/aset', [SarprasDashboardController::class, 'aset'])->name('aset');
    Route::get('/laporan', [SarprasDashboardController::class, 'laporan'])->name('laporan');
    Route::get('/notifikasi', [SarprasDashboardController::class, 'notifikasi'])->name('notifikasi');
    Route::get('/cetak-pdf', [SarprasDashboardController::class, 'cetakPdf'])->name('cetak-pdf');
    Route::get('/laporan-pdf', [SarprasDashboardController::class, 'exportPdf'])->name('laporan.pdf');

    Route::patch('/laporan/{laporan}', [SarprasDashboardController::class, 'updateLaporan'])->name('laporan.update');
    Route::patch('/ruangan/{ruangan}/kondisi', [SarprasDashboardController::class, 'updateKondisiRuangan'])->name('ruangan.kondisi');

    Route::post('/gedung', [SarprasDashboardController::class, 'storeGedung'])->name('gedung.store');
    Route::post('/ruangan', [SarprasDashboardController::class, 'storeRuangan'])->name('ruangan.store');
    Route::put('/ruangan/{ruangan}', [SarprasDashboardController::class, 'updateRuangan'])->name('ruangan.update');
    Route::delete('/ruangan/{ruangan}', [SarprasDashboardController::class, 'destroyRuangan'])->name('ruangan.destroy');

    Route::post('/kategori', [SarprasDashboardController::class, 'storeKategori'])->name('kategori.store');
    Route::post('/aset', [SarprasDashboardController::class, 'storeAsset'])->name('aset.store');
    Route::put('/aset/{asset}', [SarprasDashboardController::class, 'updateAsset'])->name('aset.update');
    Route::delete('/aset/{asset}', [SarprasDashboardController::class, 'destroyAsset'])->name('aset.destroy');
    Route::post('/notifikasi/baca', [SarprasDashboardController::class, 'markNotificationsRead'])->name('notifikasi.read');
});

Route::middleware(['auth', 'role:admin_sistem'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', [AdminSistemController::class, 'index'])->name('dashboard');
    Route::get('/pengguna', [AdminSistemController::class, 'pengguna'])->name('pengguna');
    Route::get('/notifikasi', [AdminSistemController::class, 'notifikasi'])->name('notifikasi');
    Route::get('/pengaturan', [AdminSistemController::class, 'pengaturan'])->name('pengaturan');

    Route::post('/pengguna', [AdminSistemController::class, 'storeUser'])->name('users.store');
    Route::post('/pengguna/import', [AdminSistemController::class, 'importUsers'])->name('users.import');
    Route::put('/pengguna/{user}', [AdminSistemController::class, 'updateUser'])->name('users.update');
    Route::patch('/pengguna/{user}/toggle', [AdminSistemController::class, 'toggleUserStatus'])->name('users.toggle');
    Route::patch('/pengguna/{user}/reset-password', [AdminSistemController::class, 'resetPassword'])->name('users.reset-password');
    Route::delete('/pengguna/{user}', [AdminSistemController::class, 'destroyUser'])->name('users.destroy');
    Route::put('/pengaturan', [AdminSistemController::class, 'updateSettings'])->name('settings.update');
    Route::post('/notifikasi/baca', [AdminSistemController::class, 'markNotificationsRead'])->name('notifikasi.read');
});
