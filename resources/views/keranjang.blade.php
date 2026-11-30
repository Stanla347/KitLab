@extends('layouts.app')

@section('title', 'Keranjang Peminjaman - KitLab')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="section-title">
            <h3 class="title">Keranjang Peminjaman Kit</h3>
            <p class="text-muted">Periksa kembali daftar kit, jumlah unit, dan durasi sewa sebelum melakukan checkout.</p>
        </div>

        @if (count($keranjang) > 0)
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr style="background:#1E1F29; color:#FFF;">
                            <th>No</th>
                            <th>Nama Kit Praktikum</th>
                            <th>Tarif / Hari</th>
                            <th>Jumlah Unit</th>
                            <th>Durasi Sewa</th>
                            <th>Subtotal Biaya</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $grandTotal = 0; @endphp
                        @foreach ($keranjang as $id => $item)
                            @php
                                $subtotal = $item['harga_sewa'] * $item['jumlah'] * $item['durasi_hari'];
                                $grandTotal += $subtotal;
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><strong>{{ $item['nama_alat'] }}</strong></td>
                                <td>Rp {{ number_format($item['harga_sewa'], 0, ',', '.') }}</td>
                                <td>{{ $item['jumlah'] }} Unit</td>
                                <td>{{ $item['durasi_hari'] }} Hari</td>
                                <td><strong>Rp {{ number_format($subtotal, 0, ',', '.') }}</strong></td>
                                <td>
                                    <form action="/keranjang/hapus/{{ $id }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-xs">
                                            <i class="fa fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        <tr style="background:#FBFBFC;">
                            <td colspan="5" class="text-right"><strong>TOTAL ESTIMASI BIAYA SEWA :</strong></td>
                            <td colspan="2"><strong style="color:#D10024; font-size:16px;">Rp {{ number_format($grandTotal, 0, ',', '.') }}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="row" style="margin-top: 20px;">
                <div class="col-xs-6">
                    <a href="/katalog" class="btn btn-default" style="padding: 12px 20px; border-radius: 40px; font-weight: 700;">
                        <i class="fa fa-arrow-left"></i> Tambah Kit Lain
                    </a>
                </div>
                <div class="col-xs-6 text-right">
                    <form action="/checkout" method="POST" onsubmit="return confirm('Lanjutkan checkout peminjaman semua kit di keranjang?');">
                        @csrf
                        <button type="submit" class="primary-btn">
                            <i class="fa fa-check-circle"></i> Checkout Peminjaman Sekarang
                        </button>
                    </form>
                </div>
            </div>
        @else
            <div class="alert alert-info text-center">
                Keranjang peminjaman Anda masih kosong. Silakan pilih kit di <a href="/katalog" style="color:#D10024; font-weight:600;">Katalog Kit</a>.
            </div>
        @endif
    </div>
</div>
@endsection