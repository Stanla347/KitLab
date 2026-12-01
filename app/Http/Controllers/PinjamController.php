<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Pinjam;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PinjamController extends Controller
{
    // 1. Menampilkan halaman Katalog Kit Praktikum + Fitur Pencarian (?cari=)
    public function katalog(Request $request): View
    {
        $kataKunci = $request->input('cari');

        $daftarAlat = Alat::when($kataKunci, function ($query, $kataKunci) {
            return $query->where('nama_alat', 'like', '%'.$kataKunci.'%')
                ->orWhere('deskripsi', 'like', '%'.$kataKunci.'%');
        })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('katalog', compact('daftarAlat', 'kataKunci'));
    }

    // 2. Memproses peminjaman mandiri dengan transaksi atomik (Anti-Minus)
    public function prosesPinjam(Request $request, $alat_id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
            'durasi_hari' => 'required|integer|min:1|max:30',
        ]);

        try {
            DB::transaction(function () use ($request, $alat_id) {
                // Kunci baris data alat selama transaksi berlangsung agar tidak bentrok
                $alat = Alat::lockForUpdate()->findOrFail($alat_id);

                $jumlahPinjam = (int) $request->input('jumlah');
                $durasiHari = (int) $request->input('durasi_hari');

                // Validasi ketat: tolak jika jumlah pinjam melebihi stok tersedia
                if ($alat->stok_tersedia < $jumlahPinjam) {
                    throw new \Exception('Stok kit tidak mencukupi! Sisa stok saat ini: '.$alat->stok_tersedia.' unit.');
                }

                // Hitung total biaya sewa
                $totalBiaya = $alat->harga_sewa * $jumlahPinjam * $durasiHari;

                // Simpan catatan peminjaman ke tabel `pinjam`
                Pinjam::create([
                    'user_id' => Auth::id(),
                    'alat_id' => $alat->id,
                    'jumlah' => $jumlahPinjam,
                    'durasi_hari' => $durasiHari,
                    'total_biaya' => $totalBiaya,
                    'status' => 'dipinjam',
                ]);

                // Kurangi stok tersedia di tabel `alat`
                $alat->update([
                    'stok_tersedia' => $alat->stok_tersedia - $jumlahPinjam,
                ]);

            });

            return redirect('/katalog')->with('sukses', 'Peminjaman kit berhasil dicatat! Silakan ambil kit di ruang lab.');

        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    // 3. POV Mahasiswa: Menampilkan riwayat peminjaman milik akun yang sedang login
    public function riwayatSaya()
    {
        $daftarPinjam = Pinjam::with('alat')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('riwayat', compact('daftarPinjam'));
    }

    // 4. POV Admin: Menampilkan seluruh data peminjaman dari semua mahasiswa
    public function dataAdmin(Request $request): View
    {
        $request->validate([
            'periode' => 'nullable|in:7,30,90',
        ]);

        $jumlahHari = (int) ($request->input('periode') ?: 30);
        $akhirPeriode = now()->endOfDay();
        $awalPeriode = now()->startOfDay()->subDays($jumlahHari - 1);
        $rentangTanggal = [$awalPeriode, $akhirPeriode];

        $peminjamanPeriode = Pinjam::whereBetween('created_at', $rentangTanggal);
        $kitTerpopuler = (clone $peminjamanPeriode)
            ->select('alat_id')
            ->selectRaw('SUM(jumlah) as total_unit')
            ->with('alat:id,nama_alat')
            ->groupBy('alat_id')
            ->orderByDesc('total_unit')
            ->limit(5)
            ->get();

        $dataGrafik = collect();
        if ($kitTerpopuler->isNotEmpty()) {
            $dataGrafik = Pinjam::query()
                ->selectRaw('DATE(created_at) as tanggal, alat_id, SUM(jumlah) as total_unit')
                ->whereBetween('created_at', $rentangTanggal)
                ->whereIn('alat_id', $kitTerpopuler->pluck('alat_id'))
                ->groupByRaw('DATE(created_at), alat_id')
                ->get()
                ->keyBy(fn ($item) => $item->tanggal.':'.$item->alat_id);
        }

        $tanggalGrafik = collect(range(0, $jumlahHari - 1))
            ->map(fn ($hari) => $awalPeriode->copy()->addDays($hari));
        $warnaGrafik = ['#D10024', '#2B7A78', '#F0A202', '#457B9D', '#6A4C93'];
        $grafikDatasets = $kitTerpopuler->values()->map(function ($kit, $index) use ($dataGrafik, $tanggalGrafik, $warnaGrafik) {
            return [
                'label' => $kit->alat?->nama_alat ?? 'Kit #'.$kit->alat_id,
                'data' => $tanggalGrafik->map(function ($tanggal) use ($dataGrafik, $kit) {
                    $rekap = $dataGrafik->get($tanggal->format('Y-m-d').':'.$kit->alat_id);

                    return $rekap ? (int) $rekap->total_unit : 0;
                })->all(),
                'borderColor' => $warnaGrafik[$index],
                'backgroundColor' => $warnaGrafik[$index],
                'tension' => 0.3,
            ];
        });

        $semuaPinjam = Pinjam::with(['user', 'alat'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $statistik = [
            'totalUnit' => (clone $peminjamanPeriode)->sum('jumlah'),
            'totalTransaksi' => (clone $peminjamanPeriode)->count(),
            'sedangDipinjam' => Pinjam::where('status', 'dipinjam')->count(),
            'sudahDikembalikan' => Pinjam::where('status', 'dikembalikan')->count(),
        ];

        return view('admin.pinjam.index', [
            'semuaPinjam' => $semuaPinjam,
            'statistik' => $statistik,
            'periode' => $jumlahHari,
            'grafikLabels' => $tanggalGrafik->map(fn ($tanggal) => $tanggal->format('d/m'))->all(),
            'grafikDatasets' => $grafikDatasets->all(),
            'kitTerpopuler' => $kitTerpopuler,
        ]);
    }

    // 5. POV Admin: Memverifikasi pengembalian kit & mengembalikan stok alat
    public function kembalikan($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $pinjam = Pinjam::lockForUpdate()->findOrFail($id);

                // Cegah pengembalian ganda jika statusnya sudah 'dikembalikan'
                if ($pinjam->status === 'dikembalikan') {
                    throw new \Exception('Transaksi ini sudah berstatus dikembalikan.');
                }

                // Ubah status peminjaman menjadi 'dikembalikan'
                $pinjam->update([
                    'status' => 'dikembalikan',
                ]);

                // Tambahkan kembali stok ke tabel `alat`
                $alat = Alat::lockForUpdate()->findOrFail($pinjam->alat_id);
                $alat->update([
                    'stok_tersedia' => $alat->stok_tersedia + $pinjam->jumlah,
                ]);
            });

            return redirect('/admin/pinjam')->with('sukses', 'Kit berhasil diverifikasi kembali dan stok unit telah ditambahkan!');

        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    // 6. SESSION CART: Menambahkan kit ke keranjang sementara di Session
    public function tambahKeranjang(Request $request, $alat_id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
            'durasi_hari' => 'required|integer|min:1|max:30',
        ]);

        $alat = Alat::findOrFail($alat_id);
        $jumlahBaru = (int) $request->input('jumlah');
        $durasiHari = (int) $request->input('durasi_hari');

        // Ambil keranjang yang sudah ada di session (jika belum ada, buat array kosong)
        $keranjang = session()->get('keranjang', []);

        // Hitung total unit jika kit ini sudah pernah masuk keranjang sebelumnya
        $jumlahSudahAda = isset($keranjang[$alat_id]) ? $keranjang[$alat_id]['jumlah'] : 0;
        $totalDiinginkan = $jumlahSudahAda + $jumlahBaru;

        if ($totalDiinginkan > $alat->stok_tersedia) {
            return back()->with('error', 'Jumlah melebihi stok tersedia ('.$alat->stok_tersedia.' unit).');
        }

        $keranjang[$alat_id] = [
            'alat_id' => $alat->id,
            'nama_alat' => $alat->nama_alat,
            'harga_sewa' => $alat->harga_sewa,
            'jumlah' => $totalDiinginkan,
            'durasi_hari' => $durasiHari,
        ];

        // Simpan kembali array keranjang ke Session
        session()->put('keranjang', $keranjang);

        return redirect('/keranjang')->with('sukses', $alat->nama_alat.' berhasil ditambahkan ke keranjang!');
    }

    // 7. SESSION CART: Menampilkan halaman daftar keranjang peminjaman
    public function lihatKeranjang()
    {
        $keranjang = session()->get('keranjang', []);

        return view('keranjang', compact('keranjang'));
    }

    // 8. SESSION CART: Menghapus 1 item dari keranjang Session
    public function hapusKeranjang($alat_id)
    {
        $keranjang = session()->get('keranjang', []);

        if (isset($keranjang[$alat_id])) {
            unset($keranjang[$alat_id]);
            session()->put('keranjang', $keranjang);
        }

        return redirect('/keranjang')->with('sukses', 'Item berhasil dihapus dari keranjang.');
    }

    // 9. CHECKOUT: Memproses semua isi keranjang ke database & mengurangi stok
    public function checkout()
    {
        $keranjang = session()->get('keranjang', []);

        if (empty($keranjang)) {
            return redirect('/katalog')->with('error', 'Keranjang peminjaman masih kosong.');
        }

        try {
            DB::transaction(function () use ($keranjang) {
                foreach ($keranjang as $item) {
                    $alat = Alat::lockForUpdate()->findOrFail($item['alat_id']);

                    if ($alat->stok_tersedia < $item['jumlah']) {
                        throw new \Exception('Stok '.$alat->nama_alat.' tidak mencukupi! Sisa stok: '.$alat->stok_tersedia.' unit.');
                    }

                    $totalBiaya = $alat->harga_sewa * $item['jumlah'] * $item['durasi_hari'];

                    Pinjam::create([
                        'user_id' => Auth::id(),
                        'alat_id' => $alat->id,
                        'jumlah' => $item['jumlah'],
                        'durasi_hari' => $item['durasi_hari'],
                        'total_biaya' => $totalBiaya,
                        'status' => 'dipinjam',
                    ]);

                    $alat->update([
                        'stok_tersedia' => $alat->stok_tersedia - $item['jumlah'],
                    ]);
                }
            });

            // Kosongkan session keranjang setelah checkout sukses
            session()->forget('keranjang');

            return redirect('/riwayat')->with('sukses', 'Checkout berhasil! Seluruh kit dalam keranjang telah dicatat.');

        } catch (\Exception $e) {
            return redirect('/keranjang')->with('error', $e->getMessage());
        }
    }
}
