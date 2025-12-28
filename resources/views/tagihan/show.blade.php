@extends('layouts.app')

@section('title', 'Detail Tagihan')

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
                <a href="{{ route('tagihan.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ml-2">Tagihan</a>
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
        <h1 class="text-3xl font-bold text-gray-900">Detail Tagihan</h1>
        <p class="mt-2 text-sm text-gray-600">Tagihan: {{ $tagihan->periode_label ?? date('M Y', strtotime($tagihan->tanggal_tagihan)) }}</p>
    </div>
    <div class="flex space-x-3">
        <a href="{{ route('tagihan.edit', $tagihan->id_tagihan) }}" class="btn-primary">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
            </svg>
            Edit
        </a>
        <a href="{{ route('tagihan.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">
            Kembali
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Main Info -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Informasi Tagihan -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Informasi Tagihan</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-500">Pelanggan</label>
                    <p class="mt-1 text-sm text-gray-900 font-medium">{{ $tagihan->langganan->pelanggan->nama }}</p>
                    <p class="text-xs text-gray-500">{{ $tagihan->langganan->pelanggan->akun }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Paket</label>
                    <p class="mt-1 text-sm text-gray-900 font-medium">{{ $tagihan->langganan->paket->nama_paket }}</p>
                    <p class="text-xs text-gray-500">{{ $tagihan->langganan->paket->kecepatan_label }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Periode</label>
                    <p class="mt-1 text-sm text-gray-900 font-medium">{{ $tagihan->periode_label ?? date('F Y', strtotime($tagihan->tanggal_tagihan)) }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Status</label>
                    <div class="mt-1">
                        @if($tagihan->status_pembayaran == 'lunas')
                            <span class="badge-success">Lunas</span>
                        @elseif($tagihan->status_pembayaran == 'belum_bayar')
                            <span class="badge-warning">Belum Bayar</span>
                        @elseif($tagihan->status_pembayaran == 'dibayar_sebagian')
                            <span class="badge-warning">Dibayar Sebagian</span>
                        @else
                            <span class="badge-danger">Kadaluarsa</span>
                        @endif
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Jumlah Tagihan</label>
                    <p class="mt-1 text-sm text-gray-900">Rp {{ number_format($tagihan->jumlah_tagihan, 0, ',', '.') }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Denda</label>
                    <p class="mt-1 text-sm text-gray-900">Rp {{ number_format($tagihan->denda, 0, ',', '.') }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Total Tagihan</label>
                    <p class="mt-1 text-2xl font-bold text-gray-900">Rp {{ number_format($tagihan->total_tagihan, 0, ',', '.') }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Tanggal Jatuh Tempo</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $tagihan->tanggal_jatuh_tempo->format('d F Y') }}</p>
                    @if($tagihan->isOverdue())
                        <span class="inline-flex items-center mt-1 px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800">
                            Terlambat
                        </span>
                    @endif
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Tanggal Tagihan</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $tagihan->tanggal_tagihan->format('d F Y') }}</p>
                </div>
                @if($tagihan->keterangan)
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-500">Keterangan</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $tagihan->keterangan }}</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Riwayat Pembayaran -->
        @if($tagihan->pembayaran->count() > 0)
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Riwayat Pembayaran</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. Referensi</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Metode</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($tagihan->pembayaran as $pembayaran)
                        <tr>
                            <td class="px-4 py-3 text-sm text-gray-900">{{ $pembayaran->no_referensi }}</td>
                            <td class="px-4 py-3 text-sm text-gray-500">{{ $pembayaran->tanggal_pembayaran->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900">Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-sm text-gray-500">{{ ucfirst(str_replace('_', ' ', $pembayaran->metode_pembayaran)) }}</td>
                            <td class="px-4 py-3 text-sm">
                                @if($pembayaran->status_verifikasi == 'verified')
                                    <span class="badge-success">Terverifikasi</span>
                                @elseif($pembayaran->status_verifikasi == 'pending')
                                    <span class="badge-warning">Pending</span>
                                @else
                                    <span class="badge-danger">Ditolak</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4 pt-4 border-t border-gray-200">
                <div class="flex justify-between">
                    <span class="text-sm font-medium text-gray-700">Total Pembayaran:</span>
                    <span class="text-sm font-bold text-gray-900">Rp {{ number_format($tagihan->total_pembayaran, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between mt-2">
                    <span class="text-sm font-medium text-gray-700">Sisa Tagihan:</span>
                    <span class="text-sm font-bold {{ ($tagihan->total_tagihan - $tagihan->total_pembayaran) > 0 ? 'text-red-600' : 'text-green-600' }}">
                        Rp {{ number_format($tagihan->total_tagihan - $tagihan->total_pembayaran, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Sidebar -->
    <div class="space-y-6">
        <!-- Quick Info -->
        <div class="bg-gradient-to-br from-blue-600 to-blue-700 rounded-lg shadow p-6 text-white">
            <h3 class="text-lg font-semibold mb-4">Ringkasan</h3>
            <div class="space-y-3">
                <div>
                    <p class="text-blue-100 text-sm">Total Tagihan</p>
                    <p class="text-2xl font-bold">Rp {{ number_format($tagihan->total_tagihan, 0, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-blue-100 text-sm">Total Pembayaran</p>
                    <p class="text-xl font-semibold">Rp {{ number_format($tagihan->total_pembayaran, 0, ',', '.') }}</p>
                </div>
                <div class="pt-3 border-t border-blue-500">
                    <p class="text-blue-100 text-sm">Sisa Tagihan</p>
                    <p class="text-xl font-semibold {{ ($tagihan->total_tagihan - $tagihan->total_pembayaran) > 0 ? '' : 'text-green-200' }}">
                        Rp {{ number_format($tagihan->total_tagihan - $tagihan->total_pembayaran, 0, ',', '.') }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
            <div class="space-y-2">
                <a href="{{ route('pembayaran.create') }}?tagihan={{ $tagihan->id_tagihan }}" class="block w-full btn-primary text-center">
                    Input Pembayaran
                </a>
                <a href="{{ route('tagihan.edit', $tagihan->id_tagihan) }}" class="block w-full px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 text-center">
                    Edit Tagihan
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

