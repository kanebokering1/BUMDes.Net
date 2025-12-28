@extends('layouts.app')

@section('title', 'Tambah Paket Internet')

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
                <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Tambah</span>
            </div>
        </li>
    </ol>
</nav>
@endsection

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900">Tambah Paket Internet</h1>
    <p class="mt-2 text-sm text-gray-600">Tambahkan paket layanan internet baru</p>
</div>

<div class="bg-white rounded-lg shadow">
    <form action="{{ route('paket.store') }}" method="POST" class="p-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Nama Paket -->
            <div>
                <label for="nama_paket" class="block text-sm font-medium text-gray-700 mb-2">
                    Nama Paket <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nama_paket" id="nama_paket" value="{{ old('nama_paket') }}" required
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('nama_paket') border-red-500 @enderror"
                       placeholder="Contoh: Paket Hemat, Paket Premium">
                @error('nama_paket')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Kecepatan Mbps -->
            <div>
                <label for="kecepatan_mbps" class="block text-sm font-medium text-gray-700 mb-2">
                    Kecepatan (Mbps) <span class="text-red-500">*</span>
                </label>
                <input type="number" name="kecepatan_mbps" id="kecepatan_mbps" value="{{ old('kecepatan_mbps') }}" required min="1"
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('kecepatan_mbps') border-red-500 @enderror">
                @error('kecepatan_mbps')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Kecepatan Label -->
            <div>
                <label for="kecepatan_label" class="block text-sm font-medium text-gray-700 mb-2">
                    Label Kecepatan
                </label>
                <input type="text" name="kecepatan_label" id="kecepatan_label" value="{{ old('kecepatan_label') }}"
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('kecepatan_label') border-red-500 @enderror"
                       placeholder="Contoh: 10 Mbps (akan auto-generate jika kosong)">
                @error('kecepatan_label')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">Kosongkan untuk auto-generate dari kecepatan Mbps</p>
            </div>

            <!-- Kuota GB -->
            <div>
                <label for="kuota_gb" class="block text-sm font-medium text-gray-700 mb-2">
                    Kuota (GB)
                </label>
                <input type="number" name="kuota_gb" id="kuota_gb" value="{{ old('kuota_gb') }}" min="0"
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('kuota_gb') border-red-500 @enderror"
                       placeholder="Kosongkan untuk Unlimited">
                @error('kuota_gb')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">Kosongkan untuk unlimited</p>
            </div>

            <!-- Harga -->
            <div>
                <label for="harga" class="block text-sm font-medium text-gray-700 mb-2">
                    Harga (Rp) <span class="text-red-500">*</span>
                </label>
                <input type="number" name="harga" id="harga" value="{{ old('harga') }}" required min="0" step="1000"
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('harga') border-red-500 @enderror"
                       placeholder="Contoh: 100000">
                @error('harga')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Is Active -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Status
                </label>
                <div class="flex items-center mt-2">
                    <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                    <label for="is_active" class="ml-2 block text-sm text-gray-900">
                        Aktifkan paket
                    </label>
                </div>
            </div>

            <!-- Deskripsi -->
            <div class="md:col-span-2">
                <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-2">
                    Deskripsi
                </label>
                <textarea name="deskripsi" id="deskripsi" rows="3"
                          class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('deskripsi') border-red-500 @enderror"
                          placeholder="Deskripsi paket, fitur, atau informasi lainnya">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Form Actions -->
        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('paket.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">
                Batal
            </a>
            <button type="submit" class="btn-primary">
                Simpan Paket
            </button>
        </div>
    </form>
</div>
@endsection

