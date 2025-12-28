@extends('layouts.app')

@section('title', 'Detail Langganan')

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
                <a href="{{ route('langganan.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ml-2">Langganan</a>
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
        <h1 class="text-3xl font-bold text-gray-900">Detail Langganan</h1>
        <p class="mt-2 text-sm text-gray-600">Informasi lengkap langganan: {{ $langganan->pelanggan->nama }}</p>
    </div>
    <div class="flex space-x-3">
        <a href="{{ route('langganan.edit', $langganan->id_langganan) }}" class="btn-primary">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
            </svg>
            Edit
        </a>
        <a href="{{ route('langganan.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">
            Kembali
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Main Info -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Informasi Dasar -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Informasi Langganan</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-500">Pelanggan</label>
                    <p class="mt-1 text-sm text-gray-900 font-medium">{{ $langganan->pelanggan->nama }}</p>
                    <p class="text-xs text-gray-500">{{ $langganan->pelanggan->akun }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Paket</label>
                    <p class="mt-1 text-sm text-gray-900 font-medium">{{ $langganan->paket->nama_paket }}</p>
                    <p class="text-xs text-gray-500">{{ $langganan->paket->kecepatan_label }} - {{ $langganan->paket->harga_formatted }}/bulan</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Tanggal Order</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $langganan->tanggal_order->format('d F Y') }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Status</label>
                    <div class="mt-1">
                        @if($langganan->status == 'aktif')
                            <span class="badge-success">Aktif</span>
                        @elseif($langganan->status == 'pending')
                            <span class="badge-warning">Pending</span>
                        @elseif($langganan->status == 'suspend')
                            <span class="badge-warning">Suspend</span>
                        @elseif($langganan->status == 'expired')
                            <span class="badge-secondary">Expired</span>
                        @else
                            <span class="badge-danger">Dibatalkan</span>
                        @endif
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Tanggal Mulai</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $langganan->tanggal_mulai->format('d F Y') }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Tanggal Berakhir</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $langganan->tanggal_berakhir ? $langganan->tanggal_berakhir->format('d F Y') : 'Tidak terbatas' }}</p>
                </div>
                @if($langganan->catatan)
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-500">Catatan</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $langganan->catatan }}</p>
                </div>
                @endif
                @if($langganan->user)
                <div>
                    <label class="block text-sm font-medium text-gray-500">Dibuat Oleh</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $langganan->user->name }}</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Tagihan -->
        @if($langganan->tagihan->count() > 0)
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Riwayat Tagihan</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Periode</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jatuh Tempo</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($langganan->tagihan as $tagihan)
                        <tr>
                            <td class="px-4 py-3 text-sm text-gray-900">{{ $tagihan->periode_label ?? date('M Y', strtotime($tagihan->tanggal_tagihan)) }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900">Rp {{ number_format($tagihan->total_tagihan, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-sm">
                                @if($tagihan->status_pembayaran == 'lunas')
                                    <span class="badge-success">Lunas</span>
                                @elseif($tagihan->status_pembayaran == 'belum_bayar')
                                    <span class="badge-warning">Belum Bayar</span>
                                @else
                                    <span class="badge-secondary">{{ ucfirst($tagihan->status_pembayaran) }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-500">{{ $tagihan->tanggal_jatuh_tempo->format('d/m/Y') }}</td>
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
        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Quick Actions</h2>
            <div class="space-y-2">
                @if($langganan->status == 'pending')
                <form action="{{ route('langganan.activate', $langganan->id_langganan) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full btn-success">
                        Aktifkan Langganan
                    </button>
                </form>
                @endif

                @if($langganan->status == 'aktif')
                <form action="{{ route('langganan.suspend', $langganan->id_langganan) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full btn-warning">
                        Suspend Langganan
                    </button>
                </form>
                @endif

                @if($langganan->status == 'suspend')
                <form action="{{ route('langganan.resume', $langganan->id_langganan) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full btn-success">
                        Resume Langganan
                    </button>
                </form>
                @endif

                <a href="{{ route('tagihan.create') }}?langganan={{ $langganan->id_langganan }}" class="block w-full btn-primary text-center">
                    Buat Tagihan
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

