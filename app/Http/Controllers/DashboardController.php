<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Langganan;
use App\Models\Tagihan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik utama
        $stats = [
            'total_pelanggan' => Pelanggan::where('is_active', true)->count(),
            'pelanggan_aktif' => Langganan::where('status', 'aktif')->count(),
            'tagihan_belum_bayar' => Tagihan::where('status_pembayaran', 'belum_bayar')->count(),
            'pendapatan_bulan_ini' => Pembayaran::where('status_verifikasi', 'verified')
                ->whereMonth('tanggal_pembayaran', now()->month)
                ->whereYear('tanggal_pembayaran', now()->year)
                ->sum('jumlah_bayar'),
        ];

        // Tagihan jatuh tempo hari ini
        $tagihan_jatuh_tempo = Tagihan::with(['langganan.pelanggan', 'langganan.paket'])
            ->where('tanggal_jatuh_tempo', '<=', now())
            ->where('status_pembayaran', '!=', 'lunas')
            ->orderBy('tanggal_jatuh_tempo', 'asc')
            ->limit(5)
            ->get();

        // Pelanggan baru bulan ini
        $pelanggan_baru = Pelanggan::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Pembayaran terakhir
        $pembayaran_terakhir = Pembayaran::with(['tagihan.langganan.pelanggan'])
            ->where('status_verifikasi', 'verified')
            ->orderBy('tanggal_pembayaran', 'desc')
            ->limit(5)
            ->get();

        // Grafik pendapatan 6 bulan terakhir
        $pendapatan_bulanan = Pembayaran::select(
                DB::raw('YEAR(tanggal_pembayaran) as tahun'),
                DB::raw('MONTH(tanggal_pembayaran) as bulan'),
                DB::raw('SUM(jumlah_bayar) as total')
            )
            ->where('status_verifikasi', 'verified')
            ->where('tanggal_pembayaran', '>=', now()->subMonths(5)->startOfMonth())
            ->groupBy('tahun', 'bulan')
            ->orderBy('tahun', 'asc')
            ->orderBy('bulan', 'asc')
            ->get();

        return view('dashboard.index', compact(
            'stats',
            'tagihan_jatuh_tempo',
            'pelanggan_baru',
            'pembayaran_terakhir',
            'pendapatan_bulanan'
        ));
    }
}
