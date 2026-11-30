<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    // 1. Menampilkan halaman form edit profil pengguna yang sedang login
    public function edit()
    {
        $user = Auth::user();
        return view('profil', compact('user'));
    }

    // 2. Menyimpan perubahan nama, email, dan kata sandi (opsional)
    public function perbarui(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6|confirmed',
        ]);

        $user->name  = $request->input('name');
        $user->email = $request->input('email');

        // Hanya ubah password jika kolom password baru diisi
        if ($request->filled('password')) {
            $user->password = Hash::make($request->input('password'));
        }

        $user->save();

        return redirect('/profil')->with('sukses', 'Data profil akun berhasil diperbarui!');
    }
}