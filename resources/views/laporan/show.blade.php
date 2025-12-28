@extends('layouts.app')

@section('title', 'Detail Laporan')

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
                <a href="{{ route('laporan.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ml-2">Laporan</a>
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
        <h1 class="text-3xl font-bold text-gray-900">Detail Laporan</h1>
        <p class="mt-2 text-sm text-gray-600">{{ $laporan->judul }}</p>
    </div>
    <a href="{{ route('laporan.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">
        Kembali
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Main Info -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Informasi Laporan -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Informasi Laporan</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-500">Judul</label>
                    <p class="mt-1 text-sm text-gray-900 font-medium">{{ $laporan->judul }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Tipe Laporan</label>
                    <p class="mt-1"><span class="badge-info">{{ ucfirst($laporan->tipe_laporan) }}</span></p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Periode</label>
                    <p class="mt-1 text-sm text-gray-900">
                        {{ $laporan->periode_mulai->format('d F Y') }} - {{ $laporan->periode_selesai->format('d F Y') }}
                    </p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Tahun</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $laporan->tahun }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Dibuat Oleh</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $laporan->dibuatOleh->name }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Tanggal Dibuat</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $laporan->tanggal_dibuat->format('d F Y H:i') }}</p>
                </div>
            </div>
        </div>

        <!-- Statistik -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Statistik</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="p-4 bg-blue-50 rounded-lg">
                    <label class="block text-sm font-medium text-gray-500">Total Pendapatan</label>
                    <p class="mt-1 text-2xl font-bold text-blue-600">Rp {{ number_format($laporan->total_pendapatan, 0, ',', '.') }}</p>
                </div>
                <div class="p-4 bg-green-50 rounded-lg">
                    <label class="block text-sm font-medium text-gray-500">Total Tagihan</label>
                    <p class="mt-1 text-2xl font-bold text-green-600">Rp {{ number_format($laporan->total_tagihan, 0, ',', '.') }}</p>
                </div>
                <div class="p-4 bg-purple-50 rounded-lg">
                    <label class="block text-sm font-medium text-gray-500">Total Terbayar</label>
                    <p class="mt-1 text-2xl font-bold text-purple-600">Rp {{ number_format($laporan->total_terbayar, 0, ',', '.') }}</p>
                </div>
                <div class="p-4 bg-yellow-50 rounded-lg">
                    <label class="block text-sm font-medium text-gray-500">Total Transaksi</label>
                    <p class="mt-1 text-2xl font-bold text-yellow-600">{{ number_format($laporan->total_transaksi, 0, ',', '.') }}</p>
                </div>
                <div class="p-4 bg-indigo-50 rounded-lg">
                    <label class="block text-sm font-medium text-gray-500">Pelanggan Aktif</label>
                    <p class="mt-1 text-2xl font-bold text-indigo-600">{{ number_format($laporan->jumlah_pelanggan_aktif, 0, ',', '.') }}</p>
                </div>
                <div class="p-4 bg-pink-50 rounded-lg">
                    <label class="block text-sm font-medium text-gray-500">Pelanggan Baru</label>
                    <p class="mt-1 text-2xl font-bold text-pink-600">{{ number_format($laporan->jumlah_pelanggan_baru, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="space-y-6">
        <!-- Quick Info -->
        <div class="bg-gradient-to-br from-blue-600 to-blue-700 rounded-lg shadow p-6 text-white">
            <h3 class="text-lg font-semibold mb-4">Ringkasan</h3>
            <div class="space-y-3">
                <div>
                    <p class="text-blue-100 text-sm">Pendapatan</p>
                    <p class="text-2xl font-bold">Rp {{ number_format($laporan->total_pendapatan, 0, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-blue-100 text-sm">Periode</p>
                    <p class="text-sm">{{ $laporan->periode_mulai->format('d/m/Y') }} - {{ $laporan->periode_selesai->format('d/m/Y') }}</p>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
            <div class="space-y-2">
                <a href="{{ route('laporan.index') }}" class="block w-full px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 text-center">
                    Kembali ke Daftar
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

