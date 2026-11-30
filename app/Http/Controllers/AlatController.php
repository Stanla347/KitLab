<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlatController extends Controller
{
    // 1. READ + SEARCH: Menampilkan daftar kit & menyaring pencarian
    public function index(Request $request)
    {
        $kataKunci = $request->input('cari');

        $daftarAlat = Alat::when($kataKunci, function ($query, $kataKunci) {
                return $query->where('nama_alat', 'like', '%' . $kataKunci . '%')
                             ->orWhere('deskripsi', 'like', '%' . $kataKunci . '%');
            })
            ->latest()
            ->get();

        return view('admin.alat.index', compact('daftarAlat', 'kataKunci'));
    }

    // 2. CREATE: Menyimpan data kit baru + upload gambar
    public function simpan(Request $request)
    {
        $request->validate([
            'nama_alat'     => 'required|string|max:255',
            'deskripsi'     => 'nullable|string',
            'gambar'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'harga_sewa'    => 'required|integer|min:0',
            'stok_tersedia' => 'required|integer|min:0',
        ]);

        $pathGambar = null;
        if ($request->hasFile('gambar')) {
            $pathGambar = $request->file('gambar')->store('alat', 'public');
        }

        Alat::create([
            'nama_alat'     => $request->input('nama_alat'),
            'deskripsi'     => $request->input('deskripsi'),
            'gambar'        => $pathGambar,
            'harga_sewa'    => $request->input('harga_sewa'),
            'stok_tersedia' => $request->input('stok_tersedia'),
        ]);

        return redirect('/admin/alat')->with('sukses', 'Kit praktikum baru berhasil ditambahkan!');
    }

    // 3. EDIT: Menampilkan form edit 1 kit
    public function edit($id)
    {
        $alat = Alat::findOrFail($id);
        return view('admin.alat.edit', compact('alat'));
    }

    // 4. UPDATE: Memperbarui data kit + ganti gambar jika ada file baru
    public function perbarui(Request $request, $id)
    {
        $request->validate([
            'nama_alat'     => 'required|string|max:255',
            'deskripsi'     => 'nullable|string',
            'gambar'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'harga_sewa'    => 'required|integer|min:0',
            'stok_tersedia' => 'required|integer|min:0',
        ]);

        $alat = Alat::findOrFail($id);
        $pathGambar = $alat->gambar;

        if ($request->hasFile('gambar')) {
            if ($alat->gambar) {
                Storage::disk('public')->delete($alat->gambar);
            }
            $pathGambar = $request->file('gambar')->store('alat', 'public');
        }

        $alat->update([
            'nama_alat'     => $request->input('nama_alat'),
            'deskripsi'     => $request->input('deskripsi'),
            'gambar'        => $pathGambar,
            'harga_sewa'    => $request->input('harga_sewa'),
            'stok_tersedia' => $request->input('stok_tersedia'),
        ]);

        return redirect('/admin/alat')->with('sukses', 'Data kit praktikum berhasil diperbarui!');
    }

    // 5. DELETE: Menghapus data kit beserta file gambarnya
    public function hapus($id)
    {
        $alat = Alat::findOrFail($id);

        if ($alat->gambar) {
            Storage::disk('public')->delete($alat->gambar);
        }

        $alat->delete();

        return redirect('/admin/alat')->with('sukses', 'Kit praktikum berhasil dihapus dari inventaris.');
    }
}