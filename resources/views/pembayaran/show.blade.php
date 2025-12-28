@extends('layouts.app')

@section('title', 'Detail Pembayaran')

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
                <a href="{{ route('pembayaran.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ml-2">Pembayaran</a>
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
        <h1 class="text-3xl font-bold text-gray-900">Detail Pembayaran</h1>
        <p class="mt-2 text-sm text-gray-600">No. Referensi: {{ $pembayaran->no_referensi }}</p>
    </div>
    <div class="flex space-x-3">
        <a href="{{ route('pembayaran.edit', $pembayaran->id_pembayaran) }}" class="btn-primary">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
            </svg>
            Edit
        </a>
        <a href="{{ route('pembayaran.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">
            Kembali
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Main Info -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Informasi Pembayaran -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Informasi Pembayaran</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-500">No. Referensi</label>
                    <p class="mt-1 text-sm text-gray-900 font-medium">{{ $pembayaran->no_referensi }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Status Verifikasi</label>
                    <div class="mt-1">
                        @if($pembayaran->status_verifikasi == 'verified')
                            <span class="badge-success">Terverifikasi</span>
                        @elseif($pembayaran->status_verifikasi == 'pending')
                            <span class="badge-warning">Pending</span>
                        @else
                            <span class="badge-danger">Ditolak</span>
                        @endif
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Pelanggan</label>
                    <p class="mt-1 text-sm text-gray-900 font-medium">{{ $pembayaran->tagihan->langganan->pelanggan->nama }}</p>
                    <p class="text-xs text-gray-500">{{ $pembayaran->tagihan->langganan->pelanggan->akun }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Periode Tagihan</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $pembayaran->tagihan->periode_label ?? date('F Y', strtotime($pembayaran->tagihan->tanggal_tagihan)) }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Metode Pembayaran</label>
                    <p class="mt-1 text-sm text-gray-900">{{ ucfirst(str_replace('_', ' ', $pembayaran->metode_pembayaran)) }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Tanggal Pembayaran</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $pembayaran->tanggal_pembayaran->format('d F Y') }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Jumlah Bayar</label>
                    <p class="mt-1 text-2xl font-bold text-gray-900">Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</p>
                </div>
                @if($pembayaran->bank_tujuan)
                <div>
                    <label class="block text-sm font-medium text-gray-500">Bank Tujuan</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $pembayaran->bank_tujuan }}</p>
                </div>
                @endif
                @if($pembayaran->no_rekening)
                <div>
                    <label class="block text-sm font-medium text-gray-500">No. Rekening</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $pembayaran->no_rekening }}</p>
                </div>
                @endif
                @if($pembayaran->nama_pengirim)
                <div>
                    <label class="block text-sm font-medium text-gray-500">Nama Pengirim</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $pembayaran->nama_pengirim }}</p>
                </div>
                @endif
                @if($pembayaran->verifiedBy)
                <div>
                    <label class="block text-sm font-medium text-gray-500">Diverifikasi Oleh</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $pembayaran->verifiedBy->name }}</p>
                    @if($pembayaran->verified_at)
                        <p class="text-xs text-gray-500">{{ $pembayaran->verified_at->format('d/m/Y H:i') }}</p>
                    @endif
                </div>
                @endif
                @if($pembayaran->catatan_verifikasi)
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-500">Catatan Verifikasi</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $pembayaran->catatan_verifikasi }}</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Bukti Transfer -->
        @if($pembayaran->bukti_transfer)
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Bukti Transfer</h2>
            <img src="{{ asset('storage/' . $pembayaran->bukti_transfer) }}" alt="Bukti Transfer" class="max-w-full h-auto rounded-lg border border-gray-300">
        </div>
        @endif
    </div>

    <!-- Sidebar -->
    <div class="space-y-6">
        <!-- Quick Info -->
        <div class="bg-gradient-to-br from-green-600 to-green-700 rounded-lg shadow p-6 text-white">
            <h3 class="text-lg font-semibold mb-4">Ringkasan</h3>
            <div class="space-y-3">
                <div>
                    <p class="text-green-100 text-sm">Jumlah Bayar</p>
                    <p class="text-2xl font-bold">Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-green-100 text-sm">Status</p>
                    <p class="text-lg font-semibold">
                        @if($pembayaran->status_verifikasi == 'verified')
                            Terverifikasi
                        @elseif($pembayaran->status_verifikasi == 'pending')
                            Pending
                        @else
                            Ditolak
                        @endif
                    </p>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
            <div class="space-y-2">
                @if($pembayaran->status_verifikasi == 'pending')
                <form action="{{ route('pembayaran.verify', $pembayaran->id_pembayaran) }}" method="POST">
                    @csrf
                    <input type="hidden" name="status_verifikasi" value="verified">
                    <button type="submit" class="w-full btn-success">
                        Verifikasi Pembayaran
                    </button>
                </form>
                <form action="{{ route('pembayaran.verify', $pembayaran->id_pembayaran) }}" method="POST">
                    @csrf
                    <input type="hidden" name="status_verifikasi" value="rejected">
                    <div class="mb-2">
                        <textarea name="catatan_verifikasi" rows="2" placeholder="Alasan penolakan" 
                                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                    </div>
                    <button type="submit" class="w-full btn-danger">
                        Tolak Pembayaran
                    </button>
                </form>
                @endif
                <a href="{{ route('pembayaran.edit', $pembayaran->id_pembayaran) }}" class="block w-full px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 text-center">
                    Edit Pembayaran
                </a>
                <a href="{{ route('tagihan.show', $pembayaran->tagihan->id_tagihan) }}" class="block w-full px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 text-center">
                    Lihat Tagihan
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

