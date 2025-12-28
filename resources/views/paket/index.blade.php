@extends('layouts.app')

@section('title', 'Paket Internet')

@section('breadcrumb')
<nav class="flex" aria-label="Breadcrumb">
    <ol class="inline-flex items-center space-x-1 md:space-x-3">
        <li class="inline-flex items-center">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
                Dashboard
            </a>
        </li>
        <li>
            <div class="flex items-center">
                <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                </svg>
                <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Paket Internet</span>
            </div>
        </li>
    </ol>
</nav>
@endsection

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-bold text-gray-900">Paket Internet</h1>
        <p class="mt-2 text-sm text-gray-600">Kelola paket layanan internet BUMDes.Net</p>
    </div>
    <a href="{{ route('paket.create') }}" class="btn-primary">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
        Tambah Paket
    </a>
</div>

<!-- Filter & Search -->
<div class="bg-white rounded-lg shadow mb-6 p-4">
    <form method="GET" action="{{ route('paket.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Cari</label>
            <input type="text" name="search" value="{{ request('search') }}" 
                   placeholder="Nama paket, deskripsi..." 
                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Status Aktif</label>
            <select name="is_active" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                <option value="">Semua</option>
                <option value="1" {{ request('is_active') == '1' ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ request('is_active') == '0' ? 'selected' : '' }}>Tidak Aktif</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Urutkan</label>
            <select name="sort_by" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Terbaru</option>
                <option value="harga" {{ request('sort_by') == 'harga' ? 'selected' : '' }}>Harga</option>
                <option value="kecepatan_mbps" {{ request('sort_by') == 'kecepatan_mbps' ? 'selected' : '' }}>Kecepatan</option>
                <option value="nama_paket" {{ request('sort_by') == 'nama_paket' ? 'selected' : '' }}>Nama</option>
            </select>
        </div>
        <div class="flex items-end">
            <button type="submit" class="btn-primary w-full">Filter</button>
            @if(request()->hasAny(['search', 'is_active', 'sort_by']))
                <a href="{{ route('paket.index') }}" class="ml-2 px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">
                    Reset
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Package Cards Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($paket as $p)
    <div class="bg-white rounded-lg shadow hover:shadow-lg transition-shadow duration-200 overflow-hidden">
        <!-- Header dengan status -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-xl font-bold text-white">{{ $p->nama_paket }}</h3>
                    <p class="text-blue-100 text-sm mt-1">{{ $p->kecepatan_label }}</p>
                </div>
                @if($p->is_active)
                    <span class="badge-success">Aktif</span>
                @else
                    <span class="badge-secondary">Tidak Aktif</span>
                @endif
            </div>
        </div>

        <!-- Body -->
        <div class="p-6">
            <!-- Harga -->
            <div class="mb-4">
                <p class="text-3xl font-bold text-gray-900">{{ $p->harga_formatted }}</p>
                <p class="text-sm text-gray-500 mt-1">per bulan</p>
            </div>

            <!-- Detail -->
            <div class="space-y-2 mb-4">
                <div class="flex items-center text-sm text-gray-600">
                    <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                    <span>Kecepatan: <strong>{{ $p->kecepatan_mbps }} Mbps</strong></span>
                </div>
                <div class="flex items-center text-sm text-gray-600">
                    <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"></path>
                    </svg>
                    <span>Kuota: <strong>{{ $p->kuota_gb ? $p->kuota_gb . ' GB' : 'Unlimited' }}</strong></span>
                </div>
                @if($p->deskripsi)
                <div class="text-sm text-gray-600 mt-3 pt-3 border-t border-gray-200">
                    {{ $p->deskripsi }}
                </div>
                @endif
            </div>

            <!-- Actions -->
            <div class="flex space-x-2 pt-4 border-t border-gray-200">
                <a href="{{ route('paket.show', $p->id_paket) }}" class="flex-1 text-center px-3 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200 text-sm font-medium">
                    Detail
                </a>
                <a href="{{ route('paket.edit', $p->id_paket) }}" class="flex-1 text-center px-3 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 text-sm font-medium">
                    Edit
                </a>
                <form action="{{ route('paket.destroy', $p->id_paket) }}" method="POST" class="inline"
                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus paket ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-3 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 text-sm font-medium">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-full">
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path>
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada paket</h3>
            <p class="mt-1 text-sm text-gray-500">Mulai dengan menambahkan paket internet baru.</p>
            <div class="mt-6">
                <a href="{{ route('paket.create') }}" class="btn-primary inline-flex">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Tambah Paket
                </a>
            </div>
        </div>
    </div>
    @endforelse
</div>

<!-- Pagination -->
@if($paket->hasPages())
<div class="mt-6">
    {{ $paket->links() }}
</div>
@endif
@endsection

