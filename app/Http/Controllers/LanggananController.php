<?php

namespace App\Http\Controllers;

use App\Models\Langganan;
use Illuminate\Http\Request;

class LanggananController extends Controller
{
    public function index()
    {
        $langganan = Langganan::with(['pelanggan', 'paket'])->latest()->paginate(15);
        return view('langganan.index', compact('langganan'));
    }

    public function create()
    {
        return view('langganan.create');
    }

    public function store(Request $request)
    {
        // TODO: Implement store method
        return redirect()->route('langganan.index')->with('success', 'Langganan berhasil ditambahkan');
    }

    public function show(Langganan $langganan)
    {
        return view('langganan.show', compact('langganan'));
    }

    public function edit(Langganan $langganan)
    {
        return view('langganan.edit', compact('langganan'));
    }

    public function update(Request $request, Langganan $langganan)
    {
        // TODO: Implement update method
        return redirect()->route('langganan.index')->with('success', 'Langganan berhasil diperbarui');
    }

    public function destroy(Langganan $langganan)
    {
        // TODO: Implement destroy method
        return redirect()->route('langganan.index')->with('success', 'Langganan berhasil dihapus');
    }
}
