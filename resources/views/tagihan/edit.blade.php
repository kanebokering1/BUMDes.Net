@extends('layouts.app')

@section('title', 'Edit Tagihan')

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
                <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Edit</span>
            </div>
        </li>
    </ol>
</nav>
@endsection

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900">Edit Tagihan</h1>
    <p class="mt-2 text-sm text-gray-600">Edit tagihan: {{ $tagihan->periode_label ?? date('M Y', strtotime($tagihan->tanggal_tagihan)) }}</p>
</div>

<div class="bg-white rounded-lg shadow">
    <form action="{{ route('tagihan.update', $tagihan->id_tagihan) }}" method="POST" class="p-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Langganan -->
            <div>
                <label for="id_langganan" class="block text-sm font-medium text-gray-700 mb-2">
                    Langganan <span class="text-red-500">*</span>
                </label>
                <select name="id_langganan" id="id_langganan" required
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('id_langganan') border-red-500 @enderror">
                    @foreach($langgananList as $langganan)
                        <option value="{{ $langganan->id_langganan }}" 
                                {{ old('id_langganan', $tagihan->id_langganan) == $langganan->id_langganan ? 'selected' : '' }}>
                            {{ $langganan->pelanggan->nama }} - {{ $langganan->paket->nama_paket }} ({{ $langganan->paket->harga_formatted }}/bulan)
                        </option>
                    @endforeach
                </select>
                @error('id_langganan')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tahun -->
            <div>
                <label for="tahun" class="block text-sm font-medium text-gray-700 mb-2">
                    Tahun <span class="text-red-500">*</span>
                </label>
                <input type="number" name="tahun" id="tahun" value="{{ old('tahun', $tagihan->tahun) }}" required min="2020" max="2100"
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('tahun') border-red-500 @enderror">
                @error('tahun')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Bulan -->
            <div>
                <label for="bulan" class="block text-sm font-medium text-gray-700 mb-2">
                    Bulan <span class="text-red-500">*</span>
                </label>
                <select name="bulan" id="bulan" required
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('bulan') border-red-500 @enderror">
                    @for($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}" {{ old('bulan', $tagihan->bulan) == $i ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create(null, $i, 1)->locale('id')->monthName }}
                        </option>
                    @endfor
                </select>
                @error('bulan')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Jumlah Tagihan -->
            <div>
                <label for="jumlah_tagihan" class="block text-sm font-medium text-gray-700 mb-2">
                    Jumlah Tagihan (Rp) <span class="text-red-500">*</span>
                </label>
                <input type="number" name="jumlah_tagihan" id="jumlah_tagihan" value="{{ old('jumlah_tagihan', $tagihan->jumlah_tagihan) }}" required min="0" step="1000"
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('jumlah_tagihan') border-red-500 @enderror">
                @error('jumlah_tagihan')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Denda -->
            <div>
                <label for="denda" class="block text-sm font-medium text-gray-700 mb-2">
                    Denda (Rp)
                </label>
                <input type="number" name="denda" id="denda" value="{{ old('denda', $tagihan->denda) }}" min="0" step="1000"
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('denda') border-red-500 @enderror">
                @error('denda')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tanggal Tagihan -->
            <div>
                <label for="tanggal_tagihan" class="block text-sm font-medium text-gray-700 mb-2">
                    Tanggal Tagihan <span class="text-red-500">*</span>
                </label>
                <input type="date" name="tanggal_tagihan" id="tanggal_tagihan" value="{{ old('tanggal_tagihan', $tagihan->tanggal_tagihan->format('Y-m-d')) }}" required
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('tanggal_tagihan') border-red-500 @enderror">
                @error('tanggal_tagihan')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tanggal Jatuh Tempo -->
            <div>
                <label for="tanggal_jatuh_tempo" class="block text-sm font-medium text-gray-700 mb-2">
                    Tanggal Jatuh Tempo <span class="text-red-500">*</span>
                </label>
                <input type="date" name="tanggal_jatuh_tempo" id="tanggal_jatuh_tempo" 
                       value="{{ old('tanggal_jatuh_tempo', $tagihan->tanggal_jatuh_tempo->format('Y-m-d')) }}" required
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('tanggal_jatuh_tempo') border-red-500 @enderror">
                @error('tanggal_jatuh_tempo')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status Pembayaran -->
            <div>
                <label for="status_pembayaran" class="block text-sm font-medium text-gray-700 mb-2">
                    Status Pembayaran <span class="text-red-500">*</span>
                </label>
                <select name="status_pembayaran" id="status_pembayaran" required
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('status_pembayaran') border-red-500 @enderror">
                    @foreach(\App\Models\Tagihan::getStatusPembayaranOptions() as $value => $label)
                        <option value="{{ $value }}" {{ old('status_pembayaran', $tagihan->status_pembayaran) == $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @error('status_pembayaran')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Keterangan -->
            <div class="md:col-span-2">
                <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-2">
                    Keterangan
                </label>
                <textarea name="keterangan" id="keterangan" rows="3"
                          class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('keterangan') border-red-500 @enderror">{{ old('keterangan', $tagihan->keterangan) }}</textarea>
                @error('keterangan')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Form Actions -->
        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('tagihan.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">
                Batal
            </a>
            <button type="submit" class="btn-primary">
                Update Tagihan
            </button>
        </div>
    </form>
</div>
@endsection

