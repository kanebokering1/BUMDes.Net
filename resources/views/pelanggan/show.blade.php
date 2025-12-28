@extends('layouts.app')

@section('title', 'Detail Pelanggan')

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
                <a href="{{ route('pelanggan.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ml-2">Pelanggan</a>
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
        <h1 class="text-3xl font-bold text-gray-900">Detail Pelanggan</h1>
        <p class="mt-2 text-sm text-gray-600">Informasi lengkap pelanggan: {{ $pelanggan->nama }}</p>
    </div>
    <div class="flex space-x-3">
        <a href="{{ route('pelanggan.edit', $pelanggan->id_pelanggan) }}" class="btn-primary">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
            </svg>
            Edit
        </a>
        <a href="{{ route('pelanggan.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">
            Kembali
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Main Info -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Informasi Dasar -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Informasi Dasar</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-500">Nama Lengkap</label>
                    <p class="mt-1 text-sm text-gray-900 font-medium">{{ $pelanggan->nama }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Tanggal Daftar</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $pelanggan->tanggal_daftar->format('d F Y') }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">No. HP</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $pelanggan->no_hp ?? '-' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">NIK</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $pelanggan->nik ?? '-' }}</p>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-500">Alamat</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $pelanggan->alamat ?? '-' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Username PPPoE</label>
                    <p class="mt-1 text-sm text-gray-900 font-medium">{{ $pelanggan->akun }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Password PPPoE</label>
                    <p class="mt-1 text-sm text-gray-900 font-mono">{{ $pelanggan->password }}</p>
                </div>
            </div>
        </div>

        <!-- Status & Verifikasi -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Status & Verifikasi</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-500">Status Verifikasi</label>
                    <div class="mt-2">
                        @if($pelanggan->status_verifikasi == 'verified')
                            <span class="badge-success">Terverifikasi</span>
                        @elseif($pelanggan->status_verifikasi == 'pending')
                            <span class="badge-warning">Pending</span>
                        @else
                            <span class="badge-danger">Ditolak</span>
                        @endif
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Status Aktif</label>
                    <div class="mt-2">
                        @if($pelanggan->is_active)
                            <span class="badge-success">Aktif</span>
                        @else
                            <span class="badge-secondary">Tidak Aktif</span>
                        @endif
                    </div>
                </div>
                @if($pelanggan->catatan)
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-500">Catatan</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $pelanggan->catatan }}</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Langganan -->
        @if($pelanggan->langganan->count() > 0)
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Riwayat Langganan</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Paket</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal Mulai</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal Berakhir</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($pelanggan->langganan as $langganan)
                        <tr>
                            <td class="px-4 py-3 text-sm text-gray-900">{{ $langganan->paket->nama_paket ?? '-' }}</td>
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
        <!-- Foto KTP -->
        @if($pelanggan->foto_ktp)
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Foto KTP</h2>
            <img src="{{ asset('storage/' . $pelanggan->foto_ktp) }}" alt="Foto KTP" class="w-full rounded-lg border border-gray-300">
        </div>
        @endif

        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Quick Actions</h2>
            <div class="space-y-2">
                @if($pelanggan->status_verifikasi != 'verified')
                <form action="{{ route('pelanggan.verify', $pelanggan->id_pelanggan) }}" method="POST">
                    @csrf
                    <input type="hidden" name="status_verifikasi" value="verified">
                    <button type="submit" class="w-full btn-success">
                        Verifikasi Pelanggan
                    </button>
                </form>
                @endif
                <a href="{{ route('langganan.create', ['pelanggan' => $pelanggan->id_pelanggan]) }}" class="block w-full btn-primary text-center">
                    Tambah Langganan
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

