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
| Web Routes - GoRent Enterprise System (Solusi Fix Multi-Role Login)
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
// 2. KELOMPOK RUTE KHUSUS ADMIN (Prefix URL: /admin)
// =========================================================================
Route::prefix('admin')->group(function () {
    
    // Beranda Dashboard Utama Admin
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

    // Fitur Kelola Transaksi Pesanan Sisi Admin (Diberi prefix nama admin agar aman)
    Route::prefix('pesanan')->name('admin.pesanan.')->group(function () {
        Route::get('/', [PemesananController::class, 'index'])->name('index');
        Route::get('/detail/{id}', [PemesananController::class, 'show'])->name('detail');
        Route::get('/hari', [PemesananController::class, 'hariIni'])->name('hari');
    });

    // Fitur Pendukung Halaman Utama Admin
    Route::get('/service', function () { return view('service'); })->name('service.index');
    Route::get('/notifikasi', function () { return view('notifikasiadmin'); })->name('notifikasi.index');
    Route::get('/profil', function () { return view('profiladmin'); })->name('profil.index');
});

// =========================================================================
// 3. KELOMPOK RUTE PENGGUNA / CUSTOMER (Dashboard Default Penyewa)
// =========================================================================
Route::middleware('auth')->group(function () {
    // Jalur khusus untuk dashboard customer
    Route::get('/dashboard', [PemesananController::class, 'index'])->name('customer.dashboard');
    
    // Rute detail pesanan untuk sisi pengguna biasa
    Route::get('/pesanan/detail/{id}', [PemesananController::class, 'show'])->name('pesanan.detail');
    
    // 🚀 TAMBAHKAN KEDUA BARIS INI AGAR MENU SIDEBAR CUSTOMER BERJALAN LANCAR
    Route::get('/bantuan', [BantuanController::class, 'index'])->name('bantuan.index');
    Route::get('/syarat-ketentuan', [SyaratController::class, 'index'])->name('syarat.index');
    
    Route::post('/checkout', [PemesananController::class, 'checkout'])->name('pemesanan.checkout');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// =========================================================================
// 4. JALUR PENGAMAN (Rute Bayangan Penyelamat Navigasi Blade Lama)
// =========================================================================
// Penyelamat tombol navigasi admin baris 197
Route::get('/admin/pesanan-log-system', [PemesananController::class, 'index'])->name('pesanan.index');

// 🚀 TAMBAHKAN BARIS INI: Penyelamat tombol menu sidebar customer baris 16 agar tidak crash
Route::get('/dashboard/redirect-fix', function() {
    return redirect()->route('customer.dashboard');
})->name('dashboard');