@extends('layouts.app')

@section('title', 'Katalog Kit Praktikum - KitLab')

@section('content')
<div class="row" style="margin-bottom: 20px;">
    <div class="col-md-7">
        <div class="section-title" style="margin-bottom: 0;">
            <h3 class="title">Katalog Kit Praktikum Tersedia</h3>
            <p class="text-muted">Pilih kit praktikum yang dibutuhkan, tentukan jumlah unit dan durasi peminjaman.</p>
        </div>
    </div>
    <div class="col-md-5" style="padding-top: 10px;">
        <form action="/katalog" method="GET">
            <div class="input-group">
                <input type="text" name="cari" class="form-control" placeholder="Cari kit (misal: ESP32, RFID, Breadboard)..." value="{{ $kataKunci ?? '' }}" style="height: 40px;">
                <span class="input-group-btn">
                    <button class="btn btn-danger" type="submit" style="height: 40px; background: #D10024; border-color: #D10024;">
                        <i class="fa fa-search"></i> Cari
                    </button>
                    @if (!empty($kataKunci))
                        <a href="/katalog" class="btn btn-default" style="height: 40px; line-height: 26px;">Reset</a>
                    @endif
                </span>
            </div>
        </form>
    </div>
</div>

<div class="row">
    @forelse ($daftarAlat as $item)
        <div class="col-md-4 col-sm-6" style="margin-bottom: 30px;">
            <div class="product" style="margin-top: 0; height: 100%; display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                   <div class="product-img" style="background: #1E1F29; height: 200px; display: flex; align-items: center; justify-content: center; overflow: hidden; position: relative;">
    @if ($item->gambar)
        <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_alat }}" style="width: 100%; height: 100%; object-fit: cover;">
    @else
        <i class="fa fa-microchip" style="font-size: 64px; color: #D10024;"></i>
    @endif

    <div class="product-label">
        @if ($item->stok_tersedia > 0)
            <span class="new" style="background: #28a745; border-color: #28a745;">Tersedia: {{ $item->stok_tersedia }} Unit</span>
        @else
            <span class="sale">Stok Habis</span>
        @endif
    </div>
</div>

                    <div class="product-body" style="text-align: left; min-height: 150px;">
                        <p class="product-category">Kit Praktikum Lab</p>
                        <h3 class="product-name"><a href="#">{{ $item->nama_alat }}</a></h3>
                        <h4 class="product-price">Rp {{ number_format($item->harga_sewa, 0, ',', '.') }} <small style="font-weight: 400; color: #8D99AE;">/ hari</small></h4>
                        <p style="font-size: 13px; color: #555; margin-top: 8px;">
                            {{ $item->deskripsi ?? 'Kit praktikum standar laboratorium.' }}
                        </p>
                    </div>
                </div>

                <div style="padding: 15px; border-top: 1px solid #E4E7ED; background: #FBFBFC;">
                    @auth
                        @if (Auth::user()->role === 'mahasiswa')
                            @if ($item->stok_tersedia > 0)
                                <form action="/keranjang/tambah/{{ $item->id }}" method="POST">
    @csrf
    <div class="row" style="margin-bottom: 10px;">
        <div class="col-xs-6">
            <label style="font-size: 11px;">Jumlah Unit</label>
            <input type="number" name="jumlah" class="input" value="1" min="1" max="{{ $item->stok_tersedia }}" style="height: 35px; padding: 0 10px;" required>
        </div>
        <div class="col-xs-6">
            <label style="font-size: 11px;">Durasi (Hari)</label>
            <input type="number" name="durasi_hari" class="input" value="1" min="1" max="30" style="height: 35px; padding: 0 10px;" required>
        </div>
    </div>
    <button type="submit" class="primary-btn" style="width: 100%; padding: 10px;">
        <i class="fa fa-shopping-cart"></i> + Keranjang Pinjam
    </button>
</form>
                            @else
                                <button class="btn btn-default btn-block" disabled>Sedang Dipinjam Semua</button>
                            @endif
                        @else
                            <a href="/admin/alat/{{ $item->id }}/edit" class="btn btn-warning btn-block">Kelola Stok (Mode Admin)</a>
                        @endif
                    @else
                        <a href="/login" class="primary-btn" style="width: 100%; text-align: center; padding: 10px;">
                            Masuk untuk Meminjam
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    @empty
        <div class="col-md-12">
            <div class="alert alert-info text-center">Belum ada kit praktikum yang terdaftar di katalog.</div>
        </div>
    @endforelse
</div>
@endsection