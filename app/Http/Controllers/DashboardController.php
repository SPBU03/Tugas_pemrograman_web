<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Untuk mengecek user yang login
use App\Models\Mobil;
use App\Models\Pemesanan;
use App\Models\Ulasan;
use App\Models\Bantuan;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Ambil data user yang sedang login saat ini
        $user = Auth::user();

        // 2. Hitung jumlah mobil yang statusnya 'Tersedia'
        $mobilTersedia = Mobil::where('status', 'Tersedia')->count();

        // 3. Hitung pesanan aktif milik user ini saja (Pending, Dikonfirmasi, Berjalan)
        $pesananAktif = Pemesanan::where('user_id', $user->id)
                                ->whereIn('status_pemesanan', ['Pending', 'Dikonfirmasi', 'Berjalan'])
                                ->count();

        // 4. Hitung jumlah ulasan yang pernah dibuat user ini
        $ulasanSaya = Ulasan::where('user_id', $user->id)->count();

        // 5. Hitung jumlah pertanyaan bantuan milik user ini
        $pertanyaanSaya = Bantuan::where('user_id', $user->id)->count();

        // 6. Ambil maksimal 3 pesanan terbaru milik user ini beserta relasi data mobilnya
        $pesanans = Pemesanan::with('mobil')
                            ->where('user_id', $user->id)
                            ->orderBy('created_at', 'desc')
                            ->take(3)
                            ->get();

        // Kirim semua data ke tampilan (view)
        return view('dashboard.dashboard', compact(
            'mobilTersedia', 
            'pesananAktif', 
            'ulasanSaya', 
            'pertanyaanSaya', 
            'pesanans'
        ));
    }
}