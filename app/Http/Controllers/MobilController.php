<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mobil; // Panggil model Mobil

class MobilController extends Controller
{
    // 1. Fungsi untuk menampilkan halaman Katalog (Semua Mobil)
public function index(Request $request)
    {
        // Mulai query pencarian hanya pada mobil yang 'Tersedia'
        $query = Mobil::where('status', 'Tersedia');

        // 1. Jika ada kata kunci pencarian
        if ($request->has('search') && $request->search != '') {
            $query->where(function($q) use ($request) {
                $q->where('nama_mobil', 'like', '%' . $request->search . '%')
                ->orWhere('merek', 'like', '%' . $request->search . '%');
            });
        }

        // 2. Jika ada filter Kategori (Tipe)
        if ($request->has('kategori') && $request->kategori != '') {
            $query->where('tipe', $request->kategori);
        }

        // 3. Jika ada filter Transmisi
        if ($request->has('transmisi') && $request->transmisi != '') {
            $query->where('transmisi', $request->transmisi);
        }

        // 4. Jika ada filter Kapasitas
        if ($request->has('kapasitas') && $request->kapasitas != '') {
            $query->where('kapasitas', $request->kapasitas);
        }

        // Eksekusi query
        $mobils = $query->get();
        $totalMobil = $mobils->count();

        return view('mobil.index', compact('mobils', 'totalMobil'));
    }

    // 2. Fungsi untuk menampilkan halaman Detail berdasarkan ID Mobil
    public function show($id)
    {
        // Cari mobil berdasarkan ID. Jika tidak ada, munculkan error 404.
        $mobil = Mobil::findOrFail($id);

        return view('mobil.detail', compact('mobil'));
    }
}