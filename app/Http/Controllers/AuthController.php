<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    // Menampilkan halaman Login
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
        // 1. Validasi input dari form
        $request->validate([
            'nama' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|in:Penyewa,Admin', // Wajib memilih role
        ]);

        // 2. Simpan user baru ke database
        User::create([
            'nama' => $request->nama,
            'username' => $request->username,
            'email' => $request->email,
            'password' => bcrypt($request->password), // Enkripsi password
            'role' => $request->role,
        ]);

        // 3. Kembalikan ke halaman login dengan pesan sukses
        return redirect()->route('login')->with('success', 'Akun berhasil dibuat! Silakan login untuk melanjutkan.');
    }

    // Memproses Login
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

            // 3. Arahkan berdasarkan jenis akun (Role)
            if (auth()->user()->role === 'Admin') {
                return redirect()->intended('/dashboardadmin')->with('success', 'Selamat datang kembali, Admin!');
            }

            // Jika dia Penyewa
            return redirect()->intended('/dashboard')->with('success', 'Berhasil login! Selamat datang di GoRent.');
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