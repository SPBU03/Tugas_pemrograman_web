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
    // 1. Fungsi Menyimpan Pesanan (Checkout)
    public function checkout(Request $request)
    {
        // VALIDASI: Mencegah user memasukkan tanggal di masa lalu atau tanggal kembali yang salah
        $request->validate([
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
            'status_pemesanan' => 'Pending' // Status bawaan selalu Pending/Menunggu
        ]);

        // Jika sukses, lempar user ke halaman Daftar Pesanan dengan pesan notifikasi
        return redirect()->route('pesanan.index')->with('success', 'Pesanan Anda berhasil dibuat! Silakan tunggu konfirmasi admin.');
    }

    // 2. Fungsi Menampilkan Halaman Riwayat Pesanan (Bisa Mendeteksi Multi-Role Admin & Customer)
    public function index(Request $request)
    {
        $user = Auth::user();
        $status = $request->status ?? 'semua';

        // --- SKENARIO 1: JIKA YANG LOGIN ADALAH ADMIN ---
        if ($user && $user->role === 'admin') {
            $query = Pemesanan::with(['mobil', 'user'])->orderBy('created_at', 'desc');

            if ($status != 'semua') {
                $dbStatus = ucfirst($status);
                if ($status == 'menunggu') $dbStatus = 'Pending';
                if ($status == 'dibatalkan') $dbStatus = 'Batal';
                
                $query->where('status_pemesanan', $dbStatus);
            }

            $pesanans = $query->get();

            // Hitung statistik global untuk seluruh pesanan di sistem (Tampilan Admin)
            $totalPesanan = Pemesanan::count();
            $menunggu = Pemesanan::where('status_pemesanan', 'Pending')->count();
            $selesai = Pemesanan::where('status_pemesanan', 'Selesai')->count();
            $dibatalkan = Pemesanan::where('status_pemesanan', 'Batal')->count();

            return view('pesanan.index', compact(
                'pesanans', 
                'status', 
                'totalPesanan', 
                'menunggu', 
                'selesai', 
                'dibatalkan'
            ));
        }

        // --- SKENARIO 2: JIKA YANG LOGIN ADALAH CUSTOMER / PENGGUNA BIASA ---
        $user_id = $user->id;
        $query = Pemesanan::with('mobil')->where('user_id', $user_id)->orderBy('created_at', 'desc');
        
        if ($status != 'semua') {
            $dbStatus = ucfirst($status); 
            if ($status == 'menunggu') $dbStatus = 'Pending';
            if ($status == 'dibatalkan') $dbStatus = 'Batal';
            
            $query->where('status_pemesanan', $dbStatus);
        }

        $pesanans = $query->get();

        // Hitung angka statistik khusus milik user itu sendiri (Tampilan Customer)
        $totalPesanan = Pemesanan::where('user_id', $user_id)->count();
        $menunggu = Pemesanan::where('user_id', $user_id)->where('status_pemesanan', 'Pending')->count();
        $selesai = Pemesanan::where('user_id', $user_id)->where('status_pemesanan', 'Selesai')->count();
        $dibatalkan = Pemesanan::where('user_id', $user_id)->where('status_pemesanan', 'Batal')->count();

        // Mengarahkan ke halaman index milik customer biasa
        return view('pesanan.index', compact(
            'pesanans', 
            'status', 
            'totalPesanan', 
            'menunggu', 
            'selesai', 
            'dibatalkan'
        ));
    }
}