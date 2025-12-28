@extends('layouts.app')

@section('title', 'Detail Paket Internet')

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
                <a href="{{ route('paket.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ml-2">Paket Internet</a>
            </div>
        </li>
        <li>
            <div class="flex items-center">
                <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                </svg>
                <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Detail</span>
            </div>
        </li>
    </ol>
</nav>
@endsection

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-bold text-gray-900">Detail Paket Internet</h1>
        <p class="mt-2 text-sm text-gray-600">Informasi lengkap paket: {{ $paket->nama_paket }}</p>
    </div>
    <div class="flex space-x-3">
        <a href="{{ route('paket.edit', $paket->id_paket) }}" class="btn-primary">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
            </svg>
            Edit
        </a>
        <a href="{{ route('paket.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">
            Kembali
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Main Info -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Informasi Dasar -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Informasi Paket</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-500">Nama Paket</label>
                    <p class="mt-1 text-lg text-gray-900 font-semibold">{{ $paket->nama_paket }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Status</label>
                    <div class="mt-1">
                        @if($paket->is_active)
                            <span class="badge-success">Aktif</span>
                        @else
                            <span class="badge-secondary">Tidak Aktif</span>
                        @endif
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Kecepatan</label>
                    <p class="mt-1 text-lg text-gray-900 font-semibold">{{ $paket->kecepatan_label }}</p>
                    <p class="text-sm text-gray-500">{{ $paket->kecepatan_mbps }} Mbps</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Kuota</label>
                    <p class="mt-1 text-lg text-gray-900 font-semibold">
                        {{ $paket->kuota_gb ? $paket->kuota_gb . ' GB' : 'Unlimited' }}
                    </p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Harga</label>
                    <p class="mt-1 text-2xl text-gray-900 font-bold">{{ $paket->harga_formatted }}</p>
                    <p class="text-sm text-gray-500">per bulan</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Total Langganan</label>
                    <p class="mt-1 text-lg text-gray-900 font-semibold">{{ $paket->langganan_count ?? 0 }} pelanggan</p>
                </div>
                @if($paket->deskripsi)
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-500">Deskripsi</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $paket->deskripsi }}</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Langganan -->
        @if($paket->langganan->count() > 0)
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Pelanggan yang Berlangganan</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pelanggan</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal Mulai</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal Berakhir</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($paket->langganan as $langganan)
                        <tr>
                            <td class="px-4 py-3 text-sm text-gray-900">{{ $langganan->pelanggan->nama ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm">
                                @if($langganan->status == 'aktif')
                                    <span class="badge-success">Aktif</span>
                                @elseif($langganan->status == 'suspend')
                                    <span class="badge-warning">Suspend</span>
                                @else
                                    <span class="badge-secondary">Expired</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-500">{{ $langganan->tanggal_mulai->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-sm text-gray-500">{{ $langganan->tanggal_berakhir ? $langganan->tanggal_berakhir->format('d/m/Y') : '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>

    <!-- Sidebar -->
    <div class="space-y-6">
        <!-- Quick Info Card -->
        <div class="bg-gradient-to-br from-blue-600 to-blue-700 rounded-lg shadow p-6 text-white">
            <h3 class="text-lg font-semibold mb-4">Ringkasan</h3>
            <div class="space-y-3">
                <div>
                    <p class="text-blue-100 text-sm">Total Langganan</p>
                    <p class="text-2xl font-bold">{{ $paket->langganan_count ?? 0 }}</p>
                </div>
                <div>
                    <p class="text-blue-100 text-sm">Status</p>
                    <p class="text-lg font-semibold">{{ $paket->is_active ? 'Aktif' : 'Tidak Aktif' }}</p>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
            <div class="space-y-2">
                <a href="{{ route('paket.edit', $paket->id_paket) }}" class="block w-full btn-primary text-center">
                    Edit Paket
                </a>
                <a href="{{ route('langganan.create') }}" class="block w-full px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 text-center">
                    Buat Langganan
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

