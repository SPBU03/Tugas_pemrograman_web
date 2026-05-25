<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use App\Models\Pemesanan;
use App\Models\Pembayaran;
use App\Models\Service;
use App\Models\Notifikasi;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    /**
     * Menampilkan halaman beranda utama admin.
     */
    public function index()
    {
        // Untuk sementara kita gunakan data dummy (hardcoded) sesuai tampilan view Anda.
        // Kedepannya, Anda bisa mengambil data ini dari database, contoh: Car::where('status', 'available')->count()
        $data = [
            'mobilTersedia' => 24,
            'mobilDisewa'   => 12,
            'pesananHariIni' => 11,
            'pendapatanHariIni' => 'Rp 12.876K'
        ];

        // Mengembalikan view 'dashboardadmin' dengan membawa data statistik
        return view('dashboardadmin', $data);
    }
}