<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class PelangganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Pelanggan::query();

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('akun', 'like', "%{$search}%")
                  ->orWhere('no_hp', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%");
            });
        }

        // Filter status verifikasi
        if ($request->filled('status_verifikasi')) {
            $query->where('status_verifikasi', $request->status_verifikasi);
        }

        // Filter active
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        $pelanggan = $query->latest()->paginate(15)->withQueryString();

        return view('pelanggan.index', compact('pelanggan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pelanggan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'akun' => 'required|string|max:50|unique:pelanggan,akun',
            'password' => 'nullable|string|max:50',
            'alamat' => 'nullable|string|max:200',
            'no_hp' => 'nullable|string|max:30',
            'nik' => 'nullable|string|max:20|unique:pelanggan,nik',
            'foto_ktp' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'tanggal_daftar' => 'required|date',
            'is_active' => 'boolean',
            'status_verifikasi' => 'required|in:pending,verified,rejected',
            'catatan' => 'nullable|string',
        ]);

        // Generate password jika tidak diisi
        if (empty($validated['password'])) {
            $validated['password'] = Str::random(8);
        }

        // Upload foto KTP
        if ($request->hasFile('foto_ktp')) {
            $validated['foto_ktp'] = $request->file('foto_ktp')->store('ktp', 'public');
        }

        $validated['is_active'] = $request->has('is_active');

        Pelanggan::create($validated);

        return redirect()->route('pelanggan.index')
            ->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pelanggan $pelanggan)
    {
        $pelanggan->load(['langganan.paket', 'notifikasi']);
        return view('pelanggan.show', compact('pelanggan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pelanggan $pelanggan)
    {
        return view('pelanggan.edit', compact('pelanggan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pelanggan $pelanggan)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'akun' => 'required|string|max:50|unique:pelanggan,akun,' . $pelanggan->id_pelanggan . ',id_pelanggan',
            'password' => 'nullable|string|max:50',
            'alamat' => 'nullable|string|max:200',
            'no_hp' => 'nullable|string|max:30',
            'nik' => 'nullable|string|max:20|unique:pelanggan,nik,' . $pelanggan->id_pelanggan . ',id_pelanggan',
            'foto_ktp' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'tanggal_daftar' => 'required|date',
            'is_active' => 'boolean',
            'status_verifikasi' => 'required|in:pending,verified,rejected',
            'catatan' => 'nullable|string',
        ]);

        // Update password hanya jika diisi
        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        // Upload foto KTP
        if ($request->hasFile('foto_ktp')) {
            // Delete old photo
            if ($pelanggan->foto_ktp) {
                Storage::disk('public')->delete($pelanggan->foto_ktp);
            }
            $validated['foto_ktp'] = $request->file('foto_ktp')->store('ktp', 'public');
        }

        $validated['is_active'] = $request->has('is_active');

        $pelanggan->update($validated);

        return redirect()->route('pelanggan.index')
            ->with('success', 'Pelanggan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pelanggan $pelanggan)
    {
        // Delete foto KTP jika ada
        if ($pelanggan->foto_ktp) {
            Storage::disk('public')->delete($pelanggan->foto_ktp);
        }

        $pelanggan->delete();

        return redirect()->route('pelanggan.index')
            ->with('success', 'Pelanggan berhasil dihapus.');
    }

    /**
     * Verify pelanggan
     */
    public function verify(Request $request, Pelanggan $pelanggan)
    {
        $request->validate([
            'status_verifikasi' => 'required|in:verified,rejected',
        ]);

        $pelanggan->update([
            'status_verifikasi' => $request->status_verifikasi,
        ]);

        $status = $request->status_verifikasi === 'verified' ? 'Terverifikasi' : 'Ditolak';
        
        return redirect()->back()
            ->with('success', "Pelanggan berhasil {$status}.");
    }
}
