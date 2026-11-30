@extends('layouts.app')

@section('title', 'Riwayat Peminjaman Saya - KitLab')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="section-title">
            <h3 class="title">Riwayat Peminjaman Kit Saya</h3>
            <p class="text-muted">Daftar riwayat peminjaman dan sewa kit praktikum atas nama <strong>{{ Auth::user()->name }}</strong>.</p>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr style="background:#1E1F29; color:#FFF;">
                        <th>No</th>
                        <th>Tanggal Pinjam</th>
                        <th>Nama Kit Praktikum</th>
                        <th>Jumlah</th>
                        <th>Durasi</th>
                        <th>Total Biaya</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarPinjam as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->created_at->format('d M Y, H:i') }}</td>
                            <td><strong>{{ $item->alat->nama_alat }}</strong></td>
                            <td>{{ $item->jumlah }} Unit</td>
                            <td>{{ $item->durasi_hari }} Hari</td>
                            <td><strong>Rp {{ number_format($item->total_biaya, 0, ',', '.') }}</strong></td>
                            <td>
                                @if ($item->status === 'dipinjam')
                                    <span class="label label-warning">Sedang Dipinjam</span>
                                @else
                                    <span class="label label-success">Sudah Dikembalikan</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                Kamu belum memiliki riwayat peminjaman. Silakan pilih kit di <a href="/katalog" style="color:#D10024; font-weight:600;">Katalog Kit</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection