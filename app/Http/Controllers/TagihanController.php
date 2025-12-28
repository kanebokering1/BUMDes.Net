<?php

namespace App\Http\Controllers;

use App\Models\Tagihan;
use App\Models\Langganan;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class TagihanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Tagihan::with(['langganan.pelanggan', 'langganan.paket']);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('langganan.pelanggan', function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('akun', 'like', "%{$search}%");
            });
        }

        // Filter status
        if ($request->filled('status_pembayaran')) {
            $query->where('status_pembayaran', $request->status_pembayaran);
        }

        // Filter periode
        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }
        if ($request->filled('bulan')) {
            $query->where('bulan', $request->bulan);
        }

        $tagihan = $query->latest('tanggal_tagihan')->paginate(15)->withQueryString();
        
        // Get years for filter
        $years = Tagihan::select(DB::raw('DISTINCT tahun'))
            ->orderBy('tahun', 'desc')
            ->pluck('tahun');

        return view('tagihan.index', compact('tagihan', 'years'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        // Get active langganan
        $langgananList = Langganan::where('status', 'aktif')
            ->with(['pelanggan', 'paket'])
            ->orderBy('tanggal_order', 'desc')
            ->get();

        // Pre-select langganan if provided
        $selectedLangganan = $request->get('langganan');

        return view('tagihan.create', compact('langgananList', 'selectedLangganan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_langganan' => 'required|exists:langganan,id_langganan',
            'tahun' => 'required|integer|min:2020|max:2100',
            'bulan' => 'required|integer|min:1|max:12',
            'jumlah_tagihan' => 'required|numeric|min:0',
            'denda' => 'nullable|numeric|min:0',
            'tanggal_tagihan' => 'required|date',
            'tanggal_jatuh_tempo' => 'required|date|after_or_equal:tanggal_tagihan',
            'status_pembayaran' => 'required|in:belum_bayar,dibayar_sebagian,lunas,kadaluarsa',
            'keterangan' => 'nullable|string',
        ]);

        // Get langganan untuk ambil harga paket
        $langganan = Langganan::findOrFail($validated['id_langganan']);
        
        // Auto-set jumlah_tagihan dari harga paket jika kosong atau 0
        if (empty($validated['jumlah_tagihan']) || $validated['jumlah_tagihan'] == 0) {
            $validated['jumlah_tagihan'] = $langganan->paket->harga;
        }

        // Auto-generate periode_label
        $bulanNama = Carbon::create($validated['tahun'], $validated['bulan'], 1)->locale('id')->monthName;
        $validated['periode_label'] = $bulanNama . ' ' . $validated['tahun'];

        // Set default denda jika kosong
        if (empty($validated['denda'])) {
            $validated['denda'] = 0;
        }

        Tagihan::create($validated);

        return redirect()->route('tagihan.index')
            ->with('success', 'Tagihan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Tagihan $tagihan)
    {
        $tagihan->load(['langganan.pelanggan', 'langganan.paket', 'pembayaran.verifiedBy']);
        return view('tagihan.show', compact('tagihan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tagihan $tagihan)
    {
        $langgananList = Langganan::where('status', 'aktif')
            ->with(['pelanggan', 'paket'])
            ->orderBy('tanggal_order', 'desc')
            ->get();

        return view('tagihan.edit', compact('tagihan', 'langgananList'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tagihan $tagihan)
    {
        $validated = $request->validate([
            'id_langganan' => 'required|exists:langganan,id_langganan',
            'tahun' => 'required|integer|min:2020|max:2100',
            'bulan' => 'required|integer|min:1|max:12',
            'jumlah_tagihan' => 'required|numeric|min:0',
            'denda' => 'nullable|numeric|min:0',
            'tanggal_tagihan' => 'required|date',
            'tanggal_jatuh_tempo' => 'required|date|after_or_equal:tanggal_tagihan',
            'status_pembayaran' => 'required|in:belum_bayar,dibayar_sebagian,lunas,kadaluarsa',
            'keterangan' => 'nullable|string',
        ]);

        // Auto-generate periode_label
        $bulanNama = Carbon::create($validated['tahun'], $validated['bulan'], 1)->locale('id')->monthName;
        $validated['periode_label'] = $bulanNama . ' ' . $validated['tahun'];

        // Set default denda jika kosong
        if (empty($validated['denda'])) {
            $validated['denda'] = 0;
        }

        $tagihan->update($validated);

        return redirect()->route('tagihan.index')
            ->with('success', 'Tagihan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tagihan $tagihan)
    {
        // Check if tagihan has pembayaran
        if ($tagihan->pembayaran()->count() > 0) {
            return redirect()->route('tagihan.index')
                ->with('error', 'Tagihan tidak dapat dihapus karena masih memiliki pembayaran.');
        }

        $tagihan->delete();

        return redirect()->route('tagihan.index')
            ->with('success', 'Tagihan berhasil dihapus.');
    }
}
