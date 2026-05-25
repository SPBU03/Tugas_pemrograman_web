<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\MobilController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\UlasanController;
use App\Http\Controllers\BantuanController;
use App\Http\Controllers\SyaratController;

/*
|--------------------------------------------------------------------------
| Web Routes - GoRent Enterprise System (Fix Redirect & Nama Rute)
|--------------------------------------------------------------------------
*/

// Halaman Utama: Otomatis lempar ke gerbang login
Route::get('/', function () {
    return redirect()->route('login');
});

// =========================================================================
// 1. RUTE GUEST / AUTHENTICATION (Sebelum Login)
// =========================================================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    
    Route::post('/login', [AuthController::class, 'authenticate'])->name('login.post');
    Route::post('/register', [AuthController::class, 'store'])->name('register.post');
});

// =========================================================================
// 2. KELOMPOK RUTE KHUSUS ADMIN
// =========================================================================
Route::prefix('admin')->group(function () {
    
    // Beranda Dashboard Utama Admin (Diakses via URL: /admin)
    Route::get('/', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    // Kelompok Fitur Kelola Armada Mobil Sisi Admin
    Route::prefix('kelola')->name('kelola.')->group(function () {
        Route::get('/', [MobilController::class, 'index'])->name('index'); 
        Route::get('/mobil', [MobilController::class, 'index'])->name('mobil'); 
        Route::get('/mobil/{id}', [MobilController::class, 'show'])->name('show'); 
        Route::get('/tambah', function () { return view('kelola.tambah'); })->name('tambah');
        Route::post('/tambah/simpan', [MobilController::class, 'store'])->name('store'); 
        
        Route::get('/sewa', [PemesananController::class, 'index'])->name('sewa'); 
        Route::get('/ulasan', [UlasanController::class, 'index'])->name('ulasan');
        Route::get('/pembaruan-info', function () { return view('kelola.pembaruaninfo'); })->name('pembaruan');
    });

    // Sinkronisasi Menu Sidebar Admin
    Route::get('/laporan', [AdminDashboardController::class, 'laporan'])->name('laporan.index'); 
    Route::get('/pendapatan', [AdminDashboardController::class, 'pendapatan'])->name('pendapatan.index'); 
    Route::get('/pembaruan', function () { return view('kelola.pembaruaninfo'); })->name('pembaruan.index');
    Route::get('/ulasan', [UlasanController::class, 'index'])->name('ulasan.index');

// Fitur Kelola Transaksi Pesanan Sisi Admin (Diberi name ganda agar tombol navbar lawas tidak error)
    Route::prefix('pesanan')->name('admin.pesanan.')->group(function () {
        Route::get('/', [PemesananController::class, 'index'])->name('index')->name('pesanan.index');
        Route::get('/detail/{id}', [PemesananController::class, 'show'])->name('detail');
        Route::get('/hari', [PemesananController::class, 'hariIni'])->name('hari');
    });

    Route::get('/admin/pesanan', [PemesananController::class, 'index'])->name('pesanan.index');

    // Fitur Pendukung Halaman Utama Admin
    Route::get('/service', function () { return view('service'); })->name('service.index');
    Route::get('/notifikasi', function () { return view('notifikasiadmin'); })->name('notifikasi.index');
    Route::get('/profil', function () { return view('profiladmin'); })->name('profil.index');
});

// =========================================================================
// 3. KELOMPOK RUTE PENGGUNA / CUSTOMER (Dashboard Default Penyewa)
// =========================================================================
Route::middleware('auth')->group(function () {
    // Dipisah namanya menjadi 'customer.dashboard' agar tidak bentrok dengan admin
    Route::get('/dashboard', [PemesananController::class, 'index'])->name('customer.dashboard');
    
    // Rute detail pesanan untuk sisi pengguna biasa
    Route::get('/pesanan/detail/{id}', [PemesananController::class, 'show'])->name('pesanan.detail');
    
    Route::post('/checkout', [PemesananController::class, 'checkout'])->name('pemesanan.checkout');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});