<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Ulasan;
use App\Models\Pemesanan;
use App\Models\Mobil;

class UlasanController extends Controller
{
    // Menampilkan halaman Semua Ulasan
    public function index()
    {
        $ulasans = Ulasan::with('mobil')->where('user_id', Auth::id())->latest()->get();
        return view('ulasan.index', compact('ulasans'));
    }

    // Menampilkan halaman Belum Diulas (Hanya mobil yang pernah dipesan tapi belum diulas)
// Menampilkan halaman Belum Diulas (Hanya untuk pesanan yang sudah 'Selesai')
    public function belum()
    {
        // 1. Cari array ID mobil yang SUDAH diulas oleh user ini
        $mobilSudahDiulas = Ulasan::where('user_id', Auth::id())->pluck('mobil_id')->toArray();

        // 2. Cari pesanan user ini yang berstatus 'Selesai' DAN belum pernah diulas
        $belumDiulas = Pemesanan::with('mobil')
            ->where('user_id', Auth::id())
            ->where('status_pemesanan', 'Selesai') // <-- FILTER SAKTI BARU
            ->whereNotIn('mobil_id', $mobilSudahDiulas)
            ->get()
            ->unique('mobil_id'); // Memastikan satu jenis mobil hanya muncul sekali di daftar

        return view('ulasan.belum', compact('belumDiulas'));
    }

    // Menampilkan form Buat Ulasan (Dinamis berdasarkan mobil yang dipilih)
    public function buat(Request $request)
    {
        // Tangkap data mobil berdasarkan ID yang dilempar dari tombol "Buat Ulasan"
        $mobil = Mobil::find($request->mobil_id);
        
        // Jika tidak ada ID mobil yang dilempar, kembalikan ke halaman sebelumnya
        if (!$mobil) {
            return redirect()->route('ulasan.belum')->with('error', 'Pilih pesanan yang ingin diulas terlebih dahulu.');
        }

        return view('ulasan.buat', compact('mobil'));
    }

    // Memproses data form ke dalam Database
    public function store(Request $request)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:5120', 
        ]);

        $nama_foto = null;
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $nama_foto = time() . '_' . $foto->getClientOriginalName();
            $foto->move(public_path('uploads/ulasan'), $nama_foto);
        }

        Ulasan::create([
            'user_id' => Auth::id(),
            'mobil_id' => $request->mobil_id,
            'rating' => $request->rating,
            'komentar' => $request->komentar,
            'foto' => $nama_foto,
        ]);

        return redirect()->route('ulasan.index')->with('success', 'Ulasan berhasil dikirim! Terima kasih atas masukan Anda.');
    }
}