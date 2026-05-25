<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    // Menampilkan halaman Login
    public function login()
    {
        return view('auth.login');
    }

    // Menampilkan halaman Register
    public function register()
    {
        return view('auth.register');
    }

    // Memproses Data Registrasi
    public function store(Request $request)
    {
        // 1. Validasi input form
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // 2. Simpan ke database
        User::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'pengguna', // Otomatis mendaftar sebagai customer biasa
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan masuk.');
    }

    // Memproses Login Utama
    public function authenticate(Request $request)
    {
        // 1. Validasi input login
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // 2. Cek kecocokan email dan password
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // 3. Arahkan berdasarkan jenis akun (Role) - Huruf Kecil Semua
            if (auth()->user()->role === 'admin') { 
                return redirect()->intended('/admin')->with('success', 'Selamat datang kembali, Admin!');
            }

            // Jika dia Pengguna / Customer biasa, arahkan ke rute terpisah
            return redirect()->route('customer.dashboard')->with('success', 'Berhasil login! Selamat datang di GoRent.');
        }

        // Jika salah email/password
        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    // Memproses Logout
    public function logout(Request $request)
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Anda telah berhasil keluar.');
    }
}