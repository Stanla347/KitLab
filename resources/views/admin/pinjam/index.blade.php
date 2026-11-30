@extends('layouts.app')

@section('title', 'Data Peminjaman Kit - Admin KitLab')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="section-title">
            <h3 class="title">Data Peminjaman & Pengembalian Kit</h3>
            <p class="text-muted">Pantau seluruh peminjaman mahasiswa dan konfirmasi pengembalian untuk memulihkan stok kit.</p>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr style="background:#1E1F29; color:#FFF;">
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Nama Peminjam</th>
                        <th>Kit Praktikum</th>
                        <th>Jumlah & Durasi</th>
                        <th>Total Biaya</th>
                        <th>Status</th>
                        <th>Aksi Pengembalian</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($semuaPinjam as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->created_at->format('d M Y, H:i') }}</td>
                            <td>
                                <strong>{{ $item->user->name }}</strong><br>
                                <small class="text-muted">{{ $item->user->email }}</small>
                            </td>
                            <td><strong>{{ $item->alat->nama_alat }}</strong></td>
                            <td>{{ $item->jumlah }} Unit ({{ $item->durasi_hari }} Hari)</td>
                            <td>Rp {{ number_format($item->total_biaya, 0, ',', '.') }}</td>
                            <td>
                                @if ($item->status === 'dipinjam')
                                    <span class="label label-warning">Sedang Dipinjam</span>
                                @else
                                    <span class="label label-success">Dikembalikan</span>
                                @endif
                            </td>
                            <td>
                                @if ($item->status === 'dipinjam')
                                    <form action="/admin/pinjam/{{ $item->id }}/kembalikan" method="POST" onsubmit="return confirm('Konfirmasi bahwa kit ini sudah dikembalikan oleh mahasiswa?');">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-success btn-xs">
                                            <i class="fa fa-check"></i> Tandai Dikembalikan
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted small"><i class="fa fa-check-circle text-success"></i> Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">Belum ada transaksi peminjaman dari mahasiswa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection