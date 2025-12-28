@extends('layouts.app')

@section('title', 'Generate Laporan Keuangan')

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
                <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Laporan Keuangan</span>
            </div>
        </li>
    </ol>
</nav>
@endsection

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900">Generate Laporan Keuangan</h1>
    <p class="mt-2 text-sm text-gray-600">Buat laporan keuangan berdasarkan periode tertentu</p>
</div>

<div class="bg-white rounded-lg shadow">
    <form action="{{ route('laporan.keuangan.generate') }}" method="POST" class="p-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Tipe Laporan -->
            <div>
                <label for="tipe_laporan" class="block text-sm font-medium text-gray-700 mb-2">
                    Tipe Laporan <span class="text-red-500">*</span>
                </label>
                <select name="tipe_laporan" id="tipe_laporan" required
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('tipe_laporan') border-red-500 @enderror">
                    @foreach(\App\Models\Laporan::getTipeLaporanOptions() as $value => $label)
                        <option value="{{ $value }}" {{ old('tipe_laporan', 'bulanan') == $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @error('tipe_laporan')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Periode Mulai -->
            <div>
                <label for="periode_mulai" class="block text-sm font-medium text-gray-700 mb-2">
                    Periode Mulai <span class="text-red-500">*</span>
                </label>
                <input type="date" name="periode_mulai" id="periode_mulai" 
                       value="{{ old('periode_mulai', date('Y-m-01')) }}" required
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('periode_mulai') border-red-500 @enderror">
                @error('periode_mulai')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Periode Selesai -->
            <div class="md:col-span-2">
                <label for="periode_selesai" class="block text-sm font-medium text-gray-700 mb-2">
                    Periode Selesai <span class="text-red-500">*</span>
                </label>
                <input type="date" name="periode_selesai" id="periode_selesai" 
                       value="{{ old('periode_selesai', date('Y-m-t')) }}" required
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('periode_selesai') border-red-500 @enderror">
                @error('periode_selesai')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Form Actions -->
        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('laporan.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">
                Batal
            </a>
            <button type="submit" class="btn-primary">
                Generate Laporan
            </button>
        </div>
    </form>
</div>
@endsection

