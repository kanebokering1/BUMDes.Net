@extends('layouts.app')

@section('title', 'Dashboard')

@section('breadcrumb')
    <nav class="flex" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="{{ route('dashboard') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
                    Dashboard
                </a>
            </li>
        </ol>
    </nav>
@endsection

@section('content')
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
        <p class="mt-2 text-sm text-gray-600">Selamat datang, {{ auth()->user()->name }}!</p>
    </div>

    <!-- Statistik Cards -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4 mb-8">
        <!-- Total Pelanggan -->
        <div class="card-stat">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="flex items-center justify-center h-12 w-12 rounded-md bg-blue-500 text-white">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Total Pelanggan</dt>
                        <dd class="text-2xl font-semibold text-gray-900">{{ number_format($stats['total_pelanggan']) }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <!-- Pelanggan Aktif -->
        <div class="card-stat">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="flex items-center justify-center h-12 w-12 rounded-md bg-green-500 text-white">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Pelanggan Aktif</dt>
                        <dd class="text-2xl font-semibold text-gray-900">{{ number_format($stats['pelanggan_aktif']) }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <!-- Tagihan Belum Bayar -->
        <div class="card-stat">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="flex items-center justify-center h-12 w-12 rounded-md bg-yellow-500 text-white">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Tagihan Belum Bayar</dt>
                        <dd class="text-2xl font-semibold text-gray-900">{{ number_format($stats['tagihan_belum_bayar']) }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <!-- Pendapatan Bulan Ini -->
        <div class="card-stat">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="flex items-center justify-center h-12 w-12 rounded-md bg-indigo-500 text-white">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Pendapatan Bulan Ini</dt>
                        <dd class="text-2xl font-semibold text-gray-900">Rp {{ number_format($stats['pendapatan_bulan_ini'], 0, ',', '.') }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <!-- Two Column Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Tagihan Jatuh Tempo -->
        <div class="bg-white shadow-sm rounded-lg border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Tagihan Jatuh Tempo</h3>
            </div>
            <div class="p-6">
                @if($tagihan_jatuh_tempo->count() > 0)
                    <div class="flow-root">
                        <ul class="-my-5 divide-y divide-gray-200">
                            @foreach($tagihan_jatuh_tempo as $tagihan)
                                <li class="py-4">
                                    <div class="flex items-center space-x-4">
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-gray-900 truncate">
                                                {{ $tagihan->langganan->pelanggan->nama }}
                                            </p>
                                            <p class="text-sm text-gray-500">
                                                {{ $tagihan->periode_label }} - Rp {{ number_format($tagihan->total_tagihan, 0, ',', '.') }}
                                            </p>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <span class="badge badge-danger">
                                                Jatuh Tempo
                                            </span>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="mt-6">
                        <a href="{{ route('tagihan.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-500">
                            Lihat semua tagihan →
                        </a>
                    </div>
                @else
                    <p class="text-sm text-gray-500 text-center py-4">Tidak ada tagihan jatuh tempo</p>
                @endif
            </div>
        </div>

        <!-- Pelanggan Baru -->
        <div class="bg-white shadow-sm rounded-lg border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Pelanggan Baru (Bulan Ini)</h3>
            </div>
            <div class="p-6">
                @if($pelanggan_baru->count() > 0)
                    <div class="flow-root">
                        <ul class="-my-5 divide-y divide-gray-200">
                            @foreach($pelanggan_baru as $pelanggan)
                                <li class="py-4">
                                    <div class="flex items-center space-x-4">
                                        <div class="flex-shrink-0">
                                            <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
                                                <span class="text-blue-600 font-medium">{{ substr($pelanggan->nama, 0, 1) }}</span>
                                            </div>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-gray-900 truncate">
                                                {{ $pelanggan->nama }}
                                            </p>
                                            <p class="text-sm text-gray-500">
                                                {{ $pelanggan->tanggal_daftar->format('d M Y') }}
                                            </p>
                                        </div>
                                        <div class="flex-shrink-0">
                                            @if($pelanggan->status_verifikasi === 'verified')
                                                <span class="badge badge-success">Terverifikasi</span>
                                            @elseif($pelanggan->status_verifikasi === 'pending')
                                                <span class="badge badge-warning">Pending</span>
                                            @else
                                                <span class="badge badge-danger">Ditolak</span>
                                            @endif
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="mt-6">
                        <a href="{{ route('pelanggan.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-500">
                            Lihat semua pelanggan →
                        </a>
                    </div>
                @else
                    <p class="text-sm text-gray-500 text-center py-4">Belum ada pelanggan baru bulan ini</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Pembayaran Terakhir -->
    <div class="bg-white shadow-sm rounded-lg border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Pembayaran Terakhir</h3>
        </div>
        <div class="overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pelanggan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Periode</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($pembayaran_terakhir as $pembayaran)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $pembayaran->tagihan->langganan->pelanggan->nama }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-500">{{ $pembayaran->tagihan->periode_label ?? date('M Y', strtotime($pembayaran->tagihan->tanggal_tagihan)) }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-500">{{ $pembayaran->tanggal_pembayaran->format('d M Y') }}</div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">
                                Belum ada pembayaran
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-200">
            <a href="{{ route('pembayaran.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-500">
                Lihat semua pembayaran →
            </a>
        </div>
    </div>
@endsection

