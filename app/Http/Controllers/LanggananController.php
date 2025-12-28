<?php

namespace App\Http\Controllers;

use App\Models\Langganan;
use App\Models\Pelanggan;
use App\Models\PaketInternet;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LanggananController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Langganan::with(['pelanggan', 'paket', 'user']);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('pelanggan', function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('akun', 'like', "%{$search}%");
            });
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter paket
        if ($request->filled('id_paket')) {
            $query->where('id_paket', $request->id_paket);
        }

        $langganan = $query->latest('tanggal_order')->paginate(15)->withQueryString();
        $paketList = PaketInternet::where('is_active', true)->get();

        return view('langganan.index', compact('langganan', 'paketList'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $pelangganList = Pelanggan::where('is_active', true)
            ->where('status_verifikasi', 'verified')
            ->orderBy('nama')
            ->get();
        
        $paketList = PaketInternet::where('is_active', true)->orderBy('harga')->get();

        // Pre-select pelanggan if provided
        $selectedPelanggan = $request->get('pelanggan');

        return view('langganan.create', compact('pelangganList', 'paketList', 'selectedPelanggan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_pelanggan' => 'required|exists:pelanggan,id_pelanggan',
            'id_paket' => 'required|exists:paket_internet,id_paket',
            'tanggal_order' => 'required|date',
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_berakhir' => 'nullable|date|after:tanggal_mulai',
            'status' => 'required|in:pending,aktif,suspend,expired,batal',
            'catatan' => 'nullable|string',
        ]);

        // Auto-calculate tanggal_berakhir based on paket (if not provided)
        if (empty($validated['tanggal_berakhir']) && $validated['status'] === 'aktif') {
            $validated['tanggal_berakhir'] = Carbon::parse($validated['tanggal_mulai'])->addMonth();
        }

        $validated['created_by'] = auth()->id();

        Langganan::create($validated);

        return redirect()->route('langganan.index')
            ->with('success', 'Langganan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Langganan $langganan)
    {
        $langganan->load(['pelanggan', 'paket', 'user', 'tagihan.pembayaran']);
        return view('langganan.show', compact('langganan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Langganan $langganan)
    {
        $pelangganList = Pelanggan::where('is_active', true)
            ->where('status_verifikasi', 'verified')
            ->orderBy('nama')
            ->get();
        
        $paketList = PaketInternet::where('is_active', true)->orderBy('harga')->get();

        return view('langganan.edit', compact('langganan', 'pelangganList', 'paketList'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Langganan $langganan)
    {
        $validated = $request->validate([
            'id_pelanggan' => 'required|exists:pelanggan,id_pelanggan',
            'id_paket' => 'required|exists:paket_internet,id_paket',
            'tanggal_order' => 'required|date',
            'tanggal_mulai' => 'required|date',
            'tanggal_berakhir' => 'nullable|date|after:tanggal_mulai',
            'status' => 'required|in:pending,aktif,suspend,expired,batal',
            'catatan' => 'nullable|string',
        ]);

        $langganan->update($validated);

        return redirect()->route('langganan.index')
            ->with('success', 'Langganan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Langganan $langganan)
    {
        // Check if langganan has tagihan
        if ($langganan->tagihan()->count() > 0) {
            return redirect()->route('langganan.index')
                ->with('error', 'Langganan tidak dapat dihapus karena masih memiliki tagihan.');
        }

        $langganan->delete();

        return redirect()->route('langganan.index')
            ->with('success', 'Langganan berhasil dihapus.');
    }

    /**
     * Aktifkan langganan
     */
    public function activate(Langganan $langganan)
    {
        $langganan->update([
            'status' => 'aktif',
            'tanggal_mulai' => $langganan->tanggal_mulai ?? now(),
            'tanggal_berakhir' => $langganan->tanggal_berakhir ?? now()->addMonth(),
        ]);

        return redirect()->back()
            ->with('success', 'Langganan berhasil diaktifkan.');
    }

    /**
     * Suspend langganan
     */
    public function suspend(Langganan $langganan)
    {
        $langganan->update(['status' => 'suspend']);

        return redirect()->back()
            ->with('success', 'Langganan berhasil ditangguhkan.');
    }

    /**
     * Resume langganan (dari suspend ke aktif)
     */
    public function resume(Langganan $langganan)
    {
        $langganan->update(['status' => 'aktif']);

        return redirect()->back()
            ->with('success', 'Langganan berhasil diaktifkan kembali.');
    }
}
