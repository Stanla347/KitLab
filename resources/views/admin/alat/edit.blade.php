@extends('layouts.app')

@section('title', 'Edit Kit Praktikum - Admin KitLab')

@section('content')
<div class="row">
    <div class="col-md-6 col-md-offset-3">
        <div class="billing-details">
            <div class="section-title">
                <h3 class="title">Edit Data Kit Praktikum</h3>
            </div>
            <form action="/admin/alat/{{ $alat->id }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label>Nama Kit Praktikum</label>
                    <input class="input" type="text" name="nama_alat" value="{{ $alat->nama_alat }}" required>
                </div>
                <div class="form-group">
                    <label>Deskripsi / Isi Komponen</label>
                    <textarea class="input" name="deskripsi" rows="3" style="height:auto; padding-top:10px;">{{ $alat->deskripsi }}</textarea>
                </div>
                <div class="form-group">
                    <label>Foto Kit Praktikum (Biarkan kosong jika tidak diganti)</label>
                    @if ($alat->gambar)
                        <div style="margin-bottom: 10px;">
                            <img src="{{ asset('storage/' . $alat->gambar) }}" alt="{{ $alat->nama_alat }}" style="width: 100px; height: 100px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd;">
                        </div>
                    @endif
                    <input class="input" type="file" name="gambar" accept="image/*" style="padding-top:8px;">
                </div>
                <div class="form-group">
                    <label>Tarif Sewa per Hari (Rp)</label>
                    <input class="input" type="number" name="harga_sewa" min="0" value="{{ $alat->harga_sewa }}" required>
                </div>
                <div class="form-group">
                    <label>Jumlah Stok Unit</label>
                    <input class="input" type="number" name="stok_tersedia" min="0" value="{{ $alat->stok_tersedia }}" required>
                </div>
                <button type="submit" class="primary-btn">Simpan Perubahan</button>
                <a href="/admin/alat" class="btn btn-default" style="padding:12px 20px; border-radius:40px; font-weight:700;">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection