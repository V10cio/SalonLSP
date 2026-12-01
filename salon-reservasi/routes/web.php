<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StatusPendaftaranController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Pelanggan\PembayaranController;
use App\Http\Controllers\Pelanggan\PengumumanController;
use App\Http\Controllers\Pelanggan\ReservasiController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\Admin;
use App\Models\Perawatan;
use App\Models\Pengumuman;
use App\Http\Controllers\Pelanggan\DashboardController as PelangganDashboardController;

Route::get('/', function () {
    return view('welcome', [
        'perawatan' => Perawatan::orderBy('nama')->get(),
        'pengumuman' => Pengumuman::latest()->take(3)->get(),
    ]);
});

Route::get('/status-pendaftaran', [StatusPendaftaranController::class, 'index'])
    ->name('status-pendaftaran');

Route::middleware('auth')->group(function () {
    // Redirect sesuai role setelah login
    Route::get('/dashboard', function () {
        session()->reflash();

        return auth()->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('pelanggan.dashboard');
    })->name('dashboard');
    Route::get('/notifikasi/feed', [NotifikasiController::class, 'feed'])->name('notifikasi.feed');
    Route::post('/notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])->name('notifikasi.baca-semua');
    Route::get('/notifikasi/{notifikasi}', [NotifikasiController::class, 'buka'])->whereNumber('notifikasi')->name('notifikasi.buka');

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::get('/akun', [Admin\AkunController::class, 'index'])->name('akun.index');
        Route::patch('/akun/{user}', [Admin\AkunController::class, 'update'])->name('akun.update');

        Route::get('/reservasi', [Admin\ReservasiController::class, 'index'])->name('reservasi.index');
        Route::patch('/reservasi/{reservasi}', [Admin\ReservasiController::class, 'update'])->name('reservasi.update');

        Route::get('/pembayaran', [Admin\PembayaranController::class, 'index'])->name('pembayaran.index');
        Route::patch('/pembayaran/{pembayaran}', [Admin\PembayaranController::class, 'update'])->name('pembayaran.update');

        Route::resource('pengumuman', Admin\PengumumanController::class)
            ->except('show')
            ->parameters(['pengumuman' => 'pengumuman']);
        Route::get('/notifikasi', [Admin\DashboardController::class, 'notifikasi'])->name('notifikasi');
    });

    Route::middleware('role:pelanggan')->prefix('pelanggan')->name('pelanggan.')->group(function () {
        Route::get('/dashboard', [PelangganDashboardController::class, 'index'])->name('dashboard');

        Route::get('/reservasi', [ReservasiController::class, 'index'])->name('reservasi.index');
        Route::get('/reservasi/buat', [ReservasiController::class, 'create'])->name('reservasi.create');
        Route::post('/reservasi', [ReservasiController::class, 'store'])->name('reservasi.store');

        Route::get('/reservasi/{reservasi}/pembayaran', [PembayaranController::class, 'create'])->name('pembayaran.create');
        Route::post('/reservasi/{reservasi}/pembayaran', [PembayaranController::class, 'store'])->name('pembayaran.store');

        Route::get('/pengumuman', [PengumumanController::class, 'index'])->name('pengumuman.index');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
