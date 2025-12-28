<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use App\Models\Pelanggan;
use App\Models\Langganan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Laporan::with('dibuatOleh');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('judul', 'like', "%{$search}%");
        }

        // Filter tipe
        if ($request->filled('tipe_laporan')) {
            $query->where('tipe_laporan', $request->tipe_laporan);
        }

        // Filter tahun
        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }

        // Filter periode
        if ($request->filled('periode_dari')) {
            $query->whereDate('periode_selesai', '>=', $request->periode_dari);
        }
        if ($request->filled('periode_sampai')) {
            $query->whereDate('periode_mulai', '<=', $request->periode_sampai);
        }

        $laporan = $query->latest('tanggal_dibuat')->paginate(15)->withQueryString();

        return view('laporan.index', compact('laporan'));
    }

    /**
     * Generate laporan keuangan berdasarkan periode
     */
    public function generateKeuangan(Request $request)
    {
        $request->validate([
            'periode_mulai' => 'required|date',
            'periode_selesai' => 'required|date|after_or_equal:periode_mulai',
            'tipe_laporan' => 'required|in:harian,mingguan,bulanan,tahunan,custom',
        ]);

        $periodeMulai = $request->periode_mulai;
        $periodeSelesai = $request->periode_selesai;
        $tipeLaporan = $request->tipe_laporan;

        // Calculate tahun dan bulan
        $tahun = date('Y', strtotime($periodeMulai));
        $bulan = in_array($tipeLaporan, ['bulanan', 'custom']) ? date('n', strtotime($periodeMulai)) : null;

        // Get data pembayaran verified
        $pembayaran = Pembayaran::where('status_verifikasi', 'verified')
            ->whereBetween('tanggal_pembayaran', [$periodeMulai, $periodeSelesai])
            ->with(['tagihan.langganan.pelanggan', 'tagihan.langganan.paket'])
            ->get();

        // Get data tagihan
        $tagihan = Tagihan::whereBetween('tanggal_tagihan', [$periodeMulai, $periodeSelesai])
            ->with(['langganan.pelanggan', 'langganan.paket'])
            ->get();

        // Get data pelanggan aktif
        $pelangganAktif = Langganan::where('status', 'aktif')
            ->whereHas('tagihan', function($q) use ($periodeMulai, $periodeSelesai) {
                $q->whereBetween('tanggal_tagihan', [$periodeMulai, $periodeSelesai]);
            })
            ->distinct('id_pelanggan')
            ->count('id_pelanggan');

        // Get pelanggan baru
        $pelangganBaru = Pelanggan::whereBetween('tanggal_daftar', [$periodeMulai, $periodeSelesai])
            ->count();

        // Calculate statistics
        $totalPembayaran = $pembayaran->sum('jumlah_bayar');
        $totalTagihan = $tagihan->sum('jumlah_tagihan');
        $totalTerbayar = $pembayaran->sum('jumlah_bayar');
        $totalTransaksi = $pembayaran->count();

        // Group by metode pembayaran
        $pembayaranByMetode = $pembayaran->groupBy('metode_pembayaran')
            ->map(function($group) {
                return $group->sum('jumlah_bayar');
            })->toArray();

        // Prepare data detail
        $dataDetail = [
            'pembayaran_by_metode' => $pembayaranByMetode,
            'total_lunas' => $tagihan->where('status_pembayaran', 'lunas')->count(),
            'total_belum_lunas' => $tagihan->where('status_pembayaran', '!=', 'lunas')->count(),
        ];

        // Save as laporan
        $laporan = Laporan::create([
            'judul' => 'Laporan Keuangan ' . date('d/m/Y', strtotime($periodeMulai)) . ' - ' . date('d/m/Y', strtotime($periodeSelesai)),
            'tipe_laporan' => $tipeLaporan,
            'periode_mulai' => $periodeMulai,
            'periode_selesai' => $periodeSelesai,
            'tahun' => $tahun,
            'bulan' => $bulan,
            'total_pendapatan' => $totalPembayaran,
            'total_tagihan' => $totalTagihan,
            'total_terbayar' => $totalTerbayar,
            'total_transaksi' => $totalTransaksi,
            'jumlah_pelanggan_aktif' => $pelangganAktif,
            'jumlah_pelanggan_baru' => $pelangganBaru,
            'data_detail' => $dataDetail,
            'dibuat_oleh' => auth()->id(),
        ]);

        return view('laporan.keuangan', compact(
            'laporan',
            'pembayaran',
            'tagihan',
            'periodeMulai',
            'periodeSelesai',
            'totalPembayaran',
            'totalTagihan',
            'totalTerbayar',
            'totalTransaksi',
            'pelangganAktif',
            'pelangganBaru',
            'pembayaranByMetode'
        ));
    }

    /**
     * Display the specified resource.
     */
    public function show(Laporan $laporan)
    {
        $laporan->load('dibuatOleh');
        return view('laporan.show', compact('laporan'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Laporan $laporan)
    {
        $laporan->delete();

        return redirect()->route('laporan.index')
            ->with('success', 'Laporan berhasil dihapus.');
    }

    /**
     * Show form to generate laporan keuangan
     */
    public function createKeuangan()
    {
        return view('laporan.create-keuangan');
    }

    /**
     * Generate laporan pelanggan
     */
    public function generatePelanggan(Request $request)
    {
        $periodeMulai = $request->periode_mulai ?? date('Y-m-01');
        $periodeSelesai = $request->periode_selesai ?? date('Y-m-t');

        $query = Pelanggan::with(['langganan.paket', 'langganan.tagihan']);

        // Get pelanggan aktif
        $pelangganAktif = Langganan::where('status', 'aktif')
            ->distinct('id_pelanggan')
            ->count('id_pelanggan');

        // Get pelanggan baru
        $pelangganBaru = Pelanggan::whereBetween('tanggal_daftar', [$periodeMulai, $periodeSelesai])
            ->count();

        $pelanggan = $query->get();

        // Calculate statistics
        $totalPelanggan = $pelanggan->count();
        $pelangganTerverifikasi = $pelanggan->where('status_verifikasi', 'verified')->count();

        // Calculate tahun
        $tahun = date('Y', strtotime($periodeMulai));

        // Save as laporan
        $laporan = Laporan::create([
            'judul' => 'Laporan Pelanggan ' . date('d/m/Y', strtotime($periodeMulai)) . ' - ' . date('d/m/Y', strtotime($periodeSelesai)),
            'tipe_laporan' => 'custom',
            'periode_mulai' => $periodeMulai,
            'periode_selesai' => $periodeSelesai,
            'tahun' => $tahun,
            'bulan' => null,
            'total_pendapatan' => 0,
            'total_tagihan' => 0,
            'total_terbayar' => 0,
            'total_transaksi' => 0,
            'jumlah_pelanggan_aktif' => $pelangganAktif,
            'jumlah_pelanggan_baru' => $pelangganBaru,
            'data_detail' => [
                'total_pelanggan' => $totalPelanggan,
                'pelanggan_terverifikasi' => $pelangganTerverifikasi,
            ],
            'dibuat_oleh' => auth()->id(),
        ]);

        return view('laporan.pelanggan', compact(
            'laporan',
            'pelanggan',
            'periodeMulai',
            'periodeSelesai',
            'totalPelanggan',
            'pelangganAktif',
            'pelangganTerverifikasi',
            'pelangganBaru'
        ));
    }

    /**
     * Show form to generate laporan pelanggan
     */
    public function createPelanggan()
    {
        return view('laporan.create-pelanggan');
    }
}
