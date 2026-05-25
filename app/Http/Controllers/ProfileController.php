<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class ProfileController extends Controller
{
    public function index()
    {
        return view('profil.index'); 
    }

    // 1. Simpan Perubahan Informasi Akun & Foto
    public function update(Request $request)
    {
        $user = User::find(Auth::id());

        // Jika ada file foto yang diunggah
        if ($request->hasFile('foto_profil')) {
            $foto = $request->file('foto_profil');
            $nama_foto = time() . '_' . $foto->getClientOriginalName();
            $foto->move(public_path('uploads/profil'), $nama_foto);
            $user->foto_profil = $nama_foto;
        }

        $user->update([
            'nama' => $request->nama,
            'email' => $request->email,
            'telepon' => $request->telepon,
            'alamat' => $request->alamat,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
        ]);

        return back()->with('success', 'Informasi akun berhasil diperbarui!');
    }

    // 2. Ubah Password
    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_baru' => 'required|min:6',
        ]);

        $user = User::find(Auth::id());
        $user->update([
            'password' => Hash::make($request->password_baru)
        ]);

        return back()->with('success', 'Password berhasil diperbarui!');
    }

    // 3. Hapus Akun
    public function destroy()
    {
        $user = User::find(Auth::id());
        Auth::logout();
        $user->delete();

        return redirect('/')->with('success', 'Akun berhasil dihapus permanen.');
    }
}