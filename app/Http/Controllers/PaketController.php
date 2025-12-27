<?php

namespace App\Http\Controllers;

use App\Models\PaketInternet;
use Illuminate\Http\Request;

class PaketController extends Controller
{
    public function index()
    {
        $paket = PaketInternet::latest()->paginate(15);
        return view('paket.index', compact('paket'));
    }

    public function create()
    {
        return view('paket.create');
    }

    public function store(Request $request)
    {
        // TODO: Implement store method
        return redirect()->route('paket.index')->with('success', 'Paket berhasil ditambahkan');
    }

    public function show(PaketInternet $paket)
    {
        return view('paket.show', compact('paket'));
    }

    public function edit(PaketInternet $paket)
    {
        return view('paket.edit', compact('paket'));
    }

    public function update(Request $request, PaketInternet $paket)
    {
        // TODO: Implement update method
        return redirect()->route('paket.index')->with('success', 'Paket berhasil diperbarui');
    }

    public function destroy(PaketInternet $paket)
    {
        // TODO: Implement destroy method
        return redirect()->route('paket.index')->with('success', 'Paket berhasil dihapus');
    }
}
