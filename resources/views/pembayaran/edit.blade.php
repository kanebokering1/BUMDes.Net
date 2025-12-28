@extends('layouts.app')

@section('title', 'Edit Pembayaran')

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
                <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Edit</span>
            </div>
        </li>
    </ol>
</nav>
@endsection

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900">Edit Pembayaran</h1>
    <p class="mt-2 text-sm text-gray-600">Edit pembayaran: {{ $pembayaran->no_referensi }}</p>
</div>

<div class="bg-white rounded-lg shadow">
    <form action="{{ route('pembayaran.update', $pembayaran->id_pembayaran) }}" method="POST" enctype="multipart/form-data" class="p-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Tagihan -->
            <div>
                <label for="id_tagihan" class="block text-sm font-medium text-gray-700 mb-2">
                    Tagihan <span class="text-red-500">*</span>
                </label>
                <select name="id_tagihan" id="id_tagihan" required
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('id_tagihan') border-red-500 @enderror">
                    @foreach($tagihanList as $tagihan)
                        <option value="{{ $tagihan->id_tagihan }}" 
                                {{ old('id_tagihan', $pembayaran->id_tagihan) == $tagihan->id_tagihan ? 'selected' : '' }}>
                            {{ $tagihan->langganan->pelanggan->nama }} - {{ $tagihan->periode_label ?? date('M Y', strtotime($tagihan->tanggal_tagihan)) }}
                        </option>
                    @endforeach
                </select>
                @error('id_tagihan')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- No. Referensi -->
            <div>
                <label for="no_referensi" class="block text-sm font-medium text-gray-700 mb-2">
                    No. Referensi
                </label>
                <input type="text" name="no_referensi" id="no_referensi" value="{{ old('no_referensi', $pembayaran->no_referensi) }}"
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('no_referensi') border-red-500 @enderror">
                @error('no_referensi')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Metode Pembayaran -->
            <div>
                <label for="metode_pembayaran" class="block text-sm font-medium text-gray-700 mb-2">
                    Metode Pembayaran <span class="text-red-500">*</span>
                </label>
                <select name="metode_pembayaran" id="metode_pembayaran" required
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('metode_pembayaran') border-red-500 @enderror">
                    @foreach(\App\Models\Pembayaran::getMetodePembayaranOptions() as $value => $label)
                        <option value="{{ $value }}" {{ old('metode_pembayaran', $pembayaran->metode_pembayaran) == $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @error('metode_pembayaran')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tanggal Pembayaran -->
            <div>
                <label for="tanggal_pembayaran" class="block text-sm font-medium text-gray-700 mb-2">
                    Tanggal Pembayaran <span class="text-red-500">*</span>
                </label>
                <input type="date" name="tanggal_pembayaran" id="tanggal_pembayaran" 
                       value="{{ old('tanggal_pembayaran', $pembayaran->tanggal_pembayaran->format('Y-m-d')) }}" required
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('tanggal_pembayaran') border-red-500 @enderror">
                @error('tanggal_pembayaran')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Jumlah Bayar -->
            <div>
                <label for="jumlah_bayar" class="block text-sm font-medium text-gray-700 mb-2">
                    Jumlah Bayar (Rp) <span class="text-red-500">*</span>
                </label>
                <input type="number" name="jumlah_bayar" id="jumlah_bayar" value="{{ old('jumlah_bayar', $pembayaran->jumlah_bayar) }}" required min="1" step="1000"
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('jumlah_bayar') border-red-500 @enderror">
                @error('jumlah_bayar')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Bank Tujuan (conditional) -->
            <div id="bank_tujuan_field" style="display: {{ in_array(old('metode_pembayaran', $pembayaran->metode_pembayaran), ['transfer_bank', 'virtual_account']) ? 'block' : 'none' }};">
                <label for="bank_tujuan" class="block text-sm font-medium text-gray-700 mb-2">
                    Bank Tujuan
                </label>
                <input type="text" name="bank_tujuan" id="bank_tujuan" value="{{ old('bank_tujuan', $pembayaran->bank_tujuan) }}"
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('bank_tujuan') border-red-500 @enderror">
                @error('bank_tujuan')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- No. Rekening (conditional) -->
            <div id="no_rekening_field" style="display: {{ in_array(old('metode_pembayaran', $pembayaran->metode_pembayaran), ['transfer_bank', 'virtual_account']) ? 'block' : 'none' }};">
                <label for="no_rekening" class="block text-sm font-medium text-gray-700 mb-2">
                    No. Rekening
                </label>
                <input type="text" name="no_rekening" id="no_rekening" value="{{ old('no_rekening', $pembayaran->no_rekening) }}"
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('no_rekening') border-red-500 @enderror">
                @error('no_rekening')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Nama Pengirim -->
            <div>
                <label for="nama_pengirim" class="block text-sm font-medium text-gray-700 mb-2">
                    Nama Pengirim
                </label>
                <input type="text" name="nama_pengirim" id="nama_pengirim" value="{{ old('nama_pengirim', $pembayaran->nama_pengirim) }}"
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('nama_pengirim') border-red-500 @enderror">
                @error('nama_pengirim')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Bukti Transfer -->
            <div>
                <label for="bukti_transfer" class="block text-sm font-medium text-gray-700 mb-2">
                    Bukti Transfer
                </label>
                @if($pembayaran->bukti_transfer)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $pembayaran->bukti_transfer) }}" alt="Bukti Transfer" class="h-32 rounded-lg border border-gray-300">
                        <p class="mt-1 text-xs text-gray-500">Bukti transfer saat ini</p>
                    </div>
                @endif
                <input type="file" name="bukti_transfer" id="bukti_transfer" accept="image/jpeg,image/png,image/jpg"
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('bukti_transfer') border-red-500 @enderror">
                @error('bukti_transfer')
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
                    @foreach(\App\Models\Pembayaran::getStatusVerifikasiOptions() as $value => $label)
                        <option value="{{ $value }}" {{ old('status_verifikasi', $pembayaran->status_verifikasi) == $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @error('status_verifikasi')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Catatan Verifikasi -->
            <div class="md:col-span-2">
                <label for="catatan_verifikasi" class="block text-sm font-medium text-gray-700 mb-2">
                    Catatan Verifikasi
                </label>
                <textarea name="catatan_verifikasi" id="catatan_verifikasi" rows="3"
                          class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('catatan_verifikasi') border-red-500 @enderror">{{ old('catatan_verifikasi', $pembayaran->catatan_verifikasi) }}</textarea>
                @error('catatan_verifikasi')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Form Actions -->
        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('pembayaran.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">
                Batal
            </a>
            <button type="submit" class="btn-primary">
                Update Pembayaran
            </button>
        </div>
    </form>
</div>

<script>
    // Show/hide bank fields based on metode pembayaran
    document.getElementById('metode_pembayaran').addEventListener('change', function() {
        const bankFields = ['bank_tujuan_field', 'no_rekening_field'];
        const showFields = ['transfer_bank', 'virtual_account'];
        
        bankFields.forEach(fieldId => {
            const field = document.getElementById(fieldId);
            if (showFields.includes(this.value)) {
                field.style.display = 'block';
            } else {
                field.style.display = 'none';
            }
        });
    });
</script>
@endsection

