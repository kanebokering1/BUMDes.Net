<?php

namespace App\Http\Controllers;

use App\Models\PaketInternet;
use Illuminate\Http\Request;

class PaketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = PaketInternet::query();

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_paket', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        // Filter active
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        // Sort by harga
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $paket = $query->paginate(15)->withQueryString();

        return view('paket.index', compact('paket'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('paket.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_paket' => 'required|string|max:100|unique:paket_internet,nama_paket',
            'kecepatan_mbps' => 'required|integer|min:1',
            'kecepatan_label' => 'nullable|string|max:50',
            'kuota_gb' => 'nullable|integer|min:0',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        // Auto-generate kecepatan_label if not provided
        if (empty($validated['kecepatan_label'])) {
            $validated['kecepatan_label'] = $validated['kecepatan_mbps'] . ' Mbps';
        }

        $validated['is_active'] = $request->has('is_active');

        PaketInternet::create($validated);

        return redirect()->route('paket.index')
            ->with('success', 'Paket internet berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(PaketInternet $paket)
    {
        $paket->loadCount('langganan');
        $paket->load(['langganan' => function($query) {
            $query->latest()->limit(10);
        }, 'langganan.pelanggan']);
        
        return view('paket.show', compact('paket'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PaketInternet $paket)
    {
        return view('paket.edit', compact('paket'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PaketInternet $paket)
    {
        $validated = $request->validate([
            'nama_paket' => 'required|string|max:100|unique:paket_internet,nama_paket,' . $paket->id_paket . ',id_paket',
            'kecepatan_mbps' => 'required|integer|min:1',
            'kecepatan_label' => 'nullable|string|max:50',
            'kuota_gb' => 'nullable|integer|min:0',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        // Auto-generate kecepatan_label if not provided
        if (empty($validated['kecepatan_label'])) {
            $validated['kecepatan_label'] = $validated['kecepatan_mbps'] . ' Mbps';
        }

        $validated['is_active'] = $request->has('is_active');

        $paket->update($validated);

        return redirect()->route('paket.index')
            ->with('success', 'Paket internet berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PaketInternet $paket)
    {
        // Check if paket has active langganan
        $activeLangganan = $paket->langganan()->where('status', 'aktif')->count();
        
        if ($activeLangganan > 0) {
            return redirect()->route('paket.index')
                ->with('error', 'Paket tidak dapat dihapus karena masih memiliki langganan aktif.');
        }

        $paket->delete();

        return redirect()->route('paket.index')
            ->with('success', 'Paket internet berhasil dihapus.');
    }
}
