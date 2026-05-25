<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemesanan;
use App\Models\Mobil;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class PemesananController extends Controller
{
    /**
     * 1. Fungsi Menyimpan Pesanan Baru (Checkout) dari Sisi Customer
     */
    public function checkout(Request $request)
    {
        // VALIDASI: Mencegah user memasukkan tanggal di masa lalu atau tanggal kembali yang salah
        $request->validate([
            'mobil_id' => 'required|exists:mobils,id',
            'harga_per_hari' => 'required|numeric',
            'tanggal_pengambilan' => 'required|date|after_or_equal:today',
            'tanggal_pengembalian' => 'required|date|after_or_equal:tanggal_pengambilan',
            'jam_pengambilan' => 'required',
            'jam_pengembalian' => 'required',
            'lokasi_pengambilan' => 'required|string|max:255',
        ], [
            'tanggal_pengambilan.after_or_equal' => 'Tanggal pengambilan tidak boleh di masa lalu.',
            'tanggal_pengembalian.after_or_equal' => 'Tanggal pengembalian harus setelah atau sama dengan tanggal pengambilan.',
        ]);

        // Hitung durasi hari menggunakan Carbon
        $tgl_ambil = Carbon::parse($request->tanggal_pengambilan);
        $tgl_kembali = Carbon::parse($request->tanggal_pengembalian);
        $selisih_hari = $tgl_ambil->diffInDays($tgl_kembali);
        
        // Aturan: Minimal sewa dihitung 1 hari (meskipun diambil & dikembalikan di hari yang sama)
        if ($selisih_hari == 0) {
            $selisih_hari = 1;
        }

        // Kalkulasi Total Harga (Durasi Hari x Harga per Hari)
        $total_harga = $selisih_hari * $request->harga_per_hari;

        // Simpan Data ke Tabel Pemesanan di Database
        Pemesanan::create([
            'user_id' => Auth::id(),
            'mobil_id' => $request->mobil_id,
            'tanggal_pengambilan' => $request->tanggal_pengambilan,
            'tanggal_pengembalian' => $request->tanggal_pengembalian,
            'jam_pengambilan' => $request->jam_pengambilan,
            'jam_pengembalian' => $request->jam_pengembalian,
            'lokasi_pengambilan' => $request->lokasi_pengambilan,
            'total_harga' => $total_harga,
            'status_pemesanan' => 'Pending' // Status bawaan awal selalu Pending
        ]);

        // Jika sukses, lempar customer ke halaman dashboard dengan rute yang benar
        return redirect()->route('customer.dashboard')->with('success', 'Pesanan Anda berhasil dibuat! Silakan tunggu konfirmasi admin.');
    }

    /**
     * 2. Fungsi Menampilkan Halaman Riwayat Pesanan (Pemisah Multi-Role Otomatis)
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $status = $request->status ?? 'semua';

        // -----------------------------------------------------------------
        // SKENARIO A: JIKA YANG LOGIN ADALAH ADMIN (Akses Kelola Semua Transaksi)
        // -----------------------------------------------------------------
        if ($user && $user->role === 'admin') {
            $query = Pemesanan::with(['mobil', 'user'])->orderBy('created_at', 'desc');

            // Tangkap filter tabs dari template Bootstrap Admin GoRent
            if ($status != 'semua') {
                $dbStatus = ucfirst($status);
                if ($status == 'menunggu') $dbStatus = 'Pending';
                if ($status == 'dibatalkan') $dbStatus = 'Batal';
                
                $query->where('status_pemesanan', $dbStatus);
            }

            $pesanans = $query->get();

            // Hitung statistik global akumulasi data seluruh aplikasi (Tampilan Card Admin)
            $totalPesanan = Pemesanan::count();
            $menunggu = Pemesanan::where('status_pemesanan', 'Pending')->count();
            $selesai = Pemesanan::where('status_pemesanan', 'Selesai')->count();
            $dibatalkan = Pemesanan::where('status_pemesanan', 'Batal')->count();

            // Mengembalikan file tampilan view khusus ADMIN
            return view('pesanan.index', compact(
                'pesanans', 
                'status', 
                'totalPesanan', 
                'menunggu', 
                'selesai', 
                'dibatalkan'
            ));
        }

        // -----------------------------------------------------------------
        // SKENARIO B: JIKA YANG LOGIN ADALAH CUSTOMER / PENYEWA BIASA
        // -----------------------------------------------------------------
        $user_id = $user->id;
        
        // Ambil list katalog mobil untuk disewa di halaman depan dashboard customer
        $mobils = Mobil::all();

        // Ambil data pesanan pribadi milik customer ini saja agar tidak bocor ke user lain
        $query = Pemesanan::with('mobil')->where('user_id', $user_id)->orderBy('created_at', 'desc');
        
        if ($status != 'semua') {
            $dbStatus = ucfirst($status); 
            if ($status == 'menunggu') $dbStatus = 'Pending';
            if ($status == 'dibatalkan') $dbStatus = 'Batal';
            
            $query->where('status_pemesanan', $dbStatus);
        }

        $pesanans = $query->get();

        // Hitung statistik personal khusus milik customer tersebut
        $totalPesanan = Pemesanan::where('user_id', $user_id)->count();
        $menunggu = Pemesanan::where('user_id', $user_id)->where('status_pemesanan', 'Pending')->count();
        $selesai = Pemesanan::where('user_id', $user_id)->where('status_pemesanan', 'Selesai')->count();
        $dibatalkan = Pemesanan::where('user_id', $user_id)->where('status_pemesanan', 'Batal')->count();

        // Mengembalikan file tampilan view katalog utama milik CUSTOMER
        return view('dashboard.dashboard', compact(
            'mobils',
            'pesanans', 
            'status', 
            'totalPesanan', 
            'menunggu', 
            'selesai', 
            'dibatalkan'
        ));
    }

    /**
     * 3. Menampilkan Detail Informasi Suatu Transaksi
     */
    public function show($id)
    {
        $pesanan = Pemesanan::with(['mobil', 'user'])->findOrFail($id);
        return view('pesanan.detail', compact('pesanan'));
    }

    /**
     * 4. Fungsi Tambahan Admin: Melihat Pesanan Masuk Khusus Hari Ini
     */
    public function hariIni()
    {
        $pesanans = Pemesanan::with(['mobil', 'user'])
            ->whereDate('created_at', Carbon::today())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pesanan.hari', compact('pesanans'));
    }
}