<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KategoriPcController;
use App\Http\Controllers\PCController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\AreaWarnetController;
use App\Http\Controllers\SesiController;
use App\Http\Controllers\PerpanjanganController;
use App\Http\Controllers\PenyewaanController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\SesiCheckoutControlelr;
use App\Http\Controllers\SesiCheckoutController;
use App\Models\Sesi;

// # ROUTE GUEST
Route::get('/', function () {
    return view('welcome');
});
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

        // # DASHBOARD ADMIN
        Route::get('/', [AdminDashboardController::class, 'index'])->name('home');

        // # CRUD KATEGORI PC
        Route::resource('kategori-pc', KategoriPcController::class)
            ->except(['show'])
            ->parameters([
                'kategori-pc' => 'kategoriPc',
            ]);

        // # CRUD AREA WARNET
        Route::resource('area_warnet', AreaWarnetController::class)
            ->parameters([
                'area_warnet' => 'areaWarnet',
            ]);

        // # CRUD PC
        Route::resource('pc', PCController::class);

        // # VERIFIKASI PEMBAYARAN
        Route::get('/pembayaran', [PembayaranController::class, 'index'])
            ->name('pembayaran.index');

        Route::get('/pembayaran/{id}', [PembayaranController::class, 'show'])
            ->name('pembayaran.show');

        Route::patch('/pembayaran/{id}/setujui', [PembayaranController::class, 'setujui'])
            ->name('pembayaran.setujui');

        Route::patch('/pembayaran/{id}/tolak', [PembayaranController::class, 'tolak'])
            ->name('pembayaran.tolak');

        // # MANAJEMEN SESI
        Route::get('/sesi', [SesiController::class, 'index'])
            ->name('sesi.index');

        Route::post('/detail-penyewaan/{id}/checkin', [SesiController::class, 'checkin'])
            ->name('sesi.checkin');

        Route::patch('/sesi/{id}/checkout', [SesiController::class, 'checkout'])
            ->name('sesi.checkout');

        // # PERPANJANGAN ADMIN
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

        // # DASHBOARD CUSTOMER
        Route::get('/', [PenyewaanController::class, 'dashboard'])
            ->name('home');

        // # KATALOG PC DAN BOOKING
        Route::get('/penyewaan', [PenyewaanController::class, 'index'])
            ->name('penyewaan.index');

        Route::post('/penyewaan', [PenyewaanController::class, 'store'])
            ->name('penyewaan.store');

        // # DAFTAR PENYEWAAN DAN PEMBAYARAN
        Route::get('/pembayaran', [PembayaranController::class, 'customerIndex'])
            ->name('pembayaran.index');

        // # MENGIRIM PEMBAYARAN
        Route::post('/penyewaan/{id}/pembayaran', [PembayaranController::class, 'kirim'])
            ->name('pembayaran.kirim');

        // # MANAJEMEN SESI
        Route::post('/customer/sesi/{id}/checkout', [SesiController::class, 'checkoutCustomer'])
            ->name('sesi.checkout');

        // # PERPANJANGAN CUSTOMER
        Route::get('/perpanjangan', [PerpanjanganController::class, 'customerIndex'])
            ->name('perpanjangan.index');

        Route::post('/detail-penyewaan/{id}/perpanjangan', [PerpanjanganController::class, 'store'])
            ->name('perpanjangan.store');

    });
