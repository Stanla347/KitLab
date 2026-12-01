@extends('layouts.app')

@section('title', 'Data Peminjaman Kit - Admin KitLab')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="section-title">
            <h3 class="title">Data Peminjaman & Pengembalian Kit</h3>
            <p class="text-muted">Pantau seluruh peminjaman mahasiswa dan konfirmasi pengembalian untuk memulihkan stok kit.</p>
        </div>

        <div class="admin-statistics">
            <div class="statistics-heading">
                <div>
                    <h4>Ringkasan Peminjaman</h4>
                    <p class="text-muted">Statistik berdasarkan data transaksi aktual.</p>
                </div>
                <form action="/admin/pinjam" method="GET" class="statistics-period">
                    <label for="periode">Periode grafik</label>
                    <select id="periode" name="periode" class="input-select" onchange="this.form.submit()">
                        <option value="7" @selected($periode === 7)>7 hari terakhir</option>
                        <option value="30" @selected($periode === 30)>30 hari terakhir</option>
                        <option value="90" @selected($periode === 90)>90 hari terakhir</option>
                    </select>
                </form>
            </div>

            <div class="statistics-cards">
                <div class="statistics-card">
                    <span>Total unit dipinjam <small>(periode terpilih)</small></span>
                    <strong>{{ number_format($statistik['totalUnit']) }}</strong>
                </div>
                <div class="statistics-card">
                    <span>Total transaksi <small>(periode terpilih)</small></span>
                    <strong>{{ number_format($statistik['totalTransaksi']) }}</strong>
                </div>
                <div class="statistics-card">
                    <span>Sedang dipinjam</span>
                    <strong>{{ number_format($statistik['sedangDipinjam']) }}</strong>
                </div>
                <div class="statistics-card">
                    <span>Sudah dikembalikan</span>
                    <strong>{{ number_format($statistik['sudahDikembalikan']) }}</strong>
                </div>
            </div>

            <div class="statistics-chart">
                <div class="chart-heading">
                    <div>
                        <h4>Tren Kit Paling Banyak Dipinjam</h4>
                        <p class="text-muted">Jumlah unit per hari untuk 5 kit teratas dalam periode ini.</p>
                    </div>
                    @if ($kitTerpopuler->isNotEmpty())
                        <span class="text-muted">Teratas: <strong>{{ $kitTerpopuler->first()->alat?->nama_alat ?? 'Kit tidak tersedia' }}</strong></span>
                    @endif
                </div>
                @if (count($grafikDatasets))
                    <div class="statistics-chart-canvas">
                        <canvas id="peminjaman-chart" aria-label="Grafik tren peminjaman lima kit terpopuler" role="img"></canvas>
                    </div>
                @else
                    <div class="statistics-empty">Belum ada transaksi peminjaman pada periode ini.</div>
                @endif
            </div>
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
                            <td>{{ $semuaPinjam->firstItem() + $index }}</td>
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
        @if ($semuaPinjam->hasPages())
            {{ $semuaPinjam->links('pagination::bootstrap-3') }}
        @endif
    </div>
</div>

@push('scripts')
@if (count($grafikDatasets))
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const chartCanvas = document.getElementById('peminjaman-chart');

        if (window.Chart && chartCanvas) {
            new Chart(chartCanvas, {
                type: 'line',
                data: {
                    labels: @json($grafikLabels),
                    datasets: @json($grafikDatasets),
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { intersect: false, mode: 'index' },
                    scales: {
                        y: { beginAtZero: true, ticks: { precision: 0 } },
                    },
                    plugins: {
                        legend: { position: 'bottom' },
                    },
                },
            });
        }
    </script>
@endif
@endpush
@endsection