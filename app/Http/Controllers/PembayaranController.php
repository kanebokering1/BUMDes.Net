<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Tagihan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PembayaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Pembayaran::with(['tagihan.langganan.pelanggan', 'verifiedBy']);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('no_referensi', 'like', "%{$search}%")
                  ->orWhere('nama_pengirim', 'like', "%{$search}%")
                  ->orWhereHas('tagihan.langganan.pelanggan', function($q2) use ($search) {
                      $q2->where('nama', 'like', "%{$search}%");
                  });
            });
        }

        // Filter status verifikasi
        if ($request->filled('status_verifikasi')) {
            $query->where('status_verifikasi', $request->status_verifikasi);
        }

        // Filter metode pembayaran
        if ($request->filled('metode_pembayaran')) {
            $query->where('metode_pembayaran', $request->metode_pembayaran);
        }

        // Filter tanggal
        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal_pembayaran', '>=', $request->tanggal_dari);
        }
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal_pembayaran', '<=', $request->tanggal_sampai);
        }

        $pembayaran = $query->latest('tanggal_pembayaran')->paginate(15)->withQueryString();

        return view('pembayaran.index', compact('pembayaran'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        // Get tagihan yang belum lunas
        $tagihanList = Tagihan::where('status_pembayaran', '!=', 'lunas')
            ->with(['langganan.pelanggan', 'langganan.paket'])
            ->orderBy('tanggal_jatuh_tempo', 'asc')
            ->get();

        // Pre-select tagihan if provided
        $selectedTagihan = $request->get('tagihan');

        return view('pembayaran.create', compact('tagihanList', 'selectedTagihan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_tagihan' => 'required|exists:tagihan,id_tagihan',
            'no_referensi' => 'nullable|string|max:100|unique:pembayaran,no_referensi',
            'metode_pembayaran' => 'required|in:tunai,transfer_bank,e_wallet,qris,virtual_account',
            'bank_tujuan' => 'nullable|string|max:100',
            'no_rekening' => 'nullable|string|max:50',
            'nama_pengirim' => 'nullable|string|max:100',
            'tanggal_pembayaran' => 'required|date',
            'jumlah_bayar' => 'required|numeric|min:1',
            'bukti_transfer' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status_verifikasi' => 'required|in:pending,verified,rejected',
            'catatan_verifikasi' => 'nullable|string',
        ]);

        // Auto-generate no_referensi if not provided
        if (empty($validated['no_referensi'])) {
            $validated['no_referensi'] = 'PAY-' . strtoupper(Str::random(10));
        }

        // Upload bukti transfer
        if ($request->hasFile('bukti_transfer')) {
            $validated['bukti_transfer'] = $request->file('bukti_transfer')->store('bukti-transfer', 'public');
        }

        Pembayaran::create($validated);

        return redirect()->route('pembayaran.index')
            ->with('success', 'Pembayaran berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pembayaran $pembayaran)
    {
        $pembayaran->load(['tagihan.langganan.pelanggan', 'tagihan.langganan.paket', 'verifiedBy']);
        return view('pembayaran.show', compact('pembayaran'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pembayaran $pembayaran)
    {
        $tagihanList = Tagihan::where('status_pembayaran', '!=', 'lunas')
            ->orWhere('id_tagihan', $pembayaran->id_tagihan)
            ->with(['langganan.pelanggan', 'langganan.paket'])
            ->orderBy('tanggal_jatuh_tempo', 'asc')
            ->get();

        return view('pembayaran.edit', compact('pembayaran', 'tagihanList'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pembayaran $pembayaran)
    {
        $validated = $request->validate([
            'id_tagihan' => 'required|exists:tagihan,id_tagihan',
            'no_referensi' => 'nullable|string|max:100|unique:pembayaran,no_referensi,' . $pembayaran->id_pembayaran . ',id_pembayaran',
            'metode_pembayaran' => 'required|in:tunai,transfer_bank,e_wallet,qris,virtual_account',
            'bank_tujuan' => 'nullable|string|max:100',
            'no_rekening' => 'nullable|string|max:50',
            'nama_pengirim' => 'nullable|string|max:100',
            'tanggal_pembayaran' => 'required|date',
            'jumlah_bayar' => 'required|numeric|min:1',
            'bukti_transfer' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status_verifikasi' => 'required|in:pending,verified,rejected',
            'catatan_verifikasi' => 'nullable|string',
        ]);

        // Upload bukti transfer baru
        if ($request->hasFile('bukti_transfer')) {
            // Delete old bukti transfer
            if ($pembayaran->bukti_transfer) {
                Storage::disk('public')->delete($pembayaran->bukti_transfer);
            }
            $validated['bukti_transfer'] = $request->file('bukti_transfer')->store('bukti-transfer', 'public');
        }

        $pembayaran->update($validated);

        return redirect()->route('pembayaran.index')
            ->with('success', 'Pembayaran berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pembayaran $pembayaran)
    {
        // Delete bukti transfer jika ada
        if ($pembayaran->bukti_transfer) {
            Storage::disk('public')->delete($pembayaran->bukti_transfer);
        }

        $pembayaran->delete();

        return redirect()->route('pembayaran.index')
            ->with('success', 'Pembayaran berhasil dihapus.');
    }

    /**
     * Verify pembayaran
     */
    public function verify(Request $request, Pembayaran $pembayaran)
    {
        $validated = $request->validate([
            'status_verifikasi' => 'required|in:verified,rejected',
            'catatan_verifikasi' => 'nullable|string',
        ]);

        $pembayaran->update([
            'status_verifikasi' => $validated['status_verifikasi'],
            'catatan_verifikasi' => $validated['catatan_verifikasi'] ?? null,
            'verified_by' => auth()->id(),
            'verified_at' => now(),
        ]);

        // Update status tagihan jika verified
        if ($validated['status_verifikasi'] === 'verified') {
            $tagihan = $pembayaran->tagihan;
            $totalPembayaran = $tagihan->pembayaran()
                ->where('status_verifikasi', 'verified')
                ->sum('jumlah_bayar');
            
            if ($totalPembayaran >= $tagihan->total_tagihan) {
                $tagihan->update(['status_pembayaran' => 'lunas']);
            } else {
                $tagihan->update(['status_pembayaran' => 'dibayar_sebagian']);
            }
        }

        $status = $validated['status_verifikasi'] === 'verified' ? 'Terverifikasi' : 'Ditolak';
        
        return redirect()->back()
            ->with('success', "Pembayaran berhasil {$status}.");
    }
}
