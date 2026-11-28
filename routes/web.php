<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KategoriPcController;
use App\Http\Controllers\PCController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\AreaWarnetController;
use App\Http\Controllers\SesiController;
use App\Http\Controllers\PerpanjanganController;

// # ROUTE AUTENTIKASI
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.process');

// # ROUTE ADMIN
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard Admin
        Route::get('/', function () {
            return 'Halaman Admin NetSpace';
        })->name('home');

        // CRUD Kategori PC
        Route::resource('kategori-pc', KategoriPcController::class)
            ->except(['show'])
            ->parameters([
                'kategori-pc' => 'kategoriPc',
            ]);

        // CRUD Area Warnet
        Route::resource('area_warnet', AreaWarnetController::class)
            ->parameters([
                'area_warnet' => 'areaWarnet',
            ]);

        // CRUD PC
        Route::resource('pc', PCController::class);

        // Verifikasi Pembayaran
        Route::get('/pembayaran', [PembayaranController::class, 'index'])
            ->name('pembayaran.index');

        Route::get('/pembayaran/{id}', [PembayaranController::class, 'show'])
            ->name('pembayaran.show');

        Route::patch('/pembayaran/{id}/setujui', [PembayaranController::class, 'setujui'])
            ->name('pembayaran.setujui');

        Route::patch('/pembayaran/{id}/tolak', [PembayaranController::class, 'tolak'])
            ->name('pembayaran.tolak');
        // ROUTE SESI
        Route::get('/sesi', [SesiController::class, 'index'])
            ->name('sesi.index');

        Route::post('/penyewaan/{id}/checkin', [SesiController::class, 'checkin'])
            ->name('sesi.checkin');

        Route::patch('/sesi/{id}/checkout', [SesiController::class, 'checkout'])
            ->name('sesi.checkout');

        // ROUTE PERPANJANGAN ADMIN
        Route::get('/perpanjangan', [PerpanjanganController::class, 'index'])
            ->name('perpanjangan.index');

        Route::patch('/perpanjangan/{id}/setujui', [PerpanjanganController::class, 'setujui'])
            ->name('perpanjangan.setujui');

        Route::patch('/perpanjangan/{id}/tolak', [PerpanjanganController::class, 'tolak'])
            ->name('perpanjangan.tolak');
    });

// # ROUTE CUSTOMER
Route::middleware(['auth', 'role:customer'])
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {

        // Dashboard Customer
        Route::get('/', function () {
            return 'Halaman Customer NetSpace';
        })->name('home');

        // Daftar Penyewaan dan Pembayaran
        Route::get('/pembayaran', [PembayaranController::class, 'customerIndex'])
            ->name('pembayaran.index');

        // Mengirim Pembayaran
        Route::post('/penyewaan/{id}/pembayaran', [PembayaranController::class, 'kirim'])
            ->name('pembayaran.kirim');
        // ROUTE PERPANJANGAN CUSTOMER
        Route::get('/perpanjangan', [PerpanjanganController::class, 'customerIndex'])
            ->name('perpanjangan.index');

        Route::post('/penyewaan/{id}/perpanjangan', [PerpanjanganController::class, 'store'])
            ->name('perpanjangan.store');
    });
