<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Bantuan;

class BantuanController extends Controller
{
    public function index()
    {
        return view('bantuan.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis' => 'required|string',
            'subjek' => 'required|string|max:255',
            'pesan' => 'required|string',
            'lampiran' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:2048', // Maks 2MB
        ]);

        $nama_lampiran = null;
        if ($request->hasFile('lampiran')) {
            $file = $request->file('lampiran');
            $nama_lampiran = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/bantuan'), $nama_lampiran);
        }

        Bantuan::create([
            'user_id' => Auth::id(),
            'jenis' => $request->jenis,
            'subjek' => $request->subjek,
            'pesan' => $request->pesan,
            'lampiran' => $nama_lampiran,
        ]);

        return redirect()->route('bantuan.index')->with('success', 'Pesan Anda berhasil dikirim. Tim kami akan segera merespon!');
    }
}