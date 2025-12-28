@extends('layouts.app')

@section('title', 'Edit Pelanggan')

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
                <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Edit</span>
            </div>
        </li>
    </ol>
</nav>
@endsection

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900">Edit Pelanggan</h1>
    <p class="mt-2 text-sm text-gray-600">Edit data pelanggan: {{ $pelanggan->nama }}</p>
</div>

<div class="bg-white rounded-lg shadow">
    <form action="{{ route('pelanggan.update', $pelanggan->id_pelanggan) }}" method="POST" enctype="multipart/form-data" class="p-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Nama -->
            <div>
                <label for="nama" class="block text-sm font-medium text-gray-700 mb-2">
                    Nama Lengkap <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nama" id="nama" value="{{ old('nama', $pelanggan->nama) }}" required
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('nama') border-red-500 @enderror">
                @error('nama')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Akun (Username) -->
            <div>
                <label for="akun" class="block text-sm font-medium text-gray-700 mb-2">
                    Akun (Username) <span class="text-red-500">*</span>
                </label>
                <input type="text" name="akun" id="akun" value="{{ old('akun', $pelanggan->akun) }}" required
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('akun') border-red-500 @enderror">
                @error('akun')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                    Password WiFi
                </label>
                <input type="text" name="password" id="password" value="{{ old('password') }}"
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('password') border-red-500 @enderror"
                       placeholder="Kosongkan jika tidak ingin mengubah">
                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">Kosongkan jika tidak ingin mengubah password</p>
            </div>

            <!-- No. HP -->
            <div>
                <label for="no_hp" class="block text-sm font-medium text-gray-700 mb-2">
                    No. HP
                </label>
                <input type="text" name="no_hp" id="no_hp" value="{{ old('no_hp', $pelanggan->no_hp) }}"
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('no_hp') border-red-500 @enderror">
                @error('no_hp')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- NIK -->
            <div>
                <label for="nik" class="block text-sm font-medium text-gray-700 mb-2">
                    NIK
                </label>
                <input type="text" name="nik" id="nik" value="{{ old('nik', $pelanggan->nik) }}"
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('nik') border-red-500 @enderror">
                @error('nik')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tanggal Daftar -->
            <div>
                <label for="tanggal_daftar" class="block text-sm font-medium text-gray-700 mb-2">
                    Tanggal Daftar <span class="text-red-500">*</span>
                </label>
                <input type="date" name="tanggal_daftar" id="tanggal_daftar" value="{{ old('tanggal_daftar', $pelanggan->tanggal_daftar->format('Y-m-d')) }}" required
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('tanggal_daftar') border-red-500 @enderror">
                @error('tanggal_daftar')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Alamat -->
            <div class="md:col-span-2">
                <label for="alamat" class="block text-sm font-medium text-gray-700 mb-2">
                    Alamat
                </label>
                <textarea name="alamat" id="alamat" rows="3"
                          class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('alamat') border-red-500 @enderror">{{ old('alamat', $pelanggan->alamat) }}</textarea>
                @error('alamat')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Foto KTP -->
            <div>
                <label for="foto_ktp" class="block text-sm font-medium text-gray-700 mb-2">
                    Foto KTP
                </label>
                @if($pelanggan->foto_ktp)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $pelanggan->foto_ktp) }}" alt="Foto KTP" class="h-32 rounded-lg border border-gray-300">
                        <p class="mt-1 text-xs text-gray-500">Foto KTP saat ini</p>
                    </div>
                @endif
                <input type="file" name="foto_ktp" id="foto_ktp" accept="image/jpeg,image/png,image/jpg"
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('foto_ktp') border-red-500 @enderror">
                @error('foto_ktp')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">Format: JPG, PNG (Max: 2MB)</p>
            </div>

            <!-- Status Verifikasi -->
            <div>
                <label for="status_verifikasi" class="block text-sm font-medium text-gray-700 mb-2">
                    Status Verifikasi <span class="text-red-500">*</span>
                </label>
                <select name="status_verifikasi" id="status_verifikasi" required
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('status_verifikasi') border-red-500 @enderror">
                    @foreach(\App\Models\Pelanggan::getStatusVerifikasiOptions() as $value => $label)
                        <option value="{{ $value }}" {{ old('status_verifikasi', $pelanggan->status_verifikasi) == $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @error('status_verifikasi')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Is Active -->
            <div class="md:col-span-2">
                <div class="flex items-center">
                    <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $pelanggan->is_active) ? 'checked' : '' }}
                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                    <label for="is_active" class="ml-2 block text-sm text-gray-900">
                        Aktifkan pelanggan
                    </label>
                </div>
            </div>

            <!-- Catatan -->
            <div class="md:col-span-2">
                <label for="catatan" class="block text-sm font-medium text-gray-700 mb-2">
                    Catatan
                </label>
                <textarea name="catatan" id="catatan" rows="3"
                          class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('catatan') border-red-500 @enderror">{{ old('catatan', $pelanggan->catatan) }}</textarea>
                @error('catatan')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Form Actions -->
        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('pelanggan.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">
                Batal
            </a>
            <button type="submit" class="btn-primary">
                Update Pelanggan
            </button>
        </div>
    </form>
</div>
@endsection

