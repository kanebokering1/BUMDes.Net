@extends('layouts.app')

@section('title', 'Tambah Langganan')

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
                <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Tambah</span>
            </div>
        </li>
    </ol>
</nav>
@endsection

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900">Tambah Langganan</h1>
    <p class="mt-2 text-sm text-gray-600">Tambahkan langganan baru untuk pelanggan</p>
</div>

<div class="bg-white rounded-lg shadow">
    <form action="{{ route('langganan.store') }}" method="POST" class="p-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Pelanggan -->
            <div>
                <label for="id_pelanggan" class="block text-sm font-medium text-gray-700 mb-2">
                    Pelanggan <span class="text-red-500">*</span>
                </label>
                <select name="id_pelanggan" id="id_pelanggan" required
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('id_pelanggan') border-red-500 @enderror">
                    <option value="">Pilih Pelanggan</option>
                    @foreach($pelangganList as $pelanggan)
                        <option value="{{ $pelanggan->id_pelanggan }}" 
                                {{ old('id_pelanggan', $selectedPelanggan) == $pelanggan->id_pelanggan ? 'selected' : '' }}>
                            {{ $pelanggan->nama }} ({{ $pelanggan->akun }})
                        </option>
                    @endforeach
                </select>
                @error('id_pelanggan')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Paket -->
            <div>
                <label for="id_paket" class="block text-sm font-medium text-gray-700 mb-2">
                    Paket Internet <span class="text-red-500">*</span>
                </label>
                <select name="id_paket" id="id_paket" required
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('id_paket') border-red-500 @enderror">
                    <option value="">Pilih Paket</option>
                    @foreach($paketList as $paket)
                        <option value="{{ $paket->id_paket }}" {{ old('id_paket') == $paket->id_paket ? 'selected' : '' }}>
                            {{ $paket->nama_paket }} - {{ $paket->harga_formatted }}/bulan ({{ $paket->kecepatan_label }})
                        </option>
                    @endforeach
                </select>
                @error('id_paket')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tanggal Order -->
            <div>
                <label for="tanggal_order" class="block text-sm font-medium text-gray-700 mb-2">
                    Tanggal Order <span class="text-red-500">*</span>
                </label>
                <input type="date" name="tanggal_order" id="tanggal_order" value="{{ old('tanggal_order', date('Y-m-d')) }}" required
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('tanggal_order') border-red-500 @enderror">
                @error('tanggal_order')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tanggal Mulai -->
            <div>
                <label for="tanggal_mulai" class="block text-sm font-medium text-gray-700 mb-2">
                    Tanggal Mulai <span class="text-red-500">*</span>
                </label>
                <input type="date" name="tanggal_mulai" id="tanggal_mulai" value="{{ old('tanggal_mulai', date('Y-m-d')) }}" required
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('tanggal_mulai') border-red-500 @enderror">
                @error('tanggal_mulai')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">Minimal hari ini</p>
            </div>

            <!-- Tanggal Berakhir -->
            <div>
                <label for="tanggal_berakhir" class="block text-sm font-medium text-gray-700 mb-2">
                    Tanggal Berakhir
                </label>
                <input type="date" name="tanggal_berakhir" id="tanggal_berakhir" value="{{ old('tanggal_berakhir') }}"
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('tanggal_berakhir') border-red-500 @enderror">
                @error('tanggal_berakhir')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">Kosongkan untuk auto-calculate 1 bulan dari tanggal mulai</p>
            </div>

            <!-- Status -->
            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                    Status <span class="text-red-500">*</span>
                </label>
                <select name="status" id="status" required
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('status') border-red-500 @enderror">
                    @foreach(\App\Models\Langganan::getStatusOptions() as $value => $label)
                        <option value="{{ $value }}" {{ old('status', 'pending') == $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @error('status')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Catatan -->
            <div class="md:col-span-2">
                <label for="catatan" class="block text-sm font-medium text-gray-700 mb-2">
                    Catatan
                </label>
                <textarea name="catatan" id="catatan" rows="3"
                          class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('catatan') border-red-500 @enderror">{{ old('catatan') }}</textarea>
                @error('catatan')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Form Actions -->
        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('langganan.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">
                Batal
            </a>
            <button type="submit" class="btn-primary">
                Simpan Langganan
            </button>
        </div>
    </form>
</div>
@endsection

