<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MobilController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\UlasanController;
use App\Http\Controllers\BantuanController;
use App\Http\Controllers\SyaratController;

// Halaman utama (langsung diarahkan ke login)
Route::get('/', function () {
    return redirect()->route('login');
});

// =========================================================================
// 1. RUTE GUEST / AUTHENTICATION (BERLAKU UNTUK SEMUA ROLE SEBELUM LOGIN)
// =========================================================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    
    Route::post('/login', [AuthController::class, 'authenticate'])->name('login.post');
    Route::post('/register', [AuthController::class, 'store'])->name('register.post');
});

// =========================================================================
// 2. KELOMPOK RUTE KHUSUS ADMIN (URL diawali /admin, Nama rute diawali admin.)
// =========================================================================
Route::prefix('admin')->name('admin.')->group(function () {
    
    // Halaman Utama Dashboard Admin -> URL: /admin
    Route::get('/', function () {
        return view('dashboardadmin');
    })->name('dashboard'); // Diakses via: route('admin.dashboard')

    // Fitur Kelola Mobil & Armada (views/kelola/)
    Route::prefix('kelola')->name('kelola.')->group(function () {
        Route::get('/', function () { return view('kelola.index'); })->name('index');
        Route::get('/mobil', function () { return view('kelola.mobil'); })->name('mobil');
        Route::get('/tambah', function () { return view('kelola.tambah'); })->name('tambah');
        Route::get('/sewa', function () { return view('kelola.sewa'); })->name('sewa');
        Route::get('/laporan', function () { return view('kelola.laporan'); })->name('laporan');
        Route::get('/pendapatan', function () { return view('kelola.pendapatan'); })->name('pendapatan');
        Route::get('/ulasan', function () { return view('kelola.ulasan'); })->name('ulasan');
        Route::get('/pembaruan-info', function () { return view('kelola.pembaruaninfo'); })->name('pembaruan');
    });

    // Fitur Pesanan Transaksi Admin (views/pesanan/)
    Route::prefix('pesanan')->name('pesanan.')->group(function () {
        Route::get('/', function () { return view('pesanan.index'); })->name('index');
        Route::get('/detail', function () { return view('pesanan.detail'); })->name('detail');
        Route::get('/hari', function () { return view('pesanan.hari'); })->name('hari');
    });

    // Fitur Umum Admin Lainnya
    Route::get('/service', function () { return view('service'); })->name('service.index');
    Route::get('/notifikasi', function () { return view('notifikasiadmin'); })->name('notifikasi.index');
    Route::get('/profil', function () { return view('profiladmin'); })->name('profil.index');
});

// =========================================================================
// 3. KELOMPOK RUTE KHUSUS PENGGUNA / CUSTOMER (WAJIB LOGIN)
// =========================================================================
Route::middleware('auth')->group(function () {
    
    // Proses Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Halaman Dashboard Pengguna -> URL: /dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Rute Mobil Sisi Pengguna
    Route::get('/mobil', [MobilController::class, 'index'])->name('mobil.index');
    Route::get('/mobil/{id}', [MobilController::class, 'show'])->name('mobil.show');
    
    // Rute Pemesanan Sisi Pengguna
    Route::post('/pemesanan/checkout', [PemesananController::class, 'checkout'])->name('pemesanan.checkout');
    Route::get('/pesanan', [PemesananController::class, 'index'])->name('pesanan.index');

    // Rute Profil Sisi Pengguna
    Route::get('/profil', [ProfileController::class, 'index'])->name('profil');
    Route::post('/profil/update', [ProfileController::class, 'update'])->name('profil.update');
    Route::post('/profil/password', [ProfileController::class, 'updatePassword'])->name('profil.password');
    Route::post('/profil/hapus', [ProfileController::class, 'destroy'])->name('profil.hapus');
    
    // Rute Ulasan Sisi Pengguna
    Route::get('/ulasan', [UlasanController::class, 'index'])->name('ulasan.index');
    Route::get('/ulasan/belum', [UlasanController::class, 'belum'])->name('ulasan.belum');
    Route::get('/ulasan/buat', [UlasanController::class, 'buat'])->name('ulasan.buat');
    Route::post('/ulasan/simpan', [UlasanController::class, 'store'])->name('ulasan.store');
    
    // Rute Bantuan Sisi Pengguna
    Route::get('/bantuan', [BantuanController::class, 'index'])->name('bantuan.index');
    Route::post('/bantuan', [BantuanController::class, 'store'])->name('bantuan.store');
    
    // Rute Syarat & Ketentuan Sisi Pengguna
    Route::get('/syarat-ketentuan', [SyaratController::class, 'index'])->name('syarat.index');
});