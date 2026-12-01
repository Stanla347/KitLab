@extends('layouts.app')

@section('title', 'Kelola Kit Praktikum - Admin KitLab')

@section('content')
<div class="row">
    <!-- KOLOM KIRI: FORM TAMBAH KIT BARU -->
    <div class="col-md-4">
        <div class="billing-details">
            <div class="section-title">
                <h3 class="title">Tambah Kit Baru</h3>
            </div>
            <form action="/admin/alat" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label>Nama Kit Praktikum</label>
                    <input class="input" type="text" name="nama_alat" placeholder="Contoh: Kit Arduino Uno R3" required>
                </div>
                <div class="form-group">
                    <label>Deskripsi / Isi Komponen</label>
                    <textarea class="input" name="deskripsi" rows="3" placeholder="Contoh: Board Uno, Kabel USB, Breadboard..." style="height:auto; padding-top:10px;"></textarea>
                </div>
                <div class="form-group">
                    <label>Foto Kit Praktikum (Maks. 2MB)</label>
                    <input class="input" type="file" name="gambar" accept="image/*" style="padding-top:8px;">
                </div>
                <div class="form-group">
                    <label>Tarif Sewa per Hari (Rp)</label>
                    <input class="input" type="number" name="harga_sewa" min="0" placeholder="Contoh: 5000" required>
                </div>
                <div class="form-group">
                    <label>Jumlah Stok Unit</label>
                    <input class="input" type="number" name="stok_tersedia" min="0" placeholder="Contoh: 10" required>
                </div>
                <button type="submit" class="primary-btn" style="width:100%;">
                    <i class="fa fa-plus"></i> Simpan Kit
                </button>
            </form>
        </div>
    </div>

    <!-- KOLOM KANAN: PENCARIAN & TABEL INVENTARIS KIT -->
    <div class="col-md-8">
        <div class="section-title">
            <h3 class="title">Inventaris Kit Lab</h3>
        </div>

        <form action="/admin/alat" method="GET" style="margin-bottom: 15px;">
            <div class="input-group">
                <input type="text" name="cari" class="form-control" placeholder="Cari nama kit atau komponen..." value="{{ $kataKunci ?? '' }}">
                <span class="input-group-btn">
                    <button class="btn btn-danger" type="submit"><i class="fa fa-search"></i> Cari</button>
                    @if (!empty($kataKunci))
                        <a href="/admin/alat" class="btn btn-default">Reset</a>
                    @endif
                </span>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr style="background:#1E1F29; color:#FFF;">
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama Kit & Deskripsi</th>
                        <th>Tarif/Hari</th>
                        <th>Stok</th>
                        <th style="width:140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarAlat as $index => $item)
                        <tr>
                            <td>{{ $daftarAlat->firstItem() + $index }}</td>
                            <td style="width: 75px; text-align: center;">
                                @if ($item->gambar)
                                    <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_alat }}" style="width: 55px; height: 55px; object-fit: cover; border-radius: 4px;">
                                @else
                                    <i class="fa fa-microchip" style="font-size: 26px; color: #8D99AE;"></i>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $item->nama_alat }}</strong><br>
                                <small class="text-muted">{{ $item->deskripsi ?? '-' }}</small>
                            </td>
                            <td>Rp {{ number_format($item->harga_sewa, 0, ',', '.') }}</td>
                            <td>
                                @if ($item->stok_tersedia > 0)
                                    <span class="label label-success">{{ $item->stok_tersedia }} Unit</span>
                                @else
                                    <span class="label label-danger">Habis</span>
                                @endif
                            </td>
                            <td>
                                <a href="/admin/alat/{{ $item->id }}/edit" class="btn btn-warning btn-xs">
                                    <i class="fa fa-pencil"></i> Edit
                                </a>
                                <form action="/admin/alat/{{ $item->id }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus kit ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-xs">
                                        <i class="fa fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Belum ada data kit praktikum.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($daftarAlat->hasPages())
            {{ $daftarAlat->links('pagination::bootstrap-3') }}
        @endif
    </div>
</div>
@endsection