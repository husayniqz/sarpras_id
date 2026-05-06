@extends('layouts.app')

@section('title', 'Buat Pengaduan - SARPRASSMKDJ')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('siswa.pengaduan.index') }}" class="text-primary-500 hover:text-primary-700 flex items-center">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Kembali
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-md p-8">
        <h1 class="text-2xl font-bold text-primary-700 mb-6">Buat Pengaduan Kerusakan</h1>

        <form action="{{ route('siswa.pengaduan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Judul Pengaduan</label>
                <input type="text" name="judul" value="{{ old('judul') }}" 
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-400 @error('judul') border-red-500 @enderror"
                    placeholder="Contoh: AC Rusak di Ruang Lab 1" required>
                @error('judul')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Barang Terkait (Opsional)</label>
                <select name="barang_id" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-400">
                    <option value="">-- Pilih jika berkaitan dengan barang --</option>
                    @foreach($barangs as $barang)
                    <option value="{{ $barang->id }}" {{ old('barang_id') == $barang->id ? 'selected' : '' }}>
                        {{ $barang->nama_barang }} - {{ $barang->lokasi }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="grid md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Lokasi Kerusakan</label>
                    <input type="text" name="lokasi_kerusakan" value="{{ old('lokasi_kerusakan') }}" 
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-400 @error('lokasi_kerusakan') border-red-500 @enderror"
                        placeholder="Contoh: Ruang Lab 1" required>
                    @error('lokasi_kerusakan')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">Tingkat Kerusakan</label>
                    <select name="tingkat_kerusakan" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-400" required>
                        <option value="">Pilih Tingkat</option>
                        <option value="ringan" {{ old('tingkat_kerusakan') == 'ringan' ? 'selected' : '' }}>Ringan</option>
                        <option value="sedang" {{ old('tingkat_kerusakan') == 'sedang' ? 'selected' : '' }}>Sedang</option>
                        <option value="berat" {{ old('tingkat_kerusakan') == 'berat' ? 'selected' : '' }}>Berat</option>
                    </select>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Deskripsi Kerusakan</label>
                <textarea name="deskripsi" rows="4" placeholder="Jelaskan detail kerusakan yang terjadi..."
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-400 @error('deskripsi') border-red-500 @enderror" required>{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">Foto Bukti (Opsional)</label>
                <input type="file" name="foto_bukti" accept="image/*"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-400">
                <p class="text-sm text-gray-500 mt-1">Format: JPG, PNG. Maks: 2MB</p>
            </div>

            <button type="submit" class="w-full bg-red-500 text-white py-3 rounded-lg font-semibold hover:bg-red-600 transition">
                Kirim Pengaduan
            </button>
        </form>
    </div>
</div>
@endsection
