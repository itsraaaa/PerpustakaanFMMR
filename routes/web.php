<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\RakController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\DetailPeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\DendaController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\LaporanController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {

    // Dashboard khusus admin dan petugas
    Route::middleware('role:admin,petugas')->group(function () {
        Route::get('/dashboard', function () {
            return view('dashboard');
        })->name('dashboard');
    });

    // Katalog buku untuk semua role
    Route::middleware('role:admin,petugas,anggota')->group(function () {
        Route::get('/buku', [BukuController::class, 'index'])
            ->name('buku.index');

        Route::get('/buku/{buku}', [BukuController::class, 'show'])
            ->whereNumber('buku')
            ->name('buku.show');
    });

    // Fitur admin dan petugas
    Route::middleware('role:admin,petugas')->group(function () {

        Route::resource('anggota', AnggotaController::class);

        Route::resource('kategori', KategoriController::class);

        Route::resource('rak', RakController::class);

        Route::resource('buku', BukuController::class)
            ->except(['index', 'show']);

        Route::resource('peminjaman', PeminjamanController::class);

        Route::resource('detail-peminjaman', DetailPeminjamanController::class);

        Route::resource('pengembalian', PengembalianController::class);

        Route::resource('denda', DendaController::class);

        Route::resource('kunjungan', KunjunganController::class);
    });

    // Monitoring dan laporan khusus admin
    Route::middleware('role:admin')->group(function () {

        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');

        Route::get('/laporan/pdf', [LaporanController::class, 'exportPdf'])
            ->name('laporan.pdf');

        Route::resource('pengaturan', PengaturanController::class);
    });

    // Profil semua pengguna
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';
